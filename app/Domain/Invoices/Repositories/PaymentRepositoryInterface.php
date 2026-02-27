<?php

namespace App\Domain\Invoices\Repositories;

use App\Models\Payment;

interface PaymentRepositoryInterface
{
    public function create(array $data): Payment;

    public function sumPaymentsAmountByInvoiceId(int $invoiceId): float;

    public function sumPaymentsAmountByContractId(int $contractId): float;
}
