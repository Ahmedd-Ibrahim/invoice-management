<?php

namespace App\Domain\Invoices\Repositories;

use App\Models\Invoice;
use Illuminate\Cache\CacheManager;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CachingInvoiceRepository implements InvoiceRepositoryInterface
{
    private const CACHE_TTL_SECONDS = 300;

    public function __construct(
        private readonly EloquentInvoiceRepository $eloquentInvoiceRepository,
        private readonly CacheManager $cacheManager,
    ) {
    }

    public function create(array $data): Invoice
    {
        $invoice = $this->eloquentInvoiceRepository->create($data);

        $this->forgetInvoiceCache($invoice->id);
        $this->forgetContractAggregatesCache($invoice->contract_id);

        return $invoice;
    }

    public function update(Invoice $invoice, array $data): Invoice
    {
        $updatedInvoice = $this->eloquentInvoiceRepository->update($invoice, $data);

        $this->forgetInvoiceCache($updatedInvoice->id);
        $this->forgetContractAggregatesCache($updatedInvoice->contract_id);

        return $updatedInvoice;
    }

    public function findById(int $id): ?Invoice
    {
        return $this->cacheManager
            ->tags(['invoices'])
            ->remember(
                $this->getInvoiceCacheKey($id),
                self::CACHE_TTL_SECONDS,
                fn () => $this->eloquentInvoiceRepository->findById($id),
            );
    }

    public function paginateByContractId(int $contractId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->eloquentInvoiceRepository->paginateByContractId($contractId, $filters, $perPage);
    }

    public function getNextSequenceForMonth(string $yyyymm): int
    {
        return $this->eloquentInvoiceRepository->getNextSequenceForMonth($yyyymm);
    }

    public function sumInvoicedTotalByContractId(int $contractId): float
    {
        return $this->cacheManager
            ->tags(['invoices'])
            ->remember(
                $this->getContractSumCacheKey($contractId),
                self::CACHE_TTL_SECONDS,
                fn () => $this->eloquentInvoiceRepository->sumInvoicedTotalByContractId($contractId),
            );
    }

    public function countInvoicesByContractId(int $contractId): int
    {
        return $this->cacheManager
            ->tags(['invoices'])
            ->remember(
                $this->getContractCountCacheKey($contractId),
                self::CACHE_TTL_SECONDS,
                fn () => $this->eloquentInvoiceRepository->countInvoicesByContractId($contractId),
            );
    }

    public function getLatestInvoiceDateByContractId(int $contractId): ?string
    {
        return $this->cacheManager
            ->tags(['invoices'])
            ->remember(
                $this->getContractLatestDateCacheKey($contractId),
                self::CACHE_TTL_SECONDS,
                fn () => $this->eloquentInvoiceRepository->getLatestInvoiceDateByContractId($contractId),
            );
    }

    public function markPendingInvoicesAsOverdue(): int
    {
        $updatedCount = $this->eloquentInvoiceRepository->markPendingInvoicesAsOverdue();

        if ($updatedCount > 0) {
            $this->cacheManager->tags(['invoices'])->flush();
        }

        return $updatedCount;
    }

    private function forgetInvoiceCache(int $invoiceId): void
    {
        $this->cacheManager
            ->tags(['invoices'])
            ->forget($this->getInvoiceCacheKey($invoiceId));
    }

    private function forgetContractAggregatesCache(int $contractId): void
    {
        $this->cacheManager
            ->tags(['invoices'])
            ->forget($this->getContractSumCacheKey($contractId));

        $this->cacheManager
            ->tags(['invoices'])
            ->forget($this->getContractCountCacheKey($contractId));

        $this->cacheManager
            ->tags(['invoices'])
            ->forget($this->getContractLatestDateCacheKey($contractId));
    }

    private function getInvoiceCacheKey(int $invoiceId): string
    {
        return "invoice:{$invoiceId}";
    }

    private function getContractSumCacheKey(int $contractId): string
    {
        return "invoices:sum:{$contractId}";
    }

    private function getContractCountCacheKey(int $contractId): string
    {
        return "invoices:count:{$contractId}";
    }

    private function getContractLatestDateCacheKey(int $contractId): string
    {
        return "invoices:latest:{$contractId}";
    }
}

