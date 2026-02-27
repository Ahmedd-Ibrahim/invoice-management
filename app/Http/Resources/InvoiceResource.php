<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Invoice */
class InvoiceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $paid = (float) ($this->payments_sum_amount ?? 0);

        return [
            'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'subtotal' => (float) $this->subtotal,
            'tax_amount' => (float) $this->tax_amount,
            'total' => (float) $this->total,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'due_date' => $this->due_date?->toDateString(),
            'paid_at' => $this->paid_at?->toDateTimeString(),
            'remaining_balance' => (float) $this->total - $paid,
            'contract' => $this->whenLoaded('contract', function () {
                return [
                    'id' => $this->contract->id,
                    'unit_name' => $this->contract->unit_name,
                    'customer_name' => $this->contract->customer_name,
                    'rent_amount' => (float) $this->contract->rent_amount,
                    'status' => $this->contract->status->value,
                    'status_label' => $this->contract->status->label(),
                ];
            }),
            'payments' => PaymentResource::collection(
                $this->whenLoaded('payments')
            ),
        ];
    }
}

