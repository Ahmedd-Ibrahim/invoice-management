<?php

namespace Tests\Feature\Invoices;

use App\Domain\Invoices\Enums\ContractStatus;
use App\Models\Contract;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CreateInvoiceTest extends TestCase
{
    use WithFaker;

    public function test_create_invoice_for_active_contract(): void
    {
        $tenant = Tenant::create(['name' => 'Test Org']);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        Sanctum::actingAs($user);

        $contract = Contract::factory()->create([
            'tenant_id' => $tenant->id,
            'status' => ContractStatus::ACTIVE,
        ]);

        $response = $this->postJson("/api/contracts/{$contract->id}/invoices", [
            'due_date' => now()->toDateString(),
        ]);

        $response->assertCreated();

        $response->assertJsonPath('data.invoice_number', fn ($value) => preg_match('/^INV-\d{3}-\d{6}-\d{4}$/', $value) === 1);
    }

    public function test_create_invoice_for_non_active_contract_returns_conflict(): void
    {
        $tenant = Tenant::create(['name' => 'Test Org']);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        Sanctum::actingAs($user);

        $contract = Contract::factory()->draft()->create([
            'tenant_id' => $tenant->id,
        ]);

        $response = $this->postJson("/api/contracts/{$contract->id}/invoices", [
            'due_date' => now()->toDateString(),
        ]);

        $response
            ->assertStatus(409)
            ->assertJsonPath('code', 'CONTRACT_NOT_ACTIVE');
    }

    public function test_cross_tenant_cannot_create_invoice(): void
    {
        $tenantA = Tenant::create(['name' => 'Tenant A']);
        $tenantB = Tenant::create(['name' => 'Tenant B']);

        $user = User::factory()->create([
            'tenant_id' => $tenantA->id,
        ]);

        Sanctum::actingAs($user);

        $contract = Contract::factory()->create([
            'tenant_id' => $tenantB->id,
            'status' => ContractStatus::ACTIVE,
        ]);

        $response = $this->postJson("/api/contracts/{$contract->id}/invoices", [
            'due_date' => now()->toDateString(),
        ]);

        $response->assertStatus(404);
    }
}
