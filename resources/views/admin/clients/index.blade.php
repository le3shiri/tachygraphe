@extends('layouts.admin')
@section('title','Clients')
@section('breadcrumb','Clients')
@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Clients</h1>
    <p class="page-subtitle">{{ $clients->total() }} clients enregistrés</p>
  </div>
  <a href="{{ route('admin.clients.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nouveau client</a>
</div>
<div class="card" style="margin-bottom:20px">
  <div class="card-body" style="padding:16px 20px">
    <form method="GET" style="display:flex;gap:12px;align-items:flex-end">
      <div style="flex:1">
        <label>Rechercher</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom, entreprise, téléphone...">
      </div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Rechercher</button>
      <a href="{{ route('admin.clients.index') }}" class="btn btn-ghost">Réinitialiser</a>
    </form>
  </div>
</div>
<div class="admin-table-wrap">
  <table class="admin-table">
    <thead><tr><th>Nom / Entreprise</th><th>Téléphone</th><th>Email</th><th>Ville</th><th>Véhicules</th><th>Statut</th><th>Actions</th></tr></thead>
    <tbody>
      @forelse($clients as $c)
        <tr>
          <td>
            <div style="font-weight:600">{{ $c->display_name }}</div>
            @if($c->company && $c->company !== $c->contact_name)
              <div style="font-size:0.8rem;color:var(--text-muted)">{{ $c->contact_name }}</div>
            @endif
          </td>
          <td>{{ $c->phone }}</td>
          <td>{{ $c->email ?? '—' }}</td>
          <td>{{ $c->city ?? '—' }}</td>
          <td><span class="badge badge-blue">{{ $c->vehicles_count }}</span></td>
          <td>
            <span class="badge {{ $c->active ? 'badge-green' : 'badge-gray' }}">{{ $c->active ? 'Actif' : 'Inactif' }}</span>
          </td>
          <td>
            <div style="display:flex;gap:6px">
              <a href="{{ route('admin.clients.show', $c) }}" class="btn btn-sm btn-ghost"><i class="fas fa-eye"></i></a>
              <a href="{{ route('admin.clients.edit', $c) }}" class="btn btn-sm btn-ghost"><i class="fas fa-edit"></i></a>
              <form method="POST" action="{{ route('admin.clients.destroy', $c) }}" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" data-confirm="Supprimer ce client ?"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">Aucun client trouvé</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
<div style="margin-top:16px">{{ $clients->links() }}</div>
@endsection
