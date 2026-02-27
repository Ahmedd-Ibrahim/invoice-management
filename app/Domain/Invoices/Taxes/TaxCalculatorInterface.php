<?php

namespace App\Domain\Invoices\Taxes;

interface TaxCalculatorInterface
{
    public function calculate(float $amount): float;
}

