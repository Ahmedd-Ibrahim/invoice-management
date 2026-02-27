<?php

namespace App\Domain\Invoices\Taxes;

class MunicipalFeeTaxCalculator implements TaxCalculatorInterface
{
    private const RATE = 0.025;

    public function calculate(float $amount): float
    {
        return round($amount * self::RATE, 2);
    }
}

