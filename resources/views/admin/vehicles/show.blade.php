@extends('layouts.admin')
@section('title', 'Détails du véhicule')
@section('breadcrumb', 'Gestion › Véhicules › Détails')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $vehicle->plate }}</h1>
        <p class="page-subtitle">{{ $vehicle->brand }} {{ $vehicle->model }}</p>
    </div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="btn btn-secondary"><i class="fas fa-edit"></i> Modifier</a>
        <a href="{{ route('admin.vehicles.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:24px;align-items:start">
    <!-- Fiche Véhicule -->
    <div class="card">
        <div class="card-header"><h4><i class="fas fa-truck"></i> Fiche véhicule</h4></div>
        <div class="card-body" style="padding:20px">
            <div style="display:flex;flex-direction:column;gap:16px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600">Immatriculation</label>
                    <p style="font-size:1.1rem;font-family:monospace;font-weight:700;color:white">{{ $vehicle->plate }}</p>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600">Marque & Modèle</label>
                    <p style="font-size:1rem;color:var(--chrome)">{{ $vehicle->brand }} {{ $vehicle->model }}</p>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600">Type</label>
                    <p style="font-size:1rem;color:var(--chrome)">{{ ucfirst($vehicle->type) }}</p>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600">Propriétaire</label>
                    <p style="font-size:1rem;color:var(--chrome)">
                        @if($vehicle->client)
                            <a href="{{ route('admin.clients.show', $vehicle->client) }}" style="color:var(--blue-bright)">{{ $vehicle->client->contact_name }}</a>
                            @if($vehicle->client->company) <br><small style="color:var(--text-muted)">{{ $vehicle->client->company }}</small> @endif
                        @else
                            —
                        @endif
                    </p>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600">Dernier Contrôle</label>
                    <p style="font-size:1rem;color:var(--chrome)">{{ $vehicle->last_check_date?->format('d/m/Y') ?? '—' }}</p>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600">Échéance Prochain Contrôle</label>
                    <p style="font-size:1rem;color:var(--chrome)">
                        @if($vehicle->next_check_date)
                            @php
                                $days = now()->startOfDay()->diffInDays($vehicle->next_check_date, false);
                                $color = 'green';
                                if ($days <= 7) $color = 'red';
                                elseif ($days <= 30) $color = 'orange';
                            @endphp
                            <span class="badge badge-{{ $color }}">
                                {{ $vehicle->next_check_date->format('d/m/Y') }} 
                                <small>({{ $days >= 0 ? "J-$days" : "Retard de ".abs($days)." j" }})</small>
                            </span>
                        @else
                            —
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Rendez-vous liés au véhicule -->
    <div class="card">
        <div class="card-header" style="display:flex;justify-content:between;align-items:center">
            <h4><i class="fas fa-calendar-alt"></i> Interventions & Rendez-vous</h4>
            <a href="{{ route('admin.appointments.create', ['client_id' => $vehicle->client_id, 'vehicle_id' => $vehicle->id]) }}" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Nouveau RDV</a>
        </div>
        <div class="card-body" style="padding:0">
            <div class="admin-table-wrap" style="margin:0;border:none">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Date & Heure</th>
                            <th>Prestation</th>
                            <th>Statut</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            // Get appointments associated with this vehicle or filter them
                            $apts = \App\Models\Appointment::where('notes', 'like', '%'.$vehicle->plate.'%')
                                    ->orWhere('client_id', $vehicle->client_id)
                                    ->with('service')
                                    ->get();
                        @endphp
                        @forelse($apts as $apt)
                        <tr>
                            <td><strong>{{ $apt->scheduled_at->format('d/m/Y H:i') }}</strong></td>
                            <td>{{ $apt->service?->name_fr ?? '—' }}</td>
                            <td>
                                @php
                                    $statuses = ['planifie'=>'Planifié','termine'=>'Terminé','annule'=>'Annulé'];
                                    $colors = ['planifie'=>'blue','termine'=>'green','annule'=>'red'];
                                @endphp
                                <span class="badge badge-{{ $colors[$apt->status] ?? 'gray' }}">
                                    {{ $statuses[$apt->status] ?? $apt->status }}
                                </span>
                            </td>
                            <td style="font-size:0.85rem;color:var(--chrome)">{{ Str::limit($apt->notes, 40) }}</td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <a href="{{ route('admin.appointments.edit', $apt) }}" class="btn btn-sm btn-ghost" title="Modifier"><i class="fas fa-edit"></i></a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:24px;color:var(--text-muted)">Aucune intervention enregistrée pour ce véhicule.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
