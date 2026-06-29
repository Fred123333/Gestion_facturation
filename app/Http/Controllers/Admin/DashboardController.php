<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Cartes statistiques
        $stats = [
            'clients' => User::whereHas('role', fn ($q) => $q->where('slug', Role::CLIENT))->count(),
            'accountants' => User::whereHas('role', fn ($q) => $q->where('slug', Role::ACCOUNTANT))->count(),
            'invoices' => Invoice::count(),
            'paid' => Invoice::where('status', Invoice::PAID)->count(),
            'unpaid' => Invoice::whereIn('status', [Invoice::UNPAID, Invoice::OVERDUE, Invoice::SENT])->count(),
            'revenue' => (float) Invoice::where('status', Invoice::PAID)->sum('total'),
        ];

        // Revenus mensuels (12 derniers mois) — basé sur les paiements encaissés.
        $months = collect(range(11, 0))->map(fn ($i) => Carbon::now()->subMonths($i));

        $revenueByMonth = $months->map(function (Carbon $month) {
            $amount = Payment::whereYear('paid_at', $month->year)
                ->whereMonth('paid_at', $month->month)
                ->sum('amount');

            return ['label' => $month->translatedFormat('M Y'), 'value' => (float) $amount];
        });

        // Nombre de factures émises par mois.
        $invoicesByMonth = $months->map(function (Carbon $month) {
            $count = Invoice::whereYear('issue_date', $month->year)
                ->whereMonth('issue_date', $month->month)
                ->count();

            return ['label' => $month->translatedFormat('M Y'), 'value' => $count];
        });

        $recentInvoices = Invoice::with('client')->latest()->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'revenueByMonth', 'invoicesByMonth', 'recentInvoices'));
    }
}
