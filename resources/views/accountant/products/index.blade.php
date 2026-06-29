@extends('layouts.app')
@section('title', 'Produits & prestations')
@section('page-title', 'Produits & prestations')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <form method="GET" class="input-icon">
            <i class="bi bi-search"></i>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Rechercher…">
        </form>
        <a href="{{ route('accountant.products.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Nouveau produit</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Désignation</th><th>Référence</th><th>Unité</th><th class="text-end">Prix unitaire</th><th class="text-end">TVA</th><th>Statut</th><th></th></tr></thead>
                <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td class="fw-semibold">{{ $product->name }}
                            @if ($product->description)<br><span class="text-muted-2" style="font-size:.8rem;">{{ \Illuminate\Support\Str::limit($product->description, 60) }}</span>@endif
                        </td>
                        <td class="text-muted-2">{{ $product->reference ?? '—' }}</td>
                        <td class="text-muted-2">{{ $product->unit ?? '—' }}</td>
                        <td class="text-end tabular">{{ money($product->unit_price) }}</td>
                        <td class="text-end tabular">{{ rtrim(rtrim(number_format($product->default_vat_rate, 2, ',', ' '), '0'), ',') }} %</td>
                        <td>@if($product->is_active)<span class="status status-sent">Actif</span>@else<span class="status status-cancelled">Inactif</span>@endif</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('accountant.products.edit', $product) }}" class="btn btn-soft btn-sm" title="Modifier"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('accountant.products.destroy', $product) }}" onsubmit="return confirm('Supprimer ce produit ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-soft btn-sm text-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-state"><i class="bi bi-box-seam d-block mb-2"></i>Aucun produit. Ajoutez vos prestations pour les réutiliser dans vos factures.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $products->links() }}</div>
@endsection
