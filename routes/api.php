<?php

use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\RecordInvoicePayment;
use App\Http\Controllers\Api\ShowContractSummary;
use App\Http\Controllers\Auth\LoginUser;
use App\Http\Controllers\Auth\LogoutUser;
use App\Http\Controllers\Auth\RegisterUser;
use App\Http\Controllers\Auth\ShowAuthenticatedUser;
use App\Http\Middleware\InitializeTenancyByUser;
use App\Http\Middleware\SetLocaleFromHeader;
use Illuminate\Support\Facades\Route;

Route::middleware(SetLocaleFromHeader::class)->group(function (): void {
    Route::prefix('auth')->group(function (): void {
        Route::post('register', RegisterUser::class)->name('auth.register');
        Route::post('login', LoginUser::class)->name('auth.login');
    });

    Route::middleware(['auth:sanctum', InitializeTenancyByUser::class])->group(function (): void {
        Route::get('auth/me', ShowAuthenticatedUser::class)->name('auth.me');
        Route::post('auth/logout', LogoutUser::class)->name('auth.logout');

        Route::prefix('contracts/{contract}')->group(function (): void {
            Route::post('invoices', [InvoiceController::class, 'store']);
            Route::get('invoices', [InvoiceController::class, 'index']);
            Route::get('summary', ShowContractSummary::class);
        });

        Route::prefix('invoices/{invoice}')->group(function (): void {
            Route::get('', [InvoiceController::class, 'show']);
            Route::post('payments', RecordInvoicePayment::class);
        });
    });
});

