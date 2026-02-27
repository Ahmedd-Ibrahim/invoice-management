<?php

namespace App\Domain\Invoices\Enums;

use App\Domain\Concerns\HasTranslation;

enum InvoiceStatus: string
{
    use HasTranslation;

    case PENDING = 'pending';
    case PAID = 'paid';
    case PARTIALLY_PAID = 'partially_paid';
    case OVERDUE = 'overdue';
    case CANCELLED = 'cancelled';
}
