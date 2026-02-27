<?php

namespace App\Domain\Invoices\Repositories;

use App\Domain\Invoices\Enums\InvoiceStatus;
use App\Models\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentInvoiceRepository implements InvoiceRepositoryInterface
{
    public function create(array $data): Invoice
    {
        return Invoice::query()->create($data);
    }

    public function update(Invoice $invoice, array $data): Invoice
    {
        $invoice->fill($data);
        $invoice->save();

        return $invoice;
    }

    public function findById(int $id): ?Invoice
    {
        return Invoice::query()->find($id);
    }

    public function paginateByContractId(int $contractId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Invoice::query()
            ->where('contract_id', $contractId)
            ->withSum('payments', 'amount');

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('due_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('due_date', '<=', $filters['date_to']);
        }

        return $query->orderByDesc('due_date')->paginate($perPage);
    }

    public function getNextSequenceForMonth(string $yyyymm): int
    {
        $tenantId = tenant()->getTenantKey();
        $prefix = sprintf('INV-%03d-%s-', $tenantId, $yyyymm);

        $lastNumber = Invoice::query()
            ->where('invoice_number', 'like', $prefix.'%')
            ->selectRaw('MAX(CAST(SUBSTR(invoice_number, LENGTH(?)+1) AS INTEGER)) as max_seq', [$prefix])
            ->value('max_seq');

        return ((int) $lastNumber) + 1;
    }

    public function sumInvoicedTotalByContractId(int $contractId): float
    {
        return (float) Invoice::query()
            ->where('contract_id', $contractId)
            ->sum('total');
    }

    public function countInvoicesByContractId(int $contractId): int
    {
        return (int) Invoice::query()
            ->where('contract_id', $contractId)
            ->count();
    }

    public function getLatestInvoiceDateByContractId(int $contractId): ?string
    {
        return Invoice::query()
            ->where('contract_id', $contractId)
            ->max('created_at');
    }

    public function markPendingInvoicesAsOverdue(): int
    {
        return Invoice::query()
            ->where('status', InvoiceStatus::PENDING)
            ->whereDate('due_date', '<', now()->toDateString())
            ->update(['status' => InvoiceStatus::OVERDUE]);
    }
}
