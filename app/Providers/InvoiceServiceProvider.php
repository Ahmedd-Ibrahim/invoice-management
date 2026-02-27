<?php

namespace App\Providers;

use App\Domain\Invoices\Repositories\ContractRepositoryInterface;
use App\Domain\Invoices\Repositories\CachingInvoiceRepository;
use App\Domain\Invoices\Repositories\EloquentContractRepository;
use App\Domain\Invoices\Repositories\EloquentInvoiceRepository;
use App\Domain\Invoices\Repositories\EloquentPaymentRepository;
use App\Domain\Invoices\Repositories\InvoiceRepositoryInterface;
use App\Domain\Invoices\Repositories\PaymentRepositoryInterface;
use App\Domain\Invoices\Services\TaxService;
use App\Domain\Invoices\Taxes\MunicipalFeeTaxCalculator;
use App\Domain\Invoices\Taxes\TaxCalculatorInterface;
use App\Domain\Invoices\Taxes\VATTaxCalculator;
use Illuminate\Cache\CacheManager;
use Illuminate\Support\ServiceProvider;

class InvoiceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ContractRepositoryInterface::class, EloquentContractRepository::class);
        $this->app->bind(InvoiceRepositoryInterface::class, function ($app) {
            return new CachingInvoiceRepository(
                eloquentInvoiceRepository: $app->make(EloquentInvoiceRepository::class),
                cacheManager: $app->make(CacheManager::class),
            );
        });
        $this->app->bind(PaymentRepositoryInterface::class, EloquentPaymentRepository::class);

        $this->app->bind(VATTaxCalculator::class);
        $this->app->bind(MunicipalFeeTaxCalculator::class);

        $this->app->tag(
            [VATTaxCalculator::class, MunicipalFeeTaxCalculator::class],
            'invoice.tax_calculators',
        );

        $this->app->bind(TaxService::class, function () {
            $calculators = $this->app->tagged('invoice.tax_calculators');

            return new TaxService($calculators);
        });
    }

    public function boot(): void
    {
        //
    }
}

