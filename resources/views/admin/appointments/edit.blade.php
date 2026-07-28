@extends('layouts.admin')
@section('title', 'Modifier le rendez-vous')
@section('breadcrumb', 'Principal › Rendez-vous › Modifier')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Modifier le rendez-vous</h1>
        <p class="page-subtitle">RDV du {{ $appointment->scheduled_at->format('d/m/Y \à H:i') }}</p>
    </div>
    <a href="{{ route('admin.appointments.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Retour</a>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header"><h4><i class="fas fa-edit"></i> Formulaire de modification</h4></div>
    <div class="card-body" style="padding:24px">
        <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}">
            @csrf
            @method('PUT')
            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="client_id">Client *</label>
                    <select id="client_id" name="client_id" required>
                        <option value="">-- Sélectionner un client --</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}" {{ old('client_id', $appointment->client_id) == $c->id ? 'selected' : '' }}>
                                {{ $c->contact_name }} {{ $c->company ? "({$c->company})" : "" }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="vehicle_id">Véhicule associé</label>
                    <select id="vehicle_id" name="vehicle_id">
                        <option value="">-- Sélectionner un véhicule --</option>
                        @foreach($vehicles as $v)
                            <option value="{{ $v->id }}" {{ old('vehicle_id', $appointment->vehicle_id) == $v->id ? 'selected' : '' }}>
                                {{ $v->plate }} ({{ $v->brand }} {{ $v->model }})
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="service_id">Prestation (Service) *</label>
                    <select id="service_id" name="service_id" required>
                        <option value="">-- Sélectionner un service --</option>
                        @foreach($services as $s)
                            <option value="{{ $s->id }}" {{ old('service_id', $appointment->service_id) == $s->id ? 'selected' : '' }}>
                                {{ $s->name_fr }} ({{ $s->price ? $s->price.' DH' : 'Sur devis' }})
                            </option>
                        @endforeach
                    </select>
                    @error('service_id') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="scheduled_at">Date & Heure *</label>
                    <input type="datetime-local" id="scheduled_at" name="scheduled_at" value="{{ old('scheduled_at', $appointment->scheduled_at->format('Y-m-d\TH:i')) }}" required>
                    @error('scheduled_at') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="status">Statut *</label>
                    <select id="status" name="status" required>
                        @foreach(['planifie'=>'Planifié','termine'=>'Terminé','annule'=>'Annulé'] as $k => $v)
                            <option value="{{ $k }}" {{ old('status', $appointment->status) === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('status') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="notes">Notes d'intervention</label>
                <textarea id="notes" name="notes" placeholder="Instructions particulières, détails de contrôle, etc." style="height:100px">{{ old('notes', $appointment->notes) }}</textarea>
                @error('notes') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top:24px;display:flex;gap:12px;justify-content:flex-end">
                <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>
@endsection
