<?php

namespace Database\Factories;

use App\Domain\Invoices\Enums\InvoiceStatus;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 1000, 10000);
        $taxAmount = round($subtotal * 0.175, 2);
        $total = $subtotal + $taxAmount;
        $yyyymm = now()->format('Ym');
        $seq = fake()->unique()->numberBetween(1, 9999);

        return [
            'tenant_id' => Tenant::factory(),
            'contract_id' => Contract::factory(),
            'invoice_number' => sprintf('INV-000-%s-%04d', $yyyymm, $seq),
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total' => $total,
            'status' => InvoiceStatus::PENDING,
            'due_date' => fake()->dateTimeBetween('now', '+2 months')->format('Y-m-d'),
            'paid_at' => null,
        ];
    }
}
