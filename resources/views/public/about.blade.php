@extends('layouts.public')
@section('title','À propos')
@section('content')
<section class="page-hero"><div class="page-hero-grid"></div><div class="container page-hero-content"><span class="section-badge" style="margin-bottom:16px"><i class="fas fa-info-circle"></i> À propos</span><h1>Qui sommes-nous ?</h1><p>Centre spécialisé dans les chronotachygraphes au Maroc</p></div></section>
<section class="section"><div class="container">
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center;margin-bottom:72px">
    <div>
      <span class="section-badge"><i class="fas fa-bullseye"></i> Notre mission</span>
      <h2 class="section-title" style="margin-top:12px">Une expertise technique au service du transport</h2>
      <p style="color:var(--text-muted);line-height:1.8;margin-bottom:16px">Chronotachygraphe Detroit est un centre spécialisé dans les opérations d'installation, de vérification, d'étalonnage et de contrôle des chronotachygraphes ainsi que des limiteurs de vitesse.</p>
      <p style="color:var(--text-muted);line-height:1.8">Notre mission est d'offrir aux professionnels du transport un service technique de haute qualité répondant aux exigences réglementaires nationales et internationales.</p>
    </div>
    <div style="background:var(--navy);border-radius:var(--radius-lg);padding:40px;color:white">
      <h3 style="font-size:1.3rem;font-weight:800;margin-bottom:24px">Nos valeurs</h3>
      @foreach(['Qualité','Intégrité','Sécurité','Innovation','Satisfaction client','Amélioration continue'] as $v)
        <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid rgba(200,208,220,0.1)">
          <div style="width:8px;height:8px;border-radius:50%;background:var(--blue-bright);flex-shrink:0"></div>
          <span style="color:var(--chrome)">{{ $v }}</span>
        </div>
      @endforeach
    </div>
  </div>
</div></section>
<section class="cta-band"><div class="container"><h2>Contactez-nous pour en savoir plus</h2><p>Notre équipe est à votre disposition pour répondre à toutes vos questions.</p><a href="{{ route('contact') }}" class="btn-white"><i class="fas fa-envelope"></i> Nous contacter</a></div></section>
@endsection
