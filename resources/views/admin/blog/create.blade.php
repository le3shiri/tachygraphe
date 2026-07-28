@extends('layouts.admin')
@section('title', 'Nouvel article')
@section('breadcrumb', 'Communication › Blog › Nouveau')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Nouvel article</h1>
        <p class="page-subtitle">Rédiger un nouvel article technique ou une actualité</p>
    </div>
    <a href="{{ route('admin.blog.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Retour</a>
</div>

<div class="card" style="max-width:900px">
    <div class="card-header"><h4><i class="fas fa-plus"></i> Formulaire de rédaction</h4></div>
    <div class="card-body" style="padding:24px">
        <form method="POST" action="{{ route('admin.blog.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group" style="flex:2">
                    <label for="title_fr">Titre de l'article (FR) *</label>
                    <input type="text" id="title_fr" name="title_fr" value="{{ old('title_fr') }}" required placeholder="Ex: La nouvelle réglementation sur les chronotachygraphes intelligents">
                    @error('title_fr') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1">
                    <label for="category">Catégorie</label>
                    <input type="text" id="category" name="category" value="{{ old('category') }}" placeholder="Ex: Réglementation, Technique">
                    @error('category') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="excerpt_fr">Description courte (Extrait) <small style="color:var(--text-muted)">(S'affiche sur la liste des articles)</small></label>
                <input type="text" id="excerpt_fr" name="excerpt_fr" value="{{ old('excerpt_fr') }}" placeholder="Résumé succinct du sujet de l'article">
                @error('excerpt_fr') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="content_fr">Contenu de l'article *</label>
                <textarea id="content_fr" name="content_fr" required placeholder="Écrivez le contenu en HTML ou texte brut ici..." style="height:250px">{{ old('content_fr') }}</textarea>
                @error('content_fr') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="published" style="display:flex;align-items:center;gap:8px;cursor:pointer;text-transform:none">
                    <input type="hidden" name="published" value="0">
                    <input type="checkbox" id="published" name="published" value="1" {{ old('published') ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--blue-bright)">
                    <span>Publier immédiatement l'article sur le site</span>
                </label>
                @error('published') <span style="color:var(--red);font-size:0.8rem;margin-top:4px;display:block">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top:24px;display:flex;gap:12px;justify-content:flex-end">
                <a href="{{ route('admin.blog.index') }}" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer l'article</button>
            </div>
        </form>
    </div>
</div>
@endsection
