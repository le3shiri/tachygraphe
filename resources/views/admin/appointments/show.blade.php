@extends('layouts.admin')
@section('title', 'Détails du rendez-vous')
@section('breadcrumb', 'Principal › Rendez-vous › Détails')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Rendez-vous du {{ $appointment->scheduled_at->format('d/m/Y \à H:i') }}</h1>
        <p class="page-subtitle">Statut : {{ ucfirst($appointment->status) }}</p>
    </div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('admin.appointments.edit', $appointment) }}" class="btn btn-secondary"><i class="fas fa-edit"></i> Modifier</a>
        <a href="{{ route('admin.appointments.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header"><h4><i class="fas fa-calendar-check"></i> Fiche d'intervention</h4></div>
    <div class="card-body" style="padding:24px">
        <div style="display:flex;flex-direction:column;gap:20px">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Client</label>
                    @if($appointment->client)
                        <span style="font-size:1.1rem;font-weight:700;color:white;display:block">
                            <a href="{{ route('admin.clients.show', $appointment->client) }}" style="color:var(--blue-bright)">{{ $appointment->client->contact_name }}</a>
                        </span>
                        @if($appointment->client->company) <small style="color:var(--text-muted)">{{ $appointment->client->company }}</small> @endif
                    @else
                        <span style="font-size:1.1rem;color:var(--text-muted)">—</span>
                    @endif
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Véhicule associé</label>
                    @if($appointment->vehicle)
                        <span style="font-size:1.1rem;font-family:monospace;font-weight:700;color:white;display:block">
                            <a href="{{ route('admin.vehicles.show', $appointment->vehicle) }}" style="color:var(--blue-bright)">{{ $appointment->vehicle->plate }}</a>
                        </span>
                        <small style="color:var(--text-muted)">{{ $appointment->vehicle->brand }} {{ $appointment->vehicle->model }}</small>
                    @else
                        <span style="font-size:1.1rem;color:var(--text-muted)">—</span>
                    @endif
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Date & Heure de l'intervention</label>
                    <span style="font-size:1.1rem;color:white">{{ $appointment->scheduled_at->format('d F Y \à H\hi') }}</span>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Type d'intervention (Service)</label>
                    <span style="font-size:1.1rem;color:var(--chrome)">{{ $appointment->service?->name_fr ?? '—' }}</span>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Statut</label>
                    @php
                        $statuses = ['planifie'=>'Planifié','termine'=>'Terminé','annule'=>'Annulé'];
                        $colors = ['planifie'=>'blue','termine'=>'green','annule'=>'red'];
                    @endphp
                    <span class="badge badge-{{ $colors[$appointment->status] ?? 'gray' }}" style="font-size:0.9rem">
                        {{ $statuses[$appointment->status] ?? $appointment->status }}
                    </span>
                </div>
            </div>

            @if($appointment->notes)
            <div>
                <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Notes d'intervention / Instructions</label>
                <p style="font-size:0.95rem;color:var(--chrome);background:rgba(255,255,255,0.03);padding:12px;border-radius:8px;border:1px solid rgba(250,250,250,0.05);line-height:1.6;white-space:pre-wrap">{{ $appointment->notes }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
