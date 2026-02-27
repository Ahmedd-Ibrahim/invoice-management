<?php

namespace Tests\Feature\Invoices;

use App\Domain\Invoices\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Models\Tenant;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RecordPaymentTest extends TestCase
{
    public function test_record_partial_payment_sets_partially_paid_status(): void
    {
        $tenant = Tenant::create(['name' => 'Test Org']);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        Sanctum::actingAs($user);

        /** @var Invoice $invoice */
        $invoice = Invoice::factory()->create([
            'tenant_id' => $tenant->id,
            'status' => InvoiceStatus::PENDING,
            'total' => 100.00,
        ]);

        $response = $this->postJson("/api/invoices/{$invoice->id}/payments", [
            'amount' => 40.00,
            'payment_method' => 'cash',
        ]);

        $response->assertCreated();

        $invoice->refresh();

        $this->assertTrue($invoice->status === InvoiceStatus::PARTIALLY_PAID);
        $this->assertNull($invoice->paid_at);
    }

    public function test_record_full_payment_sets_paid_status_and_paid_at(): void
    {
        $tenant = Tenant::create(['name' => 'Test Org']);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        Sanctum::actingAs($user);

        /** @var Invoice $invoice */
        $invoice = Invoice::factory()->create([
            'tenant_id' => $tenant->id,
            'status' => InvoiceStatus::PENDING,
            'total' => 100.00,
        ]);

        $response = $this->postJson("/api/invoices/{$invoice->id}/payments", [
            'amount' => 100.00,
            'payment_method' => 'cash',
        ]);

        $response->assertCreated();

        $invoice->refresh();

        $this->assertTrue($invoice->status === InvoiceStatus::PAID);
        $this->assertNotNull($invoice->paid_at);
    }

    public function test_payment_exceeds_remaining_returns_unprocessable_entity(): void
    {
        $tenant = Tenant::create(['name' => 'Test Org']);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        Sanctum::actingAs($user);

        /** @var Invoice $invoice */
        $invoice = Invoice::factory()->create([
            'tenant_id' => $tenant->id,
            'status' => InvoiceStatus::PENDING,
            'total' => 100.00,
        ]);

        $response = $this->postJson("/api/invoices/{$invoice->id}/payments", [
            'amount' => 120.00,
            'payment_method' => 'cash',
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonPath('code', 'INSUFFICIENT_BALANCE');
    }

    public function test_cross_tenant_cannot_record_payment(): void
    {
        $tenantA = Tenant::create(['name' => 'Tenant A']);
        $tenantB = Tenant::create(['name' => 'Tenant B']);

        $user = User::factory()->create([
            'tenant_id' => $tenantA->id,
        ]);

        Sanctum::actingAs($user);

        /** @var Invoice $invoice */
        $invoice = Invoice::factory()->create([
            'tenant_id' => $tenantB->id,
            'status' => InvoiceStatus::PENDING,
            'total' => 100.00,
        ]);

        $response = $this->postJson("/api/invoices/{$invoice->id}/payments", [
            'amount' => 50.00,
            'payment_method' => 'cash',
        ]);

        $response->assertStatus(404);
    }
}
