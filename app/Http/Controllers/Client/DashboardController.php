<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $client = auth()->user()->clientProfile;

        // Aucun profil client rattaché : on affiche un tableau de bord vide mais valide.
        $invoiceQuery = $client
            ? Invoice::where('client_id', $client->id)
            : Invoice::whereRaw('1 = 0');

        $stats = [
            'total' => (clone $invoiceQuery)->count(),
            'paid' => (clone $invoiceQuery)->where('status', Invoice::PAID)->count(),
            'unpaid' => (clone $invoiceQuery)->whereIn('status', [Invoice::UNPAID, Invoice::OVERDUE, Invoice::SENT])->count(),
            'due' => (float) (clone $invoiceQuery)->whereIn('status', [Invoice::UNPAID, Invoice::OVERDUE, Invoice::SENT])->sum('total'),
        ];

        $recentInvoices = (clone $invoiceQuery)->latest()->limit(8)->get();

        return view('client.dashboard', compact('stats', 'recentInvoices', 'client'));
    }
}
