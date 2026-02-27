<?php

namespace App\Domain\Invoices\Repositories;

use App\Models\Payment;

class EloquentPaymentRepository implements PaymentRepositoryInterface
{
    public function create(array $data): Payment
    {
        return Payment::query()->create($data);
    }

    public function sumPaymentsAmountByInvoiceId(int $invoiceId): float
    {
        return (float) Payment::query()
            ->where('invoice_id', $invoiceId)
            ->sum('amount');
    }

    public function sumPaymentsAmountByContractId(int $contractId): float
    {
        return (float) Payment::query()
            ->join('invoices', 'payments.invoice_id', '=', 'invoices.id')
            ->where('invoices.contract_id', $contractId)
            ->sum('payments.amount');
    }
}
