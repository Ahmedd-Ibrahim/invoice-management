<?php

namespace App\Domain\Invoices\Enums;

use App\Domain\Concerns\HasTranslation;

enum ContractStatus: string
{
    use HasTranslation;
    case DRAFT = 'draft';
    case ACTIVE = 'active';
    case EXPIRED = 'expired';
    case TERMINATED = 'terminated';
}

