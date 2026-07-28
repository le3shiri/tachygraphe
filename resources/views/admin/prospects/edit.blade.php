@extends('layouts.admin')
@section('title', 'Modifier le prospect')
@section('breadcrumb', 'Commercial › Prospects › Modifier')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Modifier le prospect</h1>
        <p class="page-subtitle">{{ $prospect->name }}</p>
    </div>
    <a href="{{ route('admin.prospects.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Annuler</a>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header"><h4><i class="fas fa-edit"></i> Formulaire de modification</h4></div>
    <div class="card-body" style="padding:24px">
        <form method="POST" action="{{ route('admin.prospects.update', $prospect) }}">
            @csrf
            @method('PUT')
            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="name">Nom du contact *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $prospect->name) }}" required placeholder="Ex: Karim Bensalah">
                    @error('name') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="company">Entreprise</label>
                    <input type="text" id="company" name="company" value="{{ old('company', $prospect->company) }}" placeholder="Ex: Société de Transport Bensalah">
                    @error('company') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="phone">Téléphone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $prospect->phone) }}" placeholder="Ex: +212611223344">
                    @error('phone') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $prospect->email) }}" placeholder="Ex: contact@bensalah.ma">
                    @error('email') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="source">Source *</label>
                    <select id="source" name="source" required>
                        @foreach(['google'=>'Google / Recherche','facebook'=>'Réseaux Sociaux','whatsapp'=>'WhatsApp','telephone'=>'Appel Téléphonique','email'=>'Email'] as $k => $v)
                            <option value="{{ $k }}" {{ old('source', $prospect->source) === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('source') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="status">Statut *</label>
                    <select id="status" name="status" required>
                        @foreach(['nouveau'=>'Nouveau','contacte'=>'Contacté','devis_envoye'=>'Devis envoyé','gagne'=>'Gagné (Client)','perdu'=>'Perdu'] as $k => $v)
                            <option value="{{ $k }}" {{ old('status', $prospect->status) === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('status') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label for="next_followup">Date de relance</label>
                    <input type="date" id="next_followup" name="next_followup" value="{{ old('next_followup', $prospect->next_followup?->format('Y-m-d')) }}">
                    @error('next_followup') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="notes">Notes / Détails du projet</label>
                <textarea id="notes" name="notes" placeholder="Détails sur sa demande, devis à envoyer, tarifs négociés, etc." style="height:100px">{{ old('notes', $prospect->notes) }}</textarea>
                @error('notes') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top:24px;display:flex;gap:12px;justify-content:flex-end">
                <a href="{{ route('admin.prospects.index') }}" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>
@endsection
