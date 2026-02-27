<?php

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;

class InvoiceNotFoundException extends BusinessException
{
    public function __construct()
    {
        parent::__construct(ErrorCode::INVOICE_NOT_FOUND, Response::HTTP_NOT_FOUND);
    }
}
