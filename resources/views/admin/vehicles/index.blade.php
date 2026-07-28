@extends('layouts.admin')
@section('title','Véhicules')
@section('breadcrumb','Véhicules')
@section('content')
<div class="page-header">
  <div><h1 class="page-title">Véhicules</h1><p class="page-subtitle">{{ $vehicles->total() }} véhicules enregistrés</p></div>
  <a href="{{ route('admin.vehicles.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter</a>
</div>
<div class="card" style="margin-bottom:20px"><div class="card-body" style="padding:16px 20px">
  <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
    <div style="flex:1;min-width:180px"><label>Rechercher</label><input type="text" name="search" value="{{ request('search') }}" placeholder="Immatriculation, marque..."></div>
    <div style="min-width:150px"><label>Urgence</label>
      <select name="urgency">
        <option value="">Toutes</option>
        <option value="expired" {{ request('urgency')==='expired'?'selected':'' }}>Expirés</option>
        <option value="critical" {{ request('urgency')==='critical'?'selected':'' }}>Critiques (≤7j)</option>
        <option value="urgent" {{ request('urgency')==='urgent'?'selected':'' }}>Urgents (≤15j)</option>
        <option value="warning" {{ request('urgency')==='warning'?'selected':'' }}>Attention (≤30j)</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filtrer</button>
    <a href="{{ route('admin.vehicles.index') }}" class="btn btn-ghost">Réinitialiser</a>
  </form>
</div></div>
<div class="admin-table-wrap">
  <table class="admin-table">
    <thead><tr><th>Immatriculation</th><th>Client</th><th>Type / Marque</th><th>Tachygraphe</th><th>Dernière vérif.</th><th>Prochaine vérif.</th><th>Urgence</th><th>Actions</th></tr></thead>
    <tbody>
      @forelse($vehicles as $v)
        @php $days = $v->days_until_next_check; @endphp
        <tr>
          <td><strong>{{ $v->plate }}</strong></td>
          <td><a href="{{ route('admin.clients.show', $v->client_id) }}" style="color:var(--blue);font-weight:600">{{ $v->client?->display_name }}</a></td>
          <td>{{ ucfirst($v->type) }}{{ $v->brand ? ' · '.$v->brand : '' }}</td>
          <td style="font-size:0.8rem">{{ $v->tachograph_type ?? '—' }}</td>
          <td>{{ $v->last_check_date?->format('d/m/Y') ?? '—' }}</td>
          <td>{{ $v->next_check_date?->format('d/m/Y') ?? '—' }}</td>
          <td>
            @if($days === null) <span class="badge badge-gray">—</span>
            @elseif($days < 0) <span class="badge badge-red">Expiré</span>
            @elseif($days <= 7) <span class="badge badge-red">{{ $days }}j</span>
            @elseif($days <= 15) <span class="badge badge-orange">{{ $days }}j</span>
            @elseif($days <= 30) <span class="badge" style="background:rgba(132,204,22,0.12);color:#65a30d">{{ $days }}j</span>
            @else <span class="badge badge-green">OK</span>
            @endif
          </td>
          <td><div style="display:flex;gap:6px">
            <a href="{{ route('admin.vehicles.show', $v) }}" class="btn btn-sm btn-ghost"><i class="fas fa-eye"></i></a>
            <a href="{{ route('admin.vehicles.edit', $v) }}" class="btn btn-sm btn-ghost"><i class="fas fa-edit"></i></a>
            <form method="POST" action="{{ route('admin.vehicles.destroy', $v) }}" style="display:inline">@csrf @method('DELETE')
              <button type="submit" class="btn btn-sm btn-danger" data-confirm="Supprimer ce véhicule ?"><i class="fas fa-trash"></i></button>
            </form>
          </div></td>
        </tr>
      @empty
        <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">Aucun véhicule trouvé</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
<div style="margin-top:16px">{{ $vehicles->links() }}</div>
@endsection
