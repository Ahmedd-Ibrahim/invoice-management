<?php

namespace App\Http\Controllers\Api;

use App\Domain\Invoices\Services\InvoiceService;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContractSummaryResource;
use App\Models\Contract;
use App\Models\Invoice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShowContractSummary extends Controller
{
    public function __construct(
        private readonly InvoiceService $invoiceService,
    ) {}

    public function __invoke(Request $request, Contract $contract): JsonResponse
    {
        $this->authorize('viewAny', [Invoice::class, $contract]);

        $summary = $this->invoiceService->getContractSummary($contract->id);

        return (new ContractSummaryResource($summary))->response();
    }
}

