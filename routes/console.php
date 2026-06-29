<?php

use App\Models\Invoice;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Marque automatiquement comme « en retard » les factures dont l'échéance est dépassée.
Artisan::command('invoices:mark-overdue', function () {
    $count = Invoice::whereIn('status', [Invoice::SENT, Invoice::UNPAID])
        ->whereNotNull('due_date')
        ->whereDate('due_date', '<', now())
        ->update(['status' => Invoice::OVERDUE]);

    $this->info("{$count} facture(s) marquée(s) en retard.");
})->purpose('Mettre à jour les factures en retard');

Schedule::command('invoices:mark-overdue')->dailyAt('02:00');
