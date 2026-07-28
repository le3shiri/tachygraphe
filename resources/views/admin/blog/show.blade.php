@extends('layouts.admin')
@section('title', "Détails de l'article")
@section('breadcrumb', 'Communication › Blog › Détails')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $blog->title_fr }}</h1>
        <p class="page-subtitle">Auteur : {{ $blog->author?->name ?? '—' }} | Catégorie : {{ $blog->category ?? '—' }}</p>
    </div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('admin.blog.edit', $blog) }}" class="btn btn-secondary"><i class="fas fa-edit"></i> Modifier</a>
        <a href="{{ route('admin.blog.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
</div>

<div class="card" style="max-width:900px">
    <div class="card-header"><h4><i class="fas fa-newspaper"></i> Fiche Article</h4></div>
    <div class="card-body" style="padding:24px">
        <div style="display:flex;flex-direction:column;gap:20px">
            <div>
                <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Titre</label>
                <span style="font-size:1.25rem;font-weight:700;color:white">{{ $blog->title_fr }}</span>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Statut</label>
                    <span class="badge badge-{{ $blog->published_at ? 'green' : 'gray' }}">
                        {{ $blog->published_at ? 'Publié le '.$blog->published_at->format('d/m/Y H:i') : 'Brouillon' }}
                    </span>
                </div>
                <div>
                    <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Catégorie</label>
                    <span style="font-size:1.1rem;color:var(--chrome)">{{ $blog->category ?? '—' }}</span>
                </div>
            </div>

            @if($blog->excerpt_fr)
            <div>
                <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Extrait (Description courte)</label>
                <p style="font-size:1rem;color:var(--chrome);font-style:italic;background:rgba(255,255,255,0.01);padding:10px;border-radius:6px;border-left:3px solid var(--blue-bright)">{{ $blog->excerpt_fr }}</p>
            </div>
            @endif

            <div>
                <label style="font-size:0.75rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px">Contenu de l'article</label>
                <div style="font-size:1rem;color:var(--chrome);background:rgba(255,255,255,0.03);padding:16px;border-radius:8px;border:1px solid rgba(250,250,250,0.05);line-height:1.7;min-height:200px">
                    {!! nl2br(e($blog->content_fr)) !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
