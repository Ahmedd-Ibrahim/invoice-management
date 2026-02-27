<?php

namespace App\Providers;

use App\Events\InvoicePaid;
use App\Listeners\LogInvoicePaid;
use App\Models\Invoice;
use App\Policies\InvoicePolicy;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Invoice::class, InvoicePolicy::class);

        Event::listen(InvoicePaid::class, LogInvoicePaid::class);
    }
}
