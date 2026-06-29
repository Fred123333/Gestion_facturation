<?php

use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\InvoiceController;
use App\Http\Controllers\Client\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Client
|--------------------------------------------------------------------------
| Espace en lecture seule : le client consulte et télécharge ses factures,
| il ne peut jamais les modifier.
*/

Route::middleware(['auth', 'verified', 'active', 'role:client'])
    ->prefix('espace-client')
    ->name('client.')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Factures du client connecté
        Route::get('factures', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('factures/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::get('factures/{invoice}/telecharger', [InvoiceController::class, 'download'])->name('invoices.download');

        // Profil
        Route::get('profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profil', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('profil/mot-de-passe', [ProfileController::class, 'updatePassword'])->name('profile.password');
    });
