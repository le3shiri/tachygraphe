@extends('layouts.admin')
@section('title', "Modifier l'équipement")
@section('breadcrumb', 'Gestion › Équipements › Modifier')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Modifier l'équipement</h1>
        <p class="page-subtitle">{{ $equipment->name }}</p>
    </div>
    <a href="{{ route('admin.equipments.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Annuler</a>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header"><h4><i class="fas fa-edit"></i> Formulaire de modification</h4></div>
    <div class="card-body" style="padding:24px">
        <form method="POST" action="{{ route('admin.equipments.update', $equipment) }}">
            @csrf
            @method('PUT')
            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="name">Nom de l'équipement / Instrument *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $equipment->name) }}" required placeholder="Ex: Banc à rouleaux tachygraphe">
                    @error('name') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="brand">Marque</label>
                    <input type="text" id="brand" name="brand" value="{{ old('brand', $equipment->brand) }}" placeholder="Ex: VDO">
                    @error('brand') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="model">Modèle</label>
                    <input type="text" id="model" name="model" value="{{ old('model', $equipment->model) }}" placeholder="Ex: M1 Simple">
                    @error('model') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="serial_number">Numéro de série</label>
                    <input type="text" id="serial_number" name="serial_number" value="{{ old('serial_number', $equipment->serial_number) }}" placeholder="Ex: SN-129381-Z">
                    @error('serial_number') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="last_calibration_date">Date du dernier étalonnage</label>
                    <input type="date" id="last_calibration_date" name="last_calibration_date" value="{{ old('last_calibration_date', $equipment->last_calibration_date?->format('Y-m-d')) }}">
                    @error('last_calibration_date') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="next_calibration_date">Date du prochain étalonnage</label>
                    <input type="date" id="next_calibration_date" name="next_calibration_date" value="{{ old('next_calibration_date', $equipment->next_calibration_date?->format('Y-m-d')) }}">
                    @error('next_calibration_date') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="status">Statut de l'équipement *</label>
                    <select id="status" name="status" required>
                        @foreach(['operationnel'=>'Opérationnel','en_maintenance'=>'En maintenance','hors_service'=>'Hors service'] as $k => $v)
                            <option value="{{ $k }}" {{ old('status', $equipment->status) === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('status') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="notes">Notes / Observations</label>
                <textarea id="notes" name="notes" placeholder="Rapports d'étalonnages, historique de pannes, etc." style="height:100px">{{ old('notes', $equipment->notes) }}</textarea>
                @error('notes') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top:24px;display:flex;gap:12px;justify-content:flex-end">
                <a href="{{ route('admin.equipments.index') }}" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>
@endsection
