@extends('layouts.public')
@section('title','FAQ')
@section('content')
<section class="page-hero"><div class="page-hero-grid"></div><div class="container page-hero-content"><span class="section-badge"><i class="fas fa-question-circle"></i> FAQ</span><h1>Questions fréquentes</h1><p>Trouvez les réponses à vos questions sur les chronotachygraphes</p></div></section>
<section class="section"><div class="container">
  <div class="faq-list">
    @forelse($faqs as $faq)
      <div class="faq-item">
        <div class="faq-question"><span>{{ $faq->question_fr }}</span><div class="faq-toggle"><i class="fas fa-plus"></i></div></div>
        <div class="faq-answer">{{ $faq->answer_fr }}</div>
      </div>
    @empty
      <p style="text-align:center;color:var(--text-muted)">Aucune FAQ disponible pour le moment.</p>
    @endforelse
  </div>
</div></section>
<section class="cta-band"><div class="container"><h2>Vous avez une autre question ?</h2><p>Contactez-nous directement, nous serons ravis de vous aider.</p><a href="{{ route('contact') }}" class="btn-white"><i class="fas fa-envelope"></i> Nous contacter</a></div></section>
@endsection
