<?php

namespace Database\Seeders;

use App\Domain\Invoices\Enums\ContractStatus;
use App\Domain\Invoices\Enums\InvoiceStatus;
use App\Domain\Invoices\Enums\PaymentMethod;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::create(['name' => 'Demo Organization']);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        tenancy()->initialize($tenant);

        $activeContract = Contract::factory()->create([
            'tenant_id' => $tenant->id,
            'status' => ContractStatus::ACTIVE,
            'rent_amount' => 5000.00,
        ]);

        Contract::factory()->draft()->create(['tenant_id' => $tenant->id]);
        Contract::factory()->expired()->create(['tenant_id' => $tenant->id]);

        $paidInvoice = Invoice::factory()->create([
            'tenant_id' => $tenant->id,
            'contract_id' => $activeContract->id,
            'invoice_number' => sprintf('INV-%03d-202602-0001', $tenant->id),
            'subtotal' => 5000.00,
            'tax_amount' => 875.00,
            'total' => 5875.00,
            'status' => InvoiceStatus::PAID,
            'due_date' => now()->subDays(15),
            'paid_at' => now()->subDays(10),
        ]);

        Payment::factory()->create([
            'tenant_id' => $tenant->id,
            'invoice_id' => $paidInvoice->id,
            'amount' => 5875.00,
            'payment_method' => PaymentMethod::BANK_TRANSFER,
            'paid_at' => now()->subDays(10),
        ]);

        $partialInvoice = Invoice::factory()->create([
            'tenant_id' => $tenant->id,
            'contract_id' => $activeContract->id,
            'invoice_number' => sprintf('INV-%03d-202602-0002', $tenant->id),
            'subtotal' => 5000.00,
            'tax_amount' => 875.00,
            'total' => 5875.00,
            'status' => InvoiceStatus::PARTIALLY_PAID,
            'due_date' => now()->addDays(10),
        ]);

        Payment::factory()->create([
            'tenant_id' => $tenant->id,
            'invoice_id' => $partialInvoice->id,
            'amount' => 3000.00,
            'payment_method' => PaymentMethod::CASH,
            'paid_at' => now()->subDays(2),
        ]);

        Invoice::factory()->create([
            'tenant_id' => $tenant->id,
            'contract_id' => $activeContract->id,
            'invoice_number' => sprintf('INV-%03d-202602-0003', $tenant->id),
            'subtotal' => 5000.00,
            'tax_amount' => 875.00,
            'total' => 5875.00,
            'status' => InvoiceStatus::PENDING,
            'due_date' => now()->addMonth(),
        ]);

        Invoice::factory()->create([
            'tenant_id' => $tenant->id,
            'contract_id' => $activeContract->id,
            'invoice_number' => sprintf('INV-%03d-202601-0001', $tenant->id),
            'subtotal' => 5000.00,
            'tax_amount' => 875.00,
            'total' => 5875.00,
            'status' => InvoiceStatus::PENDING,
            'due_date' => now()->subDays(5),
        ]);
    }
}
