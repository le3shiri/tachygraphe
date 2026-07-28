@extends('layouts.admin')
@section('title', 'Messages de contact')
@section('breadcrumb', 'Communication › Messages')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Messages reçus</h1>
        <p class="page-subtitle">Suivi des demandes d'informations depuis le site web</p>
    </div>
</div>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Statut</th>
                <th>Expéditeur</th>
                <th>Sujet</th>
                <th>Téléphone</th>
                <th>Reçu le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contacts as $msg)
            <tr style="{{ !$msg->read ? 'background:rgba(30,95,168,0.06);font-weight:600' : '' }}">
                <td>
                    <span class="badge badge-{{ $msg->read ? 'gray' : 'blue' }}">
                        {{ $msg->read ? 'Lu' : 'Non lu' }}
                    </span>
                </td>
                <td>
                    <strong>{{ $msg->name }}</strong><br>
                    <small style="color:var(--text-muted)">{{ $msg->email }}</small>
                </td>
                <td>{{ Str::limit($msg->subject, 60) }}</td>
                <td>{{ $msg->phone ?? '—' }}</td>
                <td>{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('admin.contacts.show', $msg) }}" class="btn btn-sm btn-ghost" title="Lire"><i class="fas fa-eye"></i></a>
                        @if(!$msg->read)
                        <form method="POST" action="{{ route('admin.contacts.mark-read', $msg) }}" style="display:inline">
                            @csrf
                            <button class="btn btn-sm btn-ghost" title="Marquer comme lu"><i class="fas fa-check"></i></button>
                        </form>
                        @endif
                        <form method="POST" action="{{ route('admin.contacts.destroy', $msg) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce message ?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted)">Aucun message reçu.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:20px">
    {{ $contacts->links() }}
</div>
@endsection
