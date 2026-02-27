<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContractSummaryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var array{
         *     contract_id: int,
         *     total_invoiced: float,
         *     total_paid: float,
         *     outstanding_balance: float,
         *     invoices_count: int,
         *     latest_invoice_date: ?string
         * } $data */
        $data = $this->resource;

        return [
            'contract_id' => $data['contract_id'],
            'total_invoiced' => (float) $data['total_invoiced'],
            'total_paid' => (float) $data['total_paid'],
            'outstanding_balance' => (float) $data['outstanding_balance'],
            'invoices_count' => (int) $data['invoices_count'],
            'latest_invoice_date' => $data['latest_invoice_date'],
        ];
    }
}

