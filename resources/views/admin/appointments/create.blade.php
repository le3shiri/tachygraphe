@extends('layouts.admin')
@section('title','Nouveau rendez-vous')
@section('breadcrumb','Rendez-vous › Nouveau')
@section('content')
<div class="page-header">
  <h1 class="page-title">Nouveau rendez-vous</h1>
  <a href="{{ route('admin.appointments.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Retour</a>
</div>
<form method="POST" action="{{ route('admin.appointments.store') }}" class="admin-form">
  @csrf
  <div class="form-section">
    <div class="form-section-title">Informations du rendez-vous</div>
    <div class="form-grid">
      <div>
        <label>Client *</label>
        <select name="client_id" id="client_id" required>
          <option value="">-- Sélectionner --</option>
          @foreach($clients as $c)
            <option value="{{ $c->id }}" {{ old('client_id')==$c->id?'selected':'' }}>{{ $c->display_name }} – {{ $c->phone }}</option>
          @endforeach
        </select>
        @error('client_id')<p style="color:var(--red);font-size:0.8rem;margin-top:4px">{{ $message }}</p>@enderror
      </div>
      <div>
        <label>Véhicule</label>
        <select name="vehicle_id" id="vehicle_id">
          <option value="">-- Sélectionner d'abord un client --</option>
        </select>
      </div>
      <div>
        <label>Service</label>
        <select name="service_id">
          <option value="">-- Aucun service --</option>
          @foreach($services as $s)
            <option value="{{ $s->id }}" {{ old('service_id')==$s->id?'selected':'' }}>{{ $s->name_fr }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label>Statut</label>
        <select name="status">
          @foreach(['planifie'=>'Planifié','confirme'=>'Confirmé','en_cours'=>'En cours','termine'=>'Terminé','annule'=>'Annulé'] as $v=>$l)
            <option value="{{ $v }}" {{ old('status','planifie')===$v?'selected':'' }}>{{ $l }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label>Date & Heure *</label>
        <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}" required>
        @error('scheduled_at')<p style="color:var(--red);font-size:0.8rem;margin-top:4px">{{ $message }}</p>@enderror
      </div>
      <div>
        <label>Durée (minutes)</label>
        <input type="number" name="duration_minutes" value="{{ old('duration_minutes',60) }}" min="15" step="15">
      </div>
      <div class="form-full">
        <label>Notes</label>
        <textarea name="notes">{{ old('notes') }}</textarea>
      </div>
    </div>
  </div>
  <div style="display:flex;gap:12px">
    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
    <a href="{{ route('admin.appointments.index') }}" class="btn btn-ghost">Annuler</a>
  </div>
</form>
@endsection
