@extends('layouts.public')
@section('title','Actualités')
@section('content')
<section class="page-hero"><div class="page-hero-grid"></div><div class="container page-hero-content"><span class="section-badge"><i class="fas fa-newspaper"></i> Blog</span><h1>Actualités & Blog</h1><p>Conseils techniques et actualités du transport routier</p></div></section>
<section class="section"><div class="container">
  @if($posts->isEmpty())
    <div style="text-align:center;padding:80px 0;color:var(--text-muted)">
      <i class="fas fa-newspaper" style="font-size:3rem;margin-bottom:16px;display:block;opacity:0.3"></i>
      <p>Aucun article publié pour le moment. Revenez bientôt !</p>
    </div>
  @else
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:28px">
      @foreach($posts as $post)
        <article style="background:white;border:1px solid #e4e8f0;border-radius:var(--radius-lg);overflow:hidden;transition:all 0.3s;box-shadow:var(--shadow)" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='var(--shadow-lg)'" onmouseout="this.style.transform='';this.style.boxShadow='var(--shadow)'">
          @if($post->image)<img src="{{ asset('storage/'.$post->image) }}" style="width:100%;height:200px;object-fit:cover" alt="{{ $post->title_fr }}">@endif
          <div style="padding:24px">
            @if($post->category)<span style="font-size:0.75rem;font-weight:700;color:var(--blue);text-transform:uppercase;letter-spacing:0.08em">{{ $post->category }}</span>@endif
            <h2 style="font-size:1.1rem;font-weight:700;margin:8px 0 12px;line-height:1.4">{{ $post->title_fr }}</h2>
            @if($post->excerpt_fr)<p style="color:var(--text-muted);font-size:0.875rem;line-height:1.7;margin-bottom:16px">{{ $post->excerpt_fr }}</p>@endif
            <div style="display:flex;align-items:center;justify-content:space-between">
              <span style="font-size:0.8rem;color:var(--text-muted)">{{ $post->published_at?->format('d/m/Y') }}</span>
              <a href="{{ route('blog.post', $post->slug) }}" style="color:var(--blue);font-size:0.875rem;font-weight:600">Lire la suite →</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
    <div style="margin-top:40px">{{ $posts->links() }}</div>
  @endif
</div></section>
@endsection
