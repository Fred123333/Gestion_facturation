<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Client::class);

        $clients = Client::withCount('invoices')
            ->when($request->search, fn ($q) => $q->where(fn ($w) =>
                $w->where('company_name', 'like', "%{$request->search}%")
                  ->orWhere('contact_name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")))
            ->orderBy('company_name')
            ->paginate(12)
            ->withQueryString();

        return view('accountant.clients.index', compact('clients'));
    }

    public function create(): View
    {
        $this->authorize('create', Client::class);

        return view('accountant.clients.create');
    }

    public function store(StoreClientRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $userId = null;

        // Crée éventuellement un accès portail (rôle client).
        if ($request->boolean('create_account')) {
            $clientRole = Role::where('slug', Role::CLIENT)->firstOrFail();
            $temporaryPassword = Str::random(10);

            $user = User::create([
                'name' => $data['contact_name'] ?: $data['company_name'],
                'email' => $data['account_email'],
                'password' => Hash::make($temporaryPassword),
                'role_id' => $clientRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            $userId = $user->id;
            session()->flash('temp_password', "Mot de passe provisoire de {$user->email} : {$temporaryPassword}");
        }

        Client::create([
            'user_id' => $userId,
            'accountant_id' => $request->user()->id,
            'company_name' => $data['company_name'],
            'contact_name' => $data['contact_name'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'city' => $data['city'] ?? null,
            'country' => $data['country'] ?? 'Cameroun',
            'tax_number' => $data['tax_number'] ?? null,
        ]);

        return redirect()->route('accountant.clients.index')->with('status', 'Client créé.');
    }

    public function edit(Client $client): View
    {
        $this->authorize('update', $client);

        return view('accountant.clients.edit', compact('client'));
    }

    public function update(UpdateClientRequest $request, Client $client): RedirectResponse
    {
        $client->update($request->validated());

        return redirect()->route('accountant.clients.index')->with('status', 'Client mis à jour.');
    }

    public function toggle(Client $client): RedirectResponse
    {
        $this->authorize('update', $client);

        $client->update(['is_active' => ! $client->is_active]);
        $client->user?->update(['is_active' => $client->is_active]);

        return back()->with('status', $client->is_active ? 'Client réactivé.' : 'Client désactivé.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $this->authorize('delete', $client);

        $client->delete();

        return redirect()->route('accountant.clients.index')->with('status', 'Client supprimé.');
    }
}
