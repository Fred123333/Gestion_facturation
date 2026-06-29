<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'clients' => Client::count(),
            'products' => Product::count(),
            'invoices' => Invoice::count(),
            'draft' => Invoice::where('status', Invoice::DRAFT)->count(),
            'unpaid' => Invoice::whereIn('status', [Invoice::UNPAID, Invoice::OVERDUE, Invoice::SENT])->count(),
            'revenue' => (float) Invoice::where('status', Invoice::PAID)->sum('total'),
        ];

        $recentInvoices = Invoice::with('client')->latest()->limit(8)->get();
        $overdue = Invoice::with('client')->where('status', Invoice::OVERDUE)->limit(5)->get();

        return view('accountant.dashboard', compact('stats', 'recentInvoices', 'overdue'));
    }
}
