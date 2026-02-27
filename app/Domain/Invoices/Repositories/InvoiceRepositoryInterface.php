<?php

namespace App\Domain\Invoices\Repositories;

use App\Models\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface InvoiceRepositoryInterface
{
    public function create(array $data): Invoice;

    public function update(Invoice $invoice, array $data): Invoice;

    public function findById(int $id): ?Invoice;

    public function paginateByContractId(int $contractId, array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function getNextSequenceForMonth(string $yyyymm): int;

    public function sumInvoicedTotalByContractId(int $contractId): float;

    public function countInvoicesByContractId(int $contractId): int;

    public function getLatestInvoiceDateByContractId(int $contractId): ?string;

    public function markPendingInvoicesAsOverdue(): int;
}
