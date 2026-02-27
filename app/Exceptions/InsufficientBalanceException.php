<?php

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;

class InsufficientBalanceException extends BusinessException
{
    public function __construct()
    {
        parent::__construct(ErrorCode::INSUFFICIENT_BALANCE, Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
