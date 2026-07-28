@extends('layouts.admin')
@section('title', "Détails de l'équipement")
@section('breadcrumb', 'Gestion › Équipements › Détails')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $equipment->name }}</h1>
        <p class="page-subtitle">{{ $equipment->brand }} {{ $equipment->model }}</p>
    </div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('admin.equipments.edit', $equipment) }}" class="btn btn-secondary"><i class="fas fa-edit"></i> Modifier</a>
        <a href="{{ route('admin.equipments.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header"><h4><i class="fas fa-microscope"></i> Fiche Équipement</h4></div>
    <div class="card-body" style="padding:24px">
        <div style="display:flex;flex-direction:column;gap:20px">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Nom de l'instrument</label>
                    <span style="font-size:1.1rem;font-weight:700;color:white">{{ $equipment->name }}</span>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Marque & Modèle</label>
                    <span style="font-size:1.1rem;color:var(--chrome)">{{ $equipment->brand }} {{ $equipment->model }}</span>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Numéro de série</label>
                    <span style="font-size:1.1rem;font-family:monospace;color:white">{{ $equipment->serial_number ?? '—' }}</span>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Date d'achat</label>
                    <span style="font-size:1.1rem;color:var(--chrome)">{{ $equipment->purchase_date?->format('d/m/Y') ?? '—' }}</span>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Dernier étalonnage</label>
                    <span style="font-size:1.1rem;color:white">{{ $equipment->last_calibration_date?->format('d/m/Y') ?? '—' }}</span>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Prochain étalonnage (Échéance)</label>
                    <span style="font-size:1.1rem;color:white">
                        @if($equipment->next_calibration_date)
                            @php
                                $days = now()->startOfDay()->diffInDays($equipment->next_calibration_date, false);
                                $color = 'green';
                                if ($days <= 15) $color = 'red';
                                elseif ($days <= 45) $color = 'orange';
                            @endphp
                            <span class="badge badge-{{ $color }}">
                                {{ $equipment->next_calibration_date->format('d/m/Y') }} 
                                <small>({{ $days >= 0 ? "J-$days" : "Retard de ".abs($days)." j" }})</small>
                            </span>
                        @else
                            —
                        @endif
                    </span>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Statut opérationnel</label>
                    @php
                        $statuses = ['operationnel'=>'Opérationnel','en_maintenance'=>'En maintenance','hors_service'=>'Hors service'];
                        $colors = ['operationnel'=>'green','en_maintenance'=>'orange','hors_service'=>'red'];
                    @endphp
                    <span class="badge badge-{{ $colors[$equipment->status] ?? 'gray' }}" style="font-size:0.95rem">
                        {{ $statuses[$equipment->status] ?? $equipment->status }}
                    </span>
                </div>
            </div>

            @if($equipment->notes)
            <div>
                <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Notes de suivi / Historique d'entretien</label>
                <p style="font-size:0.95rem;color:var(--chrome);background:rgba(255,255,255,0.03);padding:12px;border-radius:8px;border:1px solid rgba(250,250,250,0.05);line-height:1.6;white-space:pre-wrap">{{ $equipment->notes }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
