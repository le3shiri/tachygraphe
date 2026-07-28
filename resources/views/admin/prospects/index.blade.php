@extends('layouts.admin')
@section('title','Prospects')
@section('breadcrumb','Commercial › Prospects')
@section('content')
<div class="page-header"><div><h1 class="page-title">Prospects</h1><p class="page-subtitle">Pipeline commercial</p></div><a href="{{ route('admin.prospects.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nouveau prospect</a></div>
<div class="card" style="margin-bottom:20px"><div class="card-body" style="padding:16px 20px"><form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
<div style="flex:1;min-width:180px"><label>Rechercher</label><input type="text" name="search" value="{{ request('search') }}" placeholder="Nom, entreprise..."></div>
<div style="min-width:140px"><label>Statut</label><select name="status"><option value="">Tous</option>@foreach(['nouveau'=>'Nouveau','contacte'=>'Contacté','devis_envoye'=>'Devis envoyé','gagne'=>'Gagné','perdu'=>'Perdu'] as $v=>$l)<option value="{{ $v }}" {{ request('status')===$v?'selected':'' }}>{{ $l }}</option>@endforeach</select></div>
<div style="min-width:140px"><label>Source</label><select name="source"><option value="">Toutes</option>@foreach(['google'=>'Google','facebook'=>'Facebook','whatsapp'=>'WhatsApp','telephone'=>'Téléphone','email'=>'Email'] as $v=>$l)<option value="{{ $v }}" {{ request('source')===$v?'selected':'' }}>{{ $l }}</option>@endforeach</select></div>
<button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filtrer</button>
<a href="{{ route('admin.prospects.index') }}" class="btn btn-ghost">Réinitialiser</a>
</form></div></div>
<div class="admin-table-wrap"><table class="admin-table">
<thead><tr><th>Nom</th><th>Entreprise</th><th>Téléphone</th><th>Source</th><th>Statut</th><th>Suivi</th><th>Actions</th></tr></thead>
<tbody>
@forelse($prospects as $p)
@php $statusColors=['nouveau'=>'blue','contacte'=>'orange','devis_envoye'=>'orange','gagne'=>'green','perdu'=>'red']; @endphp
<tr>
<td><strong>{{ $p->name }}</strong></td>
<td>{{ $p->company ?? '—' }}</td>
<td>{{ $p->phone ?? '—' }}</td>
<td><span class="badge badge-gray">{{ \App\Models\Prospect::SOURCES[$p->source] ?? $p->source }}</span></td>
<td><span class="badge badge-{{ $statusColors[$p->status] ?? 'gray' }}">{{ \App\Models\Prospect::STATUSES[$p->status] ?? $p->status }}</span></td>
<td style="font-size:0.8rem">{{ $p->next_followup?->format('d/m/Y') ?? '—' }}</td>
<td><div style="display:flex;gap:6px">
<a href="{{ route('admin.prospects.edit', $p) }}" class="btn btn-sm btn-ghost"><i class="fas fa-edit"></i></a>
<form method="POST" action="{{ route('admin.prospects.destroy', $p) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" data-confirm="Supprimer ?"><i class="fas fa-trash"></i></button></form>
</div></td>
</tr>
@empty
<tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">Aucun prospect</td></tr>
@endforelse
</tbody></table></div>
<div style="margin-top:16px">{{ $prospects->links() }}</div>
@endsection
