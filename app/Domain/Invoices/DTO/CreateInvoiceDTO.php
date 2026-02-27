<?php

namespace App\Domain\Invoices\DTO;

use App\Http\Requests\Invoices\StoreInvoiceRequest;
use App\Models\Contract;

final class CreateInvoiceDTO
{
    public function __construct(
        public readonly int $contract_id,
        public readonly string $due_date,
    ) {
    }

    public static function fromRequest(StoreInvoiceRequest $request, Contract $contract): self
    {
        $validated = $request->validated();

        return new self(
            contract_id: $contract->id,
            due_date: $validated['due_date'],
        );
    }
}
