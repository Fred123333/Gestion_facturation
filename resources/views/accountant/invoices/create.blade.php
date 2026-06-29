@extends('layouts.app')
@section('title', 'Nouvelle facture')
@section('page-title', 'Nouvelle facture')

@section('content')
    <div class="d-flex align-items-center gap-2 mb-3 text-muted-2">
        <i class="bi bi-hash"></i><span>Numéro attribué : <strong class="text-body">{{ $nextNumber }}</strong> (généré automatiquement)</span>
    </div>

    @include('accountant.invoices._form', [
        'action' => route('accountant.invoices.store'),
        'method' => 'POST',
    ])
@endsection
