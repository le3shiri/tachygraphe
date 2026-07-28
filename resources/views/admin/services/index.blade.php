@extends('layouts.admin')
@section('title', 'Services / Prestations')
@section('breadcrumb', 'Gestion › Services')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Prestations & Services</h1>
        <p class="page-subtitle">Gestion du catalogue de prestations techniques</p>
    </div>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nouveau service</a>
</div>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Icône</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Durée</th>
                <th>Tarif indicatif</th>
                <th>Statut</th>
                <th>Ordre</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $s)
            <tr>
                <td style="text-align:center;font-size:1.2rem;color:var(--blue-bright)">
                    <i class="fas {{ $s->icon ?? 'fa-tools' }}"></i>
                </td>
                <td><strong>{{ $s->name_fr }}</strong></td>
                <td style="font-size:0.875rem;color:var(--chrome)">{{ Str::limit($s->description_fr, 80) }}</td>
                <td>{{ $s->duration ?? '—' }} min</td>
                <td><strong>{{ $s->price ? $s->price . ' DH' : 'Sur devis' }}</strong></td>
                <td>
                    <span class="badge badge-{{ $s->active ? 'green' : 'red' }}">
                        {{ $s->active ? 'Actif' : 'Inactif' }}
                    </span>
                </td>
                <td>{{ $s->order }}</td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('admin.services.edit', $s) }}" class="btn btn-sm btn-ghost"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('admin.services.destroy', $s) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Confirmer la suppression ?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">Aucun service enregistré.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
