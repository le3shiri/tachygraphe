@extends('layouts.public')
@section('title', 'Accueil')
@section('meta_description', 'Chronotachygraphe Detroit – Votre partenaire de confiance pour l\'installation, la vérification et le contrôle des chronotachygraphes au Maroc.')

@section('content')

{{-- ── HERO ─────────────────────────────────────────────── --}}
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="hero-glow"></div>
  <div class="hero-container">
    <div class="hero-content">
      <div class="hero-badge"><i class="fas fa-certificate"></i> Centre Agréé · Maroc</div>
      <h1 class="hero-title">
        Votre partenaire <span>de confiance</span><br>pour les chronotachygraphes
      </h1>
      <p class="hero-desc">
        Installation, vérification périodique, étalonnage et contrôle des chronotachygraphes et limiteurs de vitesse. Des prestations conformes aux exigences réglementaires nationales.
      </p>
      <div class="hero-actions">
        <a href="{{ route('appointment') }}" class="btn-primary">
          <i class="fas fa-calendar-check"></i> Prendre rendez-vous
        </a>
        <a href="{{ route('services') }}" class="btn-secondary">
          <i class="fas fa-arrow-right"></i> Nos services
        </a>
      </div>
      <div class="hero-stats">
        <div class="hero-stat">
          <span class="hero-stat-num" data-counter data-target="500" data-suffix="+">500+</span>
          <span class="hero-stat-label">Véhicules contrôlés</span>
        </div>
        <div class="hero-stat">
          <span class="hero-stat-num" data-counter data-target="10" data-suffix="+">10+</span>
          <span class="hero-stat-label">Années d'expérience</span>
        </div>
        <div class="hero-stat">
          <span class="hero-stat-num" data-counter data-target="100" data-suffix="%">100%</span>
          <span class="hero-stat-label">Conformité garantie</span>
        </div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-card-grid">
        <div class="hero-card">
          <div class="hero-card-icon" style="background:rgba(30,95,168,0.2)"><i class="fas fa-tools" style="color:#3a8cff"></i></div>
          <h3>Installation</h3>
          <p>Chronotachygraphes numériques et intelligents</p>
        </div>
        <div class="hero-card">
          <div class="hero-card-icon" style="background:rgba(16,185,129,0.2)"><i class="fas fa-check-circle" style="color:#10b981"></i></div>
          <h3>Vérification</h3>
          <p>Périodique et après intervention</p>
        </div>
        <div class="hero-card">
          <div class="hero-card-icon" style="background:rgba(245,158,11,0.2)"><i class="fas fa-sliders-h" style="color:#f59e0b"></i></div>
          <h3>Étalonnage</h3>
          <p>Calibration précise et traçable</p>
        </div>
        <div class="hero-card">
          <div class="hero-card-icon" style="background:rgba(239,68,68,0.2)"><i class="fas fa-gauge-high" style="color:#ef4444"></i></div>
          <h3>Limiteurs</h3>
          <p>Contrôle et réglage conformes</p>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ── SERVICES ─────────────────────────────────────────── --}}
<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="section-badge"><i class="fas fa-cogs"></i> Nos prestations</span>
      <h2 class="section-title">Des services complets et certifiés</h2>
      <p class="section-desc">Nous accompagnons les professionnels du transport avec des interventions techniques précises et conformes à la réglementation.</p>
    </div>
    <div class="services-grid">
      @if($services->isNotEmpty())
        @foreach($services as $svc)
          <div class="service-card">
            <div class="service-icon"><i class="fas {{ $svc->icon ?? 'fa-tools' }}"></i></div>
            <h3>{{ $svc->name_fr }}</h3>
            <p>{{ $svc->description_fr ?? 'Prestation réalisée conformément aux exigences réglementaires en vigueur.' }}</p>
            <span class="service-link">En savoir plus <i class="fas fa-arrow-right"></i></span>
          </div>
        @endforeach
      @else
        @foreach([
          ['icon'=>'fa-plug','name'=>'Installation','desc'=>'Installation conforme sur tous types de véhicules concernés.'],
          ['icon'=>'fa-check-circle','name'=>'Vérification périodique','desc'=>'Contrôle complet garantissant le bon fonctionnement et la conformité.'],
          ['icon'=>'fa-wrench','name'=>'Vérification après installation','desc'=>'Ensemble des contrôles techniques avant remise en service du véhicule.'],
          ['icon'=>'fa-sliders-h','name'=>'Étalonnage et calibration','desc'=>'Précision des mesures conformément aux exigences techniques applicables.'],
          ['icon'=>'fa-gauge-high','name'=>'Limiteurs de vitesse','desc'=>'Contrôle, vérification et réglage conformément aux réglementations.'],
          ['icon'=>'fa-headset','name'=>'Assistance technique','desc'=>'Diagnostic, conseils et accompagnement des professionnels du transport.'],
        ] as $s)
          <div class="service-card">
            <div class="service-icon"><i class="fas {{ $s['icon'] }}"></i></div>
            <h3>{{ $s['name'] }}</h3>
            <p>{{ $s['desc'] }}</p>
            <span class="service-link">En savoir plus <i class="fas fa-arrow-right"></i></span>
          </div>
        @endforeach
      @endif
    </div>
  </div>
</section>

{{-- ── WHY US ───────────────────────────────────────────── --}}
<section class="section section-dark">
  <div class="container">
    <div class="why-grid">
      <div>
        <span class="section-badge"><i class="fas fa-star"></i> Pourquoi nous choisir</span>
        <h2 class="section-title" style="color:white">Chronotachygraphe Detroit, la référence au Maroc</h2>
        <p class="section-desc" style="margin-bottom:36px">Notre équipe qualifiée, nos équipements modernes et notre engagement qualité garantissent des interventions fiables.</p>
        <div class="why-list">
          @foreach([
            ['icon'=>'fa-user-graduate','title'=>'Personnel hautement qualifié','desc'=>'Techniciens formés et certifiés sur les dernières technologies.'],
            ['icon'=>'fa-microscope','title'=>'Équipements de contrôle modernes','desc'=>'Matériels de métrologie légale régulièrement étalonnés.'],
            ['icon'=>'fa-file-contract','title'=>'Conformité réglementaire','desc'=>'Respect strict des prescriptions des autorités compétentes.'],
            ['icon'=>'fa-bolt','title'=>'Service rapide et professionnel','desc'=>'Interventions planifiées pour minimiser l\'immobilisation de votre flotte.'],
          ] as $item)
            <div class="why-item">
              <div class="why-item-icon"><i class="fas {{ $item['icon'] }}"></i></div>
              <div>
                <h4>{{ $item['title'] }}</h4>
                <p>{{ $item['desc'] }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
      <div class="why-visual">
        <div class="why-stat-grid">
          @foreach([['500','Véhicules contrôlés'],['10+','Ans d\'expérience'],['100%','Conformité'],['24h','Délai moyen']] as $s)
            <div class="why-stat">
              <span class="why-stat-num">{{ $s[0] }}</span>
              <span class="why-stat-label">{{ $s[1] }}</span>
            </div>
          @endforeach
        </div>
        <div style="margin-top:32px;padding:24px;background:rgba(255,255,255,0.05);border-radius:12px;border:1px solid rgba(200,208,220,0.1)">
          <div style="display:flex;gap:12px;align-items:center;margin-bottom:12px">
            <div style="width:40px;height:40px;background:rgba(201,168,76,0.2);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#C9A84C">
              <i class="fas fa-award"></i>
            </div>
            <div>
              <div style="color:white;font-weight:700;font-size:0.9rem">Démarche ISO 17020</div>
              <div style="color:var(--chrome);font-size:0.8rem">Management qualité</div>
            </div>
          </div>
          <p style="color:var(--chrome);font-size:0.875rem;line-height:1.7">Notre démarche d'amélioration continue s'inspire des exigences de la norme ISO/IEC 17020 applicable aux organismes d'inspection.</p>
          <a href="{{ route('iso17020') }}" style="color:#3a8cff;font-size:0.875rem;font-weight:600;display:inline-flex;align-items:center;gap:6px;margin-top:12px">En savoir plus <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ── FAQ ─────────────────────────────────────────────── --}}
@if($faqs->isNotEmpty())
<section class="section section-gray">
  <div class="container">
    <div class="section-header">
      <span class="section-badge"><i class="fas fa-question-circle"></i> FAQ</span>
      <h2 class="section-title">Questions fréquentes</h2>
    </div>
    <div class="faq-list">
      @foreach($faqs as $faq)
        <div class="faq-item">
          <div class="faq-question">
            <span>{{ $faq->question_fr }}</span>
            <div class="faq-toggle"><i class="fas fa-plus"></i></div>
          </div>
          <div class="faq-answer">{{ $faq->answer_fr }}</div>
        </div>
      @endforeach
    </div>
    <div style="text-align:center;margin-top:32px">
      <a href="{{ route('faq') }}" class="btn-secondary" style="display:inline-flex">Voir toutes les questions <i class="fas fa-arrow-right" style="margin-left:8px"></i></a>
    </div>
  </div>
</section>
@endif

{{-- ── CTA ──────────────────────────────────────────────── --}}
<section class="cta-band">
  <div class="container">
    <h2>Prêt à assurer la conformité de votre flotte ?</h2>
    <p>Réservez votre intervention en quelques clics. Notre équipe vous contactera dans les plus brefs délais.</p>
    <a href="{{ route('appointment') }}" class="btn-white">
      <i class="fas fa-calendar-check"></i> Prendre rendez-vous maintenant
    </a>
  </div>
</section>

@endsection
