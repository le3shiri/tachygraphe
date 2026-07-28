@extends('layouts.admin')
@section('title', 'Équipements de mesure')
@section('breadcrumb', 'Gestion › Équipements')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Équipements & Métrologie</h1>
        <p class="page-subtitle">Suivi des instruments de mesure et étalonnages réglementaires</p>
    </div>
    <a href="{{ route('admin.equipments.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nouvel équipement</a>
</div>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Nom de l'instrument</th>
                <th>Marque & Modèle</th>
                <th>N° de Série</th>
                <th>Dernier Étalonnage</th>
                <th>Prochain Étalonnage</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($equipments as $e)
            <tr>
                <td><strong>{{ $e->name }}</strong></td>
                <td>{{ $e->brand }} {{ $e->model }}</td>
                <td><span style="font-family:monospace">{{ $e->serial_number ?? '—' }}</span></td>
                <td>{{ $e->last_calibration_date?->format('d/m/Y') ?? '—' }}</td>
                <td>
                    @if($e->next_calibration_date)
                        @php
                            $days = now()->startOfDay()->diffInDays($e->next_calibration_date, false);
                            $color = 'green';
                            if ($days <= 15) $color = 'red';
                            elseif ($days <= 45) $color = 'orange';
                        @endphp
                        <span class="badge badge-{{ $color }}">
                            {{ $e->next_calibration_date->format('d/m/Y') }} 
                            <small>({{ $days >= 0 ? "J-$days" : "Retard de ".abs($days)." j" }})</small>
                        </span>
                    @else
                        —
                    @endif
                </td>
                <td>
                    @php
                        $statuses = ['operationnel'=>'Opérationnel','en_maintenance'=>'En maintenance','hors_service'=>'Hors service'];
                        $colors = ['operationnel'=>'green','en_maintenance'=>'orange','hors_service'=>'red'];
                    @endphp
                    <span class="badge badge-{{ $colors[$e->status] ?? 'gray' }}">
                        {{ $statuses[$e->status] ?? $e->status }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('admin.equipments.show', $e) }}" class="btn btn-sm btn-ghost" title="Détails"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.equipments.edit', $e) }}" class="btn btn-sm btn-ghost" title="Modifier"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('admin.equipments.destroy', $e) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet équipement ?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">Aucun équipement enregistré.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
