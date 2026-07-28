@extends('layouts.admin')
@section('title', 'Nouveau service')
@section('breadcrumb', 'Gestion › Services › Nouveau')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Nouveau service</h1>
        <p class="page-subtitle">Ajouter un nouveau service technique au catalogue</p>
    </div>
    <a href="{{ route('admin.services.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Retour</a>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header"><h4><i class="fas fa-plus"></i> Formulaire de création</h4></div>
    <div class="card-body" style="padding:24px">
        <form method="POST" action="{{ route('admin.services.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="name_fr">Nom du service (FR) *</label>
                    <input type="text" id="name_fr" name="name_fr" value="{{ old('name_fr') }}" required placeholder="Ex: Étalonnage de chronotachygraphe">
                    @error('name_fr') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="name_ar">Nom du service (AR)</label>
                    <input type="text" id="name_ar" name="name_ar" value="{{ old('name_ar') }}" placeholder="Ex: معايرة تاكوجراف">
                    @error('name_ar') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="name_en">Nom du service (EN)</label>
                    <input type="text" id="name_en" name="name_en" value="{{ old('name_en') }}" placeholder="Ex: Tachograph calibration">
                    @error('name_en') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="duration_minutes">Durée estimée (minutes)</label>
                    <input type="number" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', 60) }}" min="15" step="15" placeholder="60">
                    @error('duration_minutes') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="price">Tarif (DH) <small style="color:var(--text-muted)">(Laisser vide si "Sur devis")</small></label>
                    <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" placeholder="Ex: 500">
                    @error('price') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="icon">Icône (Classe FontAwesome)</label>
                    <input type="text" id="icon" name="icon" value="{{ old('icon', 'fa-tachometer-alt') }}" placeholder="Ex: fa-cogs">
                    @error('icon') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="order">Ordre d'affichage</label>
                    <input type="number" id="order" name="order" value="{{ old('order', 10) }}" placeholder="10">
                    @error('order') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="description_fr">Description (FR)</label>
                <textarea id="description_fr" name="description_fr" placeholder="Description complète de la prestation technique..." style="height:120px">{{ old('description_fr') }}</textarea>
                @error('description_fr') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top:24px;display:flex;gap:12px;justify-content:flex-end">
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer le service</button>
            </div>
        </form>
    </div>
</div>
@endsection
