<?php

namespace App\Listeners;

use App\Events\InvoicePaid;
use Illuminate\Support\Facades\Log;

class LogInvoicePaid
{
    public function handle(InvoicePaid $event): void
    {
        Log::info('Invoice marked as paid.', [
            'invoice_number' => $event->invoice->invoice_number,
            'paid_at' => $event->invoice->paid_at?->toDateTimeString(),
            'total' => $event->invoice->total,
        ]);
    }
}
