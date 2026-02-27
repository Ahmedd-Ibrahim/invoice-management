<?php

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;

class ContractNotActiveException extends BusinessException
{
    public function __construct()
    {
        parent::__construct(ErrorCode::CONTRACT_NOT_ACTIVE, Response::HTTP_CONFLICT);
    }
}
