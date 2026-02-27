<?php

namespace App\Domain\Invoices\DTO;

use App\Domain\Invoices\Enums\PaymentMethod;
use App\Http\Requests\Invoices\StorePaymentRequest;
use App\Models\Invoice;

final class RecordPaymentDTO
{
    public function __construct(
        public readonly int $invoice_id,
        public readonly float $amount,
        public readonly PaymentMethod $payment_method,
        public readonly ?string $reference_number,
        public readonly ?string $paid_at,
    ) {
    }

    public static function fromRequest(StorePaymentRequest $request, Invoice $invoice): self
    {
        $validated = $request->validated();

        return new self(
            invoice_id: $invoice->id,
            amount: (float) $validated['amount'],
            payment_method: PaymentMethod::from($validated['payment_method']),
            reference_number: $validated['reference_number'] ?? null,
            paid_at: $validated['paid_at'] ?? null,
        );
    }
}
