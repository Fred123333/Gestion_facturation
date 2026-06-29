<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $clients = Client::withCount('invoices')
            ->with('accountant')
            ->when($request->search, fn ($q) => $q->where('company_name', 'like', "%{$request->search}%"))
            ->orderBy('company_name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.clients', compact('clients'));
    }
}
