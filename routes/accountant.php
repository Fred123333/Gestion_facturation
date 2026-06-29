<?php

use App\Http\Controllers\Accountant\ClientController;
use App\Http\Controllers\Accountant\DashboardController;
use App\Http\Controllers\Accountant\InvoiceController;
use App\Http\Controllers\Accountant\PaymentController;
use App\Http\Controllers\Accountant\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Comptable
|--------------------------------------------------------------------------
| Cœur métier de l'application : clients, produits, factures et paiements.
*/

Route::middleware(['auth', 'verified', 'active', 'role:comptable'])
    ->prefix('comptable')
    ->name('accountant.')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Clients
        Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
        Route::get('clients/nouveau', [ClientController::class, 'create'])->name('clients.create');
        Route::post('clients', [ClientController::class, 'store'])->name('clients.store');
        Route::get('clients/{client}/modifier', [ClientController::class, 'edit'])->name('clients.edit');
        Route::put('clients/{client}', [ClientController::class, 'update'])->name('clients.update');
        Route::patch('clients/{client}/statut', [ClientController::class, 'toggle'])->name('clients.toggle');
        Route::delete('clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

        // Produits
        Route::get('produits', [ProductController::class, 'index'])->name('products.index');
        Route::get('produits/nouveau', [ProductController::class, 'create'])->name('products.create');
        Route::post('produits', [ProductController::class, 'store'])->name('products.store');
        Route::get('produits/{product}/modifier', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('produits/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('produits/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        // Factures
        Route::get('factures', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('factures/nouvelle', [InvoiceController::class, 'create'])->name('invoices.create');
        Route::post('factures', [InvoiceController::class, 'store'])->name('invoices.store');
        Route::get('factures/export/excel', [InvoiceController::class, 'export'])->name('invoices.export');
        Route::get('factures/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::get('factures/{invoice}/modifier', [InvoiceController::class, 'edit'])->name('invoices.edit');
        Route::put('factures/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
        Route::delete('factures/{invoice}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');

        // Actions sur le cycle de vie d'une facture
        Route::post('factures/{invoice}/envoyer', [InvoiceController::class, 'send'])->name('invoices.send');
        Route::post('factures/{invoice}/annuler', [InvoiceController::class, 'cancel'])->name('invoices.cancel');
        Route::post('factures/{invoice}/payee', [InvoiceController::class, 'markPaid'])->name('invoices.mark-paid');
        Route::post('factures/{invoice}/impayee', [InvoiceController::class, 'markUnpaid'])->name('invoices.mark-unpaid');

        // PDF / Email
        Route::get('factures/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
        Route::get('factures/{invoice}/telecharger', [InvoiceController::class, 'download'])->name('invoices.download');
        Route::post('factures/{invoice}/email', [InvoiceController::class, 'email'])->name('invoices.email');

        // Paiements
        Route::get('paiements', [PaymentController::class, 'index'])->name('payments.index');
        Route::post('factures/{invoice}/paiements', [PaymentController::class, 'store'])->name('payments.store');
        Route::delete('factures/{invoice}/paiements/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    });
