@extends('layouts.admin')
@section('title','Rendez-vous')
@section('breadcrumb','Rendez-vous')
@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Rendez-vous</h1>
    <p class="page-subtitle">{{ $appointments->total() }} rendez-vous au total</p>
  </div>
  <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nouveau</a>
</div>

{{-- Filters --}}
<div class="card" style="margin-bottom:20px">
  <div class="card-body" style="padding:16px 20px">
    <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
      <div style="flex:1;min-width:180px">
        <label>Rechercher client</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom, entreprise...">
      </div>
      <div style="min-width:150px">
        <label>Statut</label>
        <select name="status">
          <option value="">Tous</option>
          @foreach(['planifie'=>'Planifié','confirme'=>'Confirmé','en_cours'=>'En cours','termine'=>'Terminé','annule'=>'Annulé'] as $v=>$l)
            <option value="{{ $v }}" {{ request('status')===$v?'selected':'' }}>{{ $l }}</option>
          @endforeach
        </select>
      </div>
      <div style="min-width:160px">
        <label>Date</label>
        <input type="date" name="date" value="{{ request('date') }}">
      </div>
      <button type="submit" class="btn btn-primary" style="margin-top:auto"><i class="fas fa-search"></i> Filtrer</button>
      <a href="{{ route('admin.appointments.index') }}" class="btn btn-ghost" style="margin-top:auto">Réinitialiser</a>
    </form>
  </div>
</div>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead><tr>
      <th>Date & Heure</th><th>Client</th><th>Service</th><th>Véhicule</th><th>Durée</th><th>Statut</th><th>Actions</th>
    </tr></thead>
    <tbody>
      @forelse($appointments as $a)
        @php $colors = ['planifie'=>'blue','confirme'=>'green','en_cours'=>'orange','termine'=>'gray','annule'=>'red']; @endphp
        <tr>
          <td>
            <div style="font-weight:600">{{ $a->scheduled_at->format('d/m/Y') }}</div>
            <div style="font-size:0.8rem;color:var(--text-muted)">{{ $a->scheduled_at->format('H:i') }}</div>
          </td>
          <td>
            <div style="font-weight:600">{{ $a->client?->display_name ?? '—' }}</div>
            <div style="font-size:0.8rem;color:var(--text-muted)">{{ $a->client?->phone }}</div>
          </td>
          <td>{{ $a->service?->name_fr ?? '—' }}</td>
          <td>{{ $a->vehicle?->plate ?? '—' }}</td>
          <td>{{ $a->duration_minutes ?? 60 }} min</td>
          <td><span class="badge badge-{{ $colors[$a->status] ?? 'gray' }}">{{ $a->status_label }}</span></td>
          <td>
            <div style="display:flex;gap:6px">
              <a href="{{ route('admin.appointments.edit', $a) }}" class="btn btn-sm btn-ghost"><i class="fas fa-edit"></i></a>
              <form method="POST" action="{{ route('admin.appointments.destroy', $a) }}" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" data-confirm="Supprimer ce rendez-vous ?"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">Aucun rendez-vous trouvé</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
<div style="margin-top:16px">{{ $appointments->links() }}</div>
@endsection
