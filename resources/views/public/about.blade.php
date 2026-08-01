@extends('layouts.public')
@section('title','À propos')
@section('content')
<section class="page-hero"><div class="page-hero-grid"></div><div class="container page-hero-content">
  <span class="section-badge" style="margin-bottom:16px" data-editable="about_hero_badge"><i class="fas fa-info-circle"></i> {{ setting('about_hero_badge', 'À propos') }}</span>
  <h1 data-editable="about_hero_title">{{ setting('about_hero_title', 'Qui sommes-nous ?') }}</h1>
  <p data-editable="about_hero_desc">{{ setting('about_hero_desc', 'Centre spécialisé dans les chronotachygraphes au Maroc') }}</p>
</div></section>
<section class="section"><div class="container">
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center;margin-bottom:72px">
    <div>
      <span class="section-badge" data-editable="about_mission_badge"><i class="fas fa-bullseye"></i> {{ setting('about_mission_badge', 'Notre mission') }}</span>
      <h2 class="section-title" style="margin-top:12px" data-editable="about_mission_title">{{ setting('about_mission_title', 'Une expertise technique au service du transport') }}</h2>
      <p style="color:var(--text-muted);line-height:1.8;margin-bottom:16px" data-editable="about_mission_text1">{{ setting('about_mission_text1', 'Chronotachygraphe Detroit est un centre spécialisé dans les opérations d\'installation, de vérification, d\'étalonnage et de contrôle des chronotachygraphes ainsi que des limiteurs de vitesse.') }}</p>
      <p style="color:var(--text-muted);line-height:1.8" data-editable="about_mission_text2">{{ setting('about_mission_text2', 'Notre mission est d\'offrir aux professionnels du transport un service technique de haute qualité répondant aux exigences réglementaires nationales et internationales.') }}</p>
    </div>
    <div style="background:var(--navy);border-radius:var(--radius-lg);padding:40px;color:white">
      <h3 style="font-size:1.3rem;font-weight:800;margin-bottom:24px" data-editable="about_values_title">{{ setting('about_values_title', 'Nos valeurs') }}</h3>
      @foreach([
        setting('about_value1', 'Qualité'),
        setting('about_value2', 'Intégrité'),
        setting('about_value3', 'Sécurité'),
        setting('about_value4', 'Innovation'),
        setting('about_value5', 'Satisfaction client'),
        setting('about_value6', 'Amélioration continue'),
      ] as $v)
        <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid rgba(200,208,220,0.1)">
          <div style="width:8px;height:8px;border-radius:50%;background:var(--blue-bright);flex-shrink:0"></div>
          <span style="color:var(--chrome)">{{ $v }}</span>
        </div>
      @endforeach
    </div>
  </div>
</div></section>
<section class="cta-band"><div class="container">
  <h2 data-editable="about_cta_title">{{ setting('about_cta_title', 'Contactez-nous pour en savoir plus') }}</h2>
  <p data-editable="about_cta_desc">{{ setting('about_cta_desc', 'Notre équipe est à votre disposition pour répondre à toutes vos questions.') }}</p>
  <a href="{{ route('contact') }}" class="btn-white" data-editable="about_cta_btn"><i class="fas fa-envelope"></i> {{ setting('about_cta_btn', 'Nous contacter') }}</a>
</div></section>
@endsection
