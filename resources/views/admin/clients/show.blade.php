@extends('layouts.admin')
@section('title', 'Détails du client')
@section('breadcrumb', 'Gestion › Clients › Détails')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $client->contact_name }}</h1>
        <p class="page-subtitle">{{ $client->company ?? 'Particulier' }}</p>
    </div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-secondary"><i class="fas fa-edit"></i> Modifier</a>
        <a href="{{ route('admin.clients.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:24px;align-items:start">
    <!-- Fiche Client -->
    <div class="card">
        <div class="card-header"><h4><i class="fas fa-user-tag"></i> Fiche client</h4></div>
        <div class="card-body" style="padding:20px">
            <div style="display:flex;flex-direction:column;gap:16px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600">Nom du contact</label>
                    <p style="font-size:1.05rem;font-weight:700;color:white">{{ $client->contact_name }}</p>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600">Entreprise</label>
                    <p style="font-size:1rem;color:var(--chrome)">{{ $client->company ?? '—' }}</p>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600">Téléphone</label>
                    <p style="font-size:1rem;color:var(--chrome)">
                        <a href="tel:{{ $client->phone }}" style="color:var(--blue-bright)">{{ $client->phone }}</a>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $client->phone) }}" target="_blank" style="margin-left:8px;color:#25d366" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </p>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600">Adresse email</label>
                    <p style="font-size:1rem;color:var(--chrome)">{{ $client->email ?? '—' }}</p>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600">Ville / Adresse</label>
                    <p style="font-size:1rem;color:var(--chrome)">{{ $client->city ?? '' }}{{ $client->address ? ', '.$client->address : '' }}@if(!$client->city && !$client->address)— @endif</p>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600">Statut</label>
                    <div>
                        <span class="badge badge-{{ $client->active ? 'green' : 'red' }}">
                            {{ $client->active ? 'Actif' : 'Inactif' }}
                        </span>
                    </div>
                </div>
                @if($client->notes)
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600">Notes internes</label>
                    <p style="font-size:0.875rem;color:var(--chrome);background:rgba(255,255,255,0.03);padding:10px;border-radius:6px;border:1px solid rgba(250,250,250,0.05)">{{ $client->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Véhicules et Rendez-vous -->
    <div style="display:flex;flex-direction:column;gap:24px">
        <!-- Véhicules -->
        <div class="card">
            <div class="card-header" style="display:flex;justify-content:between;align-items:center">
                <h4><i class="fas fa-truck"></i> Véhicules associés ({{ $client->vehicles->count() }})</h4>
                <a href="{{ route('admin.vehicles.create', ['client_id' => $client->id]) }}" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Associer un véhicule</a>
            </div>
            <div class="card-body" style="padding:0">
                <div class="admin-table-wrap" style="margin:0;border:none">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Immatriculation</th>
                                <th>Marque & Modèle</th>
                                <th>Type</th>
                                <th>Dernier Contrôle</th>
                                <th>Prochain Contrôle</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($client->vehicles as $v)
                            <tr>
                                <td><span style="font-family:monospace;font-weight:700;background:rgba(255,255,255,0.08);padding:4px 8px;border-radius:4px">{{ $v->plate }}</span></td>
                                <td><strong>{{ $v->brand }}</strong> {{ $v->model }}</td>
                                <td>{{ ucfirst($v->type) }}</td>
                                <td>{{ $v->last_check_date?->format('d/m/Y') ?? '—' }}</td>
                                <td>
                                    @if($v->next_check_date)
                                        @php
                                            $days = now()->startOfDay()->diffInDays($v->next_check_date, false);
                                            $color = 'green';
                                            if ($days <= 7) $color = 'red';
                                            elseif ($days <= 30) $color = 'orange';
                                        @endphp
                                        <span class="badge badge-{{ $color }}">
                                            {{ $v->next_check_date->format('d/m/Y') }} 
                                            <small>({{ $days >= 0 ? "J-$days" : "Retard de ".abs($days)." j" }})</small>
                                        </span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px">
                                        <a href="{{ route('admin.vehicles.edit', $v) }}" class="btn btn-sm btn-ghost" title="Modifier"><i class="fas fa-edit"></i></a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" style="text-align:center;padding:24px;color:var(--text-muted)">Aucun véhicule enregistré pour ce client.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Rendez-vous -->
        <div class="card">
            <div class="card-header" style="display:flex;justify-content:between;align-items:center">
                <h4><i class="fas fa-calendar-check"></i> Historique des rendez-vous ({{ $client->appointments->count() }})</h4>
                <a href="{{ route('admin.appointments.create', ['client_id' => $client->id]) }}" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Nouveau RDV</a>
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
                            @forelse($client->appointments as $apt)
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
                                <td colspan="5" style="text-align:center;padding:24px;color:var(--text-muted)">Aucun rendez-vous enregistré pour ce client.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
