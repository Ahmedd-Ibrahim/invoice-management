<?php

namespace App\Domain\Invoices\Enums;

use App\Domain\Concerns\HasTranslation;

enum PaymentMethod: string
{
    use HasTranslation;

    case CASH = 'cash';
    case BANK_TRANSFER = 'bank_transfer';
    case CREDIT_CARD = 'credit_card';
}
