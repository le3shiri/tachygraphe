@extends('layouts.public')
@section('title', $post->title_fr)
@section('content')
<section class="page-hero"><div class="page-hero-grid"></div><div class="container page-hero-content"><h1>{{ $post->title_fr }}</h1><p>{{ $post->published_at?->format('d F Y') }}</p></div></section>
<section class="section"><div class="container" style="max-width:800px">
<div style="background:white;border-radius:var(--radius-lg);padding:40px;border:1px solid #e4e8f0;box-shadow:var(--shadow)">
<div style="line-height:1.9;color:var(--text);">{!! nl2br(e($post->content_fr)) !!}</div>
</div>
<div style="margin-top:40px"><a href="{{ route('blog') }}" class="btn-secondary" style="display:inline-flex"><i class="fas fa-arrow-left" style="margin-right:8px"></i> Retour aux actualités</a></div>
</div></section>
@endsection
