<?php

use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Administrateur
|--------------------------------------------------------------------------
| Accessibles uniquement aux comptes actifs ayant le rôle « admin ».
*/

Route::middleware(['auth', 'verified', 'active', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Gestion des utilisateurs (comptables, clients, admins)
        Route::get('utilisateurs', [UserController::class, 'index'])->name('users.index');
        Route::get('utilisateurs/nouveau', [UserController::class, 'create'])->name('users.create');
        Route::post('utilisateurs', [UserController::class, 'store'])->name('users.store');
        Route::get('utilisateurs/{user}/modifier', [UserController::class, 'edit'])->name('users.edit');
        Route::put('utilisateurs/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('utilisateurs/{user}/statut', [UserController::class, 'toggle'])->name('users.toggle');
        Route::delete('utilisateurs/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Consultation globale (lecture seule)
        Route::get('factures', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('factures/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
        Route::get('paiements', [PaymentController::class, 'index'])->name('payments.index');
    });
