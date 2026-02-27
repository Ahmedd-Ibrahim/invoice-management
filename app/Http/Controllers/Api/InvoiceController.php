<?php

namespace App\Http\Controllers\Api;

use App\Domain\Invoices\DTO\CreateInvoiceDTO;
use App\Domain\Invoices\DTO\ListContractInvoicesDTO;
use App\Domain\Invoices\Services\InvoiceService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invoices\StoreInvoiceRequest;
use App\Http\Resources\InvoiceResource;
use App\Models\Contract;
use App\Models\Invoice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(
        private readonly InvoiceService $invoiceService,
    ) {}

    public function index(Request $request, Contract $contract): JsonResponse
    {
        $this->authorize('viewAny', [Invoice::class, $contract]);

        $listData = ListContractInvoicesDTO::fromRequest($request, $contract);
        $paginator = $this->invoiceService->listContractInvoices($listData);

        return InvoiceResource::collection($paginator)->response();
    }

    public function store(StoreInvoiceRequest $request, Contract $contract): JsonResponse
    {
        $this->authorize('create', [Invoice::class, $contract]);

        $dto = CreateInvoiceDTO::fromRequest($request, $contract);

        $invoice = $this->invoiceService->createInvoice($dto);

        return (new InvoiceResource($invoice))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Invoice $invoice): JsonResponse
    {
        $this->authorize('view', $invoice);

        $invoiceWithDetails = $this->invoiceService->getInvoiceWithDetails($invoice->id);

        return (new InvoiceResource($invoiceWithDetails))->response();
    }
}
