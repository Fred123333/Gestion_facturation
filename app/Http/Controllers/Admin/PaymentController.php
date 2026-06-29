<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = Payment::with(['invoice.client', 'recorder'])
            ->when($request->search, fn ($q) => $q->whereHas('invoice',
                fn ($i) => $i->where('invoice_number', 'like', "%{$request->search}%")))
            ->latest('paid_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.payments', compact('payments'));
    }
}
