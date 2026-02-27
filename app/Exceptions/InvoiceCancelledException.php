<?php

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;

class InvoiceCancelledException extends BusinessException
{
    public function __construct()
    {
        parent::__construct(ErrorCode::INVOICE_CANCELLED, Response::HTTP_CONFLICT);
    }
}
