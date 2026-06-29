@extends('layouts.app')
@section('title', 'Modifier le client')
@section('page-title', 'Modifier le client')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form method="POST" action="{{ route('accountant.clients.update', $client) }}">
                @csrf @method('PUT')
                <div class="card mb-3">
                    <div class="card-header">Informations de l’entreprise</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label" for="company_name">Raison sociale <span class="text-danger">*</span></label>
                            <input id="company_name" name="company_name" value="{{ old('company_name', $client->company_name) }}" class="form-control @error('company_name') is-invalid @enderror" required>
                            @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="contact_name">Personne à contacter</label>
                                <input id="contact_name" name="contact_name" value="{{ old('contact_name', $client->contact_name) }}" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="tax_number">N° contribuable</label>
                                <input id="tax_number" name="tax_number" value="{{ old('tax_number', $client->tax_number) }}" class="form-control">
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="email">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email', $client->email) }}" class="form-control @error('email') is-invalid @enderror">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="phone">Téléphone</label>
                                <input id="phone" name="phone" value="{{ old('phone', $client->phone) }}" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="address">Adresse</label>
                            <input id="address" name="address" value="{{ old('address', $client->address) }}" class="form-control">
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="city">Ville</label>
                                <input id="city" name="city" value="{{ old('city', $client->city) }}" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="country">Pays</label>
                                <input id="country" name="country" value="{{ old('country', $client->country) }}" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-brand">Enregistrer les modifications</button>
                    <a href="{{ route('accountant.clients.index') }}" class="btn btn-soft">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection
