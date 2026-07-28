@extends('layouts.admin')
@section('title', 'Modifier le véhicule')
@section('breadcrumb', 'Gestion › Véhicules › Modifier')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Modifier le véhicule</h1>
        <p class="page-subtitle">{{ $vehicle->plate }}</p>
    </div>
    <a href="{{ route('admin.vehicles.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Annuler</a>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header"><h4><i class="fas fa-edit"></i> Formulaire de modification</h4></div>
    <div class="card-body" style="padding:24px">
        <form method="POST" action="{{ route('admin.vehicles.update', $vehicle) }}">
            @csrf
            @method('PUT')
            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="client_id">Client propriétaire *</label>
                    <select id="client_id" name="client_id" required>
                        <option value="">-- Sélectionner un client --</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}" {{ old('client_id', $vehicle->client_id) == $c->id ? 'selected' : '' }}>
                                {{ $c->contact_name }} {{ $c->company ? "({$c->company})" : "" }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="plate">Immatriculation *</label>
                    <input type="text" id="plate" name="plate" value="{{ old('plate', $vehicle->plate) }}" required placeholder="Ex: 12345-A-1">
                    @error('plate') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="type">Type de véhicule *</label>
                    <select id="type" name="type" required>
                        <option value="">-- Sélectionner un type --</option>
                        @foreach(['camion'=>'Camion','tracteur'=>'Tracteur Routier','autocar'=>'Autocar / Bus','utilitaire'=>'Utilitaire','autre'=>'Autre'] as $k => $v)
                            <option value="{{ $k }}" {{ old('type', $vehicle->type) === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('type') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="brand">Marque</label>
                    <input type="text" id="brand" name="brand" value="{{ old('brand', $vehicle->brand) }}" placeholder="Ex: Mercedes-Benz">
                    @error('brand') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="model">Modèle</label>
                    <input type="text" id="model" name="model" value="{{ old('model', $vehicle->model) }}" placeholder="Ex: Actros">
                    @error('model') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="last_check_date">Date du dernier contrôle</label>
                    <input type="date" id="last_check_date" name="last_check_date" value="{{ old('last_check_date', $vehicle->last_check_date?->format('Y-m-d')) }}">
                    @error('last_check_date') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="next_check_date">Date d'échéance réglementaire</label>
                    <input type="date" id="next_check_date" name="next_check_date" value="{{ old('next_check_date', $vehicle->next_check_date?->format('Y-m-d')) }}">
                    @error('next_check_date') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="margin-top:24px;display:flex;gap:12px;justify-content:flex-end">
                <a href="{{ route('admin.vehicles.index') }}" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>
@endsection
