<?php

namespace App\Console\Commands;

use App\Domain\Invoices\Repositories\InvoiceRepositoryInterface;
use Illuminate\Console\Command;

class MarkOverdueInvoicesCommand extends Command
{
    protected $signature = 'invoices:mark-overdue';

    protected $description = 'Mark pending invoices with past due dates as overdue';

    public function handle(InvoiceRepositoryInterface $invoiceRepository): int
    {
        $count = $invoiceRepository->markPendingInvoicesAsOverdue();

        $this->info("Marked {$count} invoice(s) as overdue.");

        return self::SUCCESS;
    }
}
