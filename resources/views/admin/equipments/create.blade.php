@extends('layouts.admin')
@section('title', 'Nouvel équipement')
@section('breadcrumb', 'Gestion › Équipements › Nouveau')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Nouvel équipement</h1>
        <p class="page-subtitle">Enregistrer un nouvel instrument de contrôle ou de mesure</p>
    </div>
    <a href="{{ route('admin.equipments.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Retour</a>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header"><h4><i class="fas fa-plus"></i> Formulaire d'ajout</h4></div>
    <div class="card-body" style="padding:24px">
        <form method="POST" action="{{ route('admin.equipments.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="name">Nom de l'équipement / Instrument *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Ex: Banc à rouleaux tachygraphe">
                    @error('name') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="brand">Marque</label>
                    <input type="text" id="brand" name="brand" value="{{ old('brand') }}" placeholder="Ex: VDO">
                    @error('brand') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="model">Modèle</label>
                    <input type="text" id="model" name="model" value="{{ old('model') }}" placeholder="Ex: M1 Simple">
                    @error('model') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="serial_number">Numéro de série</label>
                    <input type="text" id="serial_number" name="serial_number" value="{{ old('serial_number') }}" placeholder="Ex: SN-129381-Z">
                    @error('serial_number') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="purchase_date">Date d'achat</label>
                    <input type="date" id="purchase_date" name="purchase_date" value="{{ old('purchase_date') }}">
                    @error('purchase_date') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="last_calibration_date">Date du dernier étalonnage</label>
                    <input type="date" id="last_calibration_date" name="last_calibration_date" value="{{ old('last_calibration_date') }}">
                    @error('last_calibration_date') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="next_calibration_date">Date du prochain étalonnage</label>
                    <input type="date" id="next_calibration_date" name="next_calibration_date" value="{{ old('next_calibration_date') }}">
                    @error('next_calibration_date') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="status">Statut de l'équipement *</label>
                    <select id="status" name="status" required>
                        @foreach(['operationnel'=>'Opérationnel','en_maintenance'=>'En maintenance','hors_service'=>'Hors service'] as $k => $v)
                            <option value="{{ $k }}" {{ old('status', 'operationnel') === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('status') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="notes">Notes / Observations</label>
                <textarea id="notes" name="notes" placeholder="Rapports d'étalonnages, historique de pannes, etc." style="height:100px">{{ old('notes') }}</textarea>
                @error('notes') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top:24px;display:flex;gap:12px;justify-content:flex-end">
                <a href="{{ route('admin.equipments.index') }}" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer l'équipement</button>
            </div>
        </form>
    </div>
</div>
@endsection
