@extends('layouts.app')
@section('title', 'Nouveau produit')
@section('page-title', 'Nouveau produit')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">Détails du produit / prestation</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('accountant.products.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="name">Désignation <span class="text-danger">*</span></label>
                            <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="reference">Référence</label>
                                <input id="reference" name="reference" value="{{ old('reference') }}" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="unit">Unité</label>
                                <input id="unit" name="unit" value="{{ old('unit', 'unité') }}" class="form-control" placeholder="unité, heure, jour, forfait…">
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="unit_price">Prix unitaire (FCFA) <span class="text-danger">*</span></label>
                                <input id="unit_price" type="number" step="1" min="0" name="unit_price" value="{{ old('unit_price') }}" class="form-control @error('unit_price') is-invalid @enderror" required>
                                @error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="default_vat_rate">TVA par défaut (%) <span class="text-danger">*</span></label>
                                <input id="default_vat_rate" type="number" step="0.01" min="0" max="100" name="default_vat_rate" value="{{ old('default_vat_rate', '19.25') }}" class="form-control @error('default_vat_rate') is-invalid @enderror" required>
                                @error('default_vat_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="description">Description</label>
                            <textarea id="description" name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-brand">Enregistrer</button>
                            <a href="{{ route('accountant.products.index') }}" class="btn btn-soft">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
