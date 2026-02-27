<?php

namespace App\Http\Controllers\Api;

use App\Domain\Invoices\DTO\RecordPaymentDTO;
use App\Domain\Invoices\Services\InvoiceService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invoices\StorePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Invoice;
use Illuminate\Http\JsonResponse;

class RecordInvoicePayment extends Controller
{
    public function __construct(
        private readonly InvoiceService $invoiceService,
    ) {
    }

    public function __invoke(StorePaymentRequest $request, Invoice $invoice): JsonResponse
    {
        $this->authorize('recordPayment', $invoice);

        $recordPaymentData = RecordPaymentDTO::fromRequest($request, $invoice);

        $payment = $this->invoiceService->recordPayment($recordPaymentData);

        return (new PaymentResource($payment))
            ->response()
            ->setStatusCode(201);
    }
}

