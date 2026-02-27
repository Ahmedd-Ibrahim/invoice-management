<?php

namespace Database\Factories;

use App\Domain\Invoices\Enums\ContractStatus;
use App\Models\Contract;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contract>
 */
class ContractFactory extends Factory
{
    protected $model = Contract::class;

    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-1 year', 'now');
        $end = (clone $start)->modify('+1 year');

        return [
            'tenant_id' => Tenant::factory(),
            'unit_name' => 'Unit '.fake()->bothify('##'),
            'customer_name' => fake()->name(),
            'rent_amount' => fake()->randomFloat(2, 1000, 10000),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'status' => ContractStatus::ACTIVE,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => ContractStatus::DRAFT]);
    }

    public function expired(): static
    {
        return $this->state(fn () => ['status' => ContractStatus::EXPIRED]);
    }

    public function terminated(): static
    {
        return $this->state(fn () => ['status' => ContractStatus::TERMINATED]);
    }
}

