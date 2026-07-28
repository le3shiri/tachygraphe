@extends('layouts.admin')
@section('title', 'Modifier le client')
@section('breadcrumb', 'Gestion › Clients › Modifier')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Modifier le client</h1>
        <p class="page-subtitle">{{ $client->contact_name }}</p>
    </div>
    <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Annuler</a>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header"><h4><i class="fas fa-edit"></i> Formulaire de modification</h4></div>
    <div class="card-body" style="padding:24px">
        <form method="POST" action="{{ route('admin.clients.update', $client) }}">
            @csrf
            @method('PUT')
            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="contact_name">Nom du contact *</label>
                    <input type="text" id="contact_name" name="contact_name" value="{{ old('contact_name', $client->contact_name) }}" required placeholder="Ex: Mohammed Alami">
                    @error('contact_name') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="company">Entreprise / Société</label>
                    <input type="text" id="company" name="company" value="{{ old('company', $client->company) }}" placeholder="Ex: Transport Alami SARL">
                    @error('company') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="phone">Téléphone *</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $client->phone) }}" required placeholder="Ex: +212600000001">
                    @error('phone') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $client->email) }}" placeholder="Ex: contact@alami.ma">
                    @error('email') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="city">Ville</label>
                    <input type="text" id="city" name="city" value="{{ old('city', $client->city) }}" placeholder="Ex: Tanger">
                    @error('city') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:2">
                    <label for="address">Adresse</label>
                    <input type="text" id="address" name="address" value="{{ old('address', $client->address) }}" placeholder="Ex: Zone Industrielle Gzenaya, Lot 42">
                    @error('address') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="notes">Notes internes</label>
                <textarea id="notes" name="notes" placeholder="Informations complémentaires, préférences de facturation, etc." style="height:100px">{{ old('notes', $client->notes) }}</textarea>
                @error('notes') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="active" style="display:flex;align-items:center;gap:8px;cursor:pointer;text-transform:none">
                    <input type="hidden" name="active" value="0">
                    <input type="checkbox" id="active" name="active" value="1" {{ old('active', $client->active) ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--blue-bright)">
                    <span>Client actif</span>
                </label>
                @error('active') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top:24px;display:flex;gap:12px;justify-content:flex-end">
                <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>
@endsection
