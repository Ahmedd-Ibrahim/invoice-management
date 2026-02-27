<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

abstract class BusinessException extends RuntimeException
{
    public function __construct(
        public readonly ErrorCode $errorCode,
        public readonly int $statusCode,
    ) {
        parent::__construct(__('exceptions.' . $errorCode->value));
    }

    public function render(Request $request): JsonResponse
    {
        if (! $request->expectsJson()) {
            abort($this->statusCode, $this->getMessage());
        }

        return response()->json([
            'message' => $this->getMessage(),
            'code' => $this->errorCode->value,
        ], $this->statusCode);
    }

    public function report(): false
    {
        return false;
    }
}
