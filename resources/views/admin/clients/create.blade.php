@extends('layouts.admin')
@section('title', 'Nouveau client')
@section('breadcrumb', 'Gestion › Clients › Nouveau')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Nouveau client</h1>
        <p class="page-subtitle">Ajouter un nouveau client professionnel ou particulier</p>
    </div>
    <a href="{{ route('admin.clients.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Retour</a>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header"><h4><i class="fas fa-user-plus"></i> Formulaire de création</h4></div>
    <div class="card-body" style="padding:24px">
        <form method="POST" action="{{ route('admin.clients.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="contact_name">Nom du contact *</label>
                    <input type="text" id="contact_name" name="contact_name" value="{{ old('contact_name') }}" required placeholder="Ex: Mohammed Alami">
                    @error('contact_name') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="company">Entreprise / Société</label>
                    <input type="text" id="company" name="company" value="{{ old('company') }}" placeholder="Ex: Transport Alami SARL">
                    @error('company') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="phone">Téléphone *</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="Ex: +212600000001">
                    @error('phone') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Ex: contact@alami.ma">
                    @error('email') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="city">Ville</label>
                    <input type="text" id="city" name="city" value="{{ old('city') }}" placeholder="Ex: Tanger">
                    @error('city') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:2">
                    <label for="address">Adresse</label>
                    <input type="text" id="address" name="address" value="{{ old('address') }}" placeholder="Ex: Zone Industrielle Gzenaya, Lot 42">
                    @error('address') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="notes">Notes internes</label>
                <textarea id="notes" name="notes" placeholder="Informations complémentaires, préférences de facturation, etc." style="height:100px">{{ old('notes') }}</textarea>
                @error('notes') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top:24px;display:flex;gap:12px;justify-content:flex-end">
                <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer le client</button>
            </div>
        </form>
    </div>
</div>
@endsection
