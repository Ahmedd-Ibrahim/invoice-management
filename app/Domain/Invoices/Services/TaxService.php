<?php

namespace App\Domain\Invoices\Services;

use App\Domain\Invoices\Taxes\TaxCalculatorInterface;

class TaxService
{
    /**
     * @param iterable<TaxCalculatorInterface> $calculators
     */
    public function __construct(
        private readonly iterable $calculators,
    ) {
    }

    /**
     * @return array{total_tax: float, breakdown: array<string, float>}
     */
    public function calculateTotal(float $amount): array
    {
        $total = 0.0;
        $breakdown = [];

        foreach ($this->calculators as $calculator) {
            $value = $calculator->calculate($amount);
            $total += $value;

            $key = strtolower((new \ReflectionClass($calculator))->getShortName());
            $breakdown[$key] = $value;
        }

        return [
            'total_tax' => round($total, 2),
            'breakdown' => $breakdown,
        ];
    }
}

