<?php

namespace App\Domain\Invoices\Services;

use App\Domain\Invoices\DTO\CreateInvoiceDTO;
use App\Domain\Invoices\DTO\ListContractInvoicesDTO;
use App\Domain\Invoices\DTO\RecordPaymentDTO;
use App\Domain\Invoices\Enums\InvoiceStatus;
use App\Domain\Invoices\Repositories\ContractRepositoryInterface;
use App\Domain\Invoices\Repositories\InvoiceRepositoryInterface;
use App\Domain\Invoices\Repositories\PaymentRepositoryInterface;
use App\Events\InvoicePaid;
use App\Exceptions\ContractNotActiveException;
use App\Exceptions\InsufficientBalanceException;
use App\Exceptions\InvoiceCancelledException;
use App\Exceptions\InvoiceNotFoundException;
use App\Models\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    public function __construct(
        private readonly ContractRepositoryInterface $contractRepository,
        private readonly InvoiceRepositoryInterface $invoiceRepository,
        private readonly PaymentRepositoryInterface $paymentRepository,
        private readonly TaxService $taxService,
    ) {}

    public function createInvoice(CreateInvoiceDTO $dto): Invoice
    {
        return DB::transaction(function () use ($dto): Invoice {
            $contract = $this->contractRepository->findActiveById($dto->contract_id);

            if (! $contract) {
                throw new ContractNotActiveException();
            }

            $dueDate = Carbon::parse($dto->due_date);
            $yyyymm = $dueDate->format('Ym');

            $sequence = $this->invoiceRepository->getNextSequenceForMonth($yyyymm);

            $tenantKey = tenant()->getTenantKey();
            $invoiceNumber = sprintf(
                'INV-%03d-%s-%04d',
                $tenantKey,
                $yyyymm,
                $sequence,
            );

            $subtotal = (float) $contract->rent_amount;
            $taxResult = $this->taxService->calculateTotal($subtotal);
            $taxAmount = $taxResult['total_tax'];
            $total = $subtotal + $taxAmount;

            $invoice = $this->invoiceRepository->create([
                'contract_id' => $contract->id,
                'invoice_number' => $invoiceNumber,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'status' => InvoiceStatus::PENDING,
                'due_date' => $dueDate->toDateString(),
            ]);

            $invoice->setRelation('contract', $contract);

            return $invoice;
        });
    }

    public function recordPayment(RecordPaymentDTO $dto)
    {
        return DB::transaction(function () use ($dto) {
            $invoice = $this->invoiceRepository->findById($dto->invoice_id);

            if (! $invoice) {
                throw new InvoiceNotFoundException();
            }

            if ($invoice->status === InvoiceStatus::CANCELLED) {
                throw new InvoiceCancelledException();
            }

            $totalPaidBefore = $this->paymentRepository->sumPaymentsAmountByInvoiceId($invoice->id);
            $remainingBefore = (float) $invoice->total - $totalPaidBefore;

            if ($dto->amount > $remainingBefore) {
                throw new InsufficientBalanceException();
            }

            $paidAt = $dto->paid_at
                ? Carbon::parse($dto->paid_at)
                : now();

            $payment = $this->paymentRepository->create([
                'invoice_id' => $invoice->id,
                'amount' => $dto->amount,
                'payment_method' => $dto->payment_method,
                'reference_number' => $dto->reference_number,
                'paid_at' => $paidAt,
            ]);

            $totalPaidAfter = $totalPaidBefore + $dto->amount;

            $updateData = [];

            if (abs($totalPaidAfter - (float) $invoice->total) < 0.01) {
                $updateData['status'] = InvoiceStatus::PAID;
                $updateData['paid_at'] = $paidAt;
            } elseif ($totalPaidAfter > 0) {
                $updateData['status'] = InvoiceStatus::PARTIALLY_PAID;
            }

            if ($updateData !== []) {
                $this->invoiceRepository->update($invoice, $updateData);

                if (($updateData['status'] ?? null) === InvoiceStatus::PAID) {
                    InvoicePaid::dispatch($invoice);
                }
            }

            return $payment;
        });
    }

    public function listContractInvoices(ListContractInvoicesDTO $listData): LengthAwarePaginator
    {
        return $this->invoiceRepository->paginateByContractId(
            $listData->contractId,
            array_filter([
                'status' => $listData->status,
                'date_from' => $listData->dateFrom,
                'date_to' => $listData->dateTo,
            ]),
            $listData->perPage,
        );
    }

    public function getInvoiceWithDetails(int $invoiceId): Invoice
    {
        $invoice = $this->invoiceRepository->findById($invoiceId);

        if (! $invoice) {
            throw new InvoiceNotFoundException();
        }

        $invoice->loadMissing(['contract', 'payments']);
        $invoice->setAttribute('payments_sum_amount', $invoice->payments->sum('amount'));

        return $invoice;
    }

    /**
     * @return array{
     *     contract_id: int,
     *     total_invoiced: float,
     *     total_paid: float,
     *     outstanding_balance: float,
     *     invoices_count: int,
     *     latest_invoice_date: ?string
     * }
     */
    public function getContractSummary(int $contractId): array
    {
        $contract = $this->contractRepository->findById($contractId);

        if (! $contract) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException();
        }

        $totalInvoiced = $this->invoiceRepository->sumInvoicedTotalByContractId($contractId);
        $totalPaid = $this->paymentRepository->sumPaymentsAmountByContractId($contractId);
        $outstanding = $totalInvoiced - $totalPaid;

        $invoicesCount = $this->invoiceRepository->countInvoicesByContractId($contractId);
        $latestInvoiceDate = $this->invoiceRepository->getLatestInvoiceDateByContractId($contractId);

        return [
            'contract_id' => $contractId,
            'total_invoiced' => $totalInvoiced,
            'total_paid' => $totalPaid,
            'outstanding_balance' => $outstanding,
            'invoices_count' => $invoicesCount,
            'latest_invoice_date' => $latestInvoiceDate,
        ];
    }
}
