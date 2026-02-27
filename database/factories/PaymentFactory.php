<?php

namespace Database\Factories;

use App\Domain\Invoices\Enums\PaymentMethod;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'invoice_id' => Invoice::factory(),
            'tenant_id' => Tenant::factory(),
            'amount' => fake()->randomFloat(2, 100, 5000),
            'payment_method' => fake()->randomElement(PaymentMethod::cases()),
            'reference_number' => fake()->optional()->bothify('REF-#####'),
            'paid_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
