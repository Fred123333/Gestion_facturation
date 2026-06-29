@extends('layouts.app')
@section('title', 'Nouveau client')
@section('page-title', 'Nouveau client')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form method="POST" action="{{ route('accountant.clients.store') }}">
                @csrf
                <div class="card mb-3">
                    <div class="card-header">Informations de l’entreprise</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label" for="company_name">Raison sociale <span class="text-danger">*</span></label>
                            <input id="company_name" name="company_name" value="{{ old('company_name') }}" class="form-control @error('company_name') is-invalid @enderror" required>
                            @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="contact_name">Personne à contacter</label>
                                <input id="contact_name" name="contact_name" value="{{ old('contact_name') }}" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="tax_number">N° contribuable</label>
                                <input id="tax_number" name="tax_number" value="{{ old('tax_number') }}" class="form-control" placeholder="Ex. P012345678901X">
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="email">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="phone">Téléphone</label>
                                <input id="phone" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="+237 6XX XX XX XX">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="address">Adresse</label>
                            <input id="address" name="address" value="{{ old('address') }}" class="form-control">
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="city">Ville</label>
                                <input id="city" name="city" value="{{ old('city', 'Douala') }}" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="country">Pays</label>
                                <input id="country" name="country" value="{{ old('country', 'Cameroun') }}" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header">Accès au portail client</div>
                    <div class="card-body">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="create_account" name="create_account" value="1" @checked(old('create_account')) onchange="document.getElementById('accountEmailWrap').classList.toggle('d-none', !this.checked)">
                            <label class="form-check-label" for="create_account">Créer un compte pour que le client consulte ses factures en ligne</label>
                        </div>
                        <div id="accountEmailWrap" class="@if(!old('create_account')) d-none @endif">
                            <label class="form-label" for="account_email">Email de connexion</label>
                            <input id="account_email" type="email" name="account_email" value="{{ old('account_email') }}" class="form-control @error('account_email') is-invalid @enderror">
                            @error('account_email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            <div class="form-text">Un mot de passe provisoire est généré automatiquement et affiché après l’enregistrement ; communiquez-le au client.</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-brand">Enregistrer le client</button>
                    <a href="{{ route('accountant.clients.index') }}" class="btn btn-soft">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection
