<?php

namespace App\Domain\Invoices\DTO;

use App\Models\Contract;
use Illuminate\Http\Request;

final class ListContractInvoicesDTO
{
    public function __construct(
        public readonly int $contractId,
        public readonly ?string $status,
        public readonly ?string $dateFrom,
        public readonly ?string $dateTo,
        public readonly int $perPage,
    ) {}

    public static function fromRequest(Request $request, Contract $contract): self
    {
        return new self(
            contractId: $contract->id,
            status: $request->query('status'),
            dateFrom: $request->query('date_from'),
            dateTo: $request->query('date_to'),
            perPage: (int) $request->query('per_page', 15),
        );
    }
}
