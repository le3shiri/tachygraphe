@extends('layouts.admin')
@section('title', 'Articles de blog')
@section('breadcrumb', 'Communication › Blog')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Articles d'actualités</h1>
        <p class="page-subtitle">Gestion des publications et guides techniques du site</p>
    </div>
    <a href="{{ route('admin.blog.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nouvel article</a>
</div>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Auteur</th>
                <th>Statut</th>
                <th>Publié le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
            <tr>
                <td>
                    <strong>{{ $post->title_fr }}</strong><br>
                    <small style="color:var(--text-muted)">{{ Str::limit($post->excerpt_fr, 60) }}</small>
                </td>
                <td>{{ $post->category ?? '—' }}</td>
                <td>{{ $post->author?->name ?? '—' }}</td>
                <td>
                    <span class="badge badge-{{ $post->published_at ? 'green' : 'gray' }}">
                        {{ $post->published_at ? 'Publié' : 'Brouillon' }}
                    </span>
                </td>
                <td>{{ $post->published_at?->format('d/m/Y H:i') ?? '—' }}</td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('admin.blog.show', $post) }}" class="btn btn-sm btn-ghost" title="Détails"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.blog.edit', $post) }}" class="btn btn-sm btn-ghost" title="Modifier"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Confirmer la suppression ?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted)">Aucun article enregistré.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:20px">
    {{ $posts->links() }}
</div>
@endsection
