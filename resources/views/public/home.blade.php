@extends('layouts.public')
@section('title', 'Accueil')
@section('meta_description', 'Chronotachygraphe Detroit – Votre partenaire de confiance pour l\'installation, la vérification et le contrôle des chronotachygraphes au Maroc.')

@section('content')

{{-- ── HERO ─────────────────────────────────────────────── --}}
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="hero-glow"></div>
  <div class="hero-shape hero-shape-1"></div>
  <div class="hero-shape hero-shape-2"></div>
  <div class="hero-gauge-bg"></div>
  <div class="hero-container">
    <div class="hero-content scroll-reveal-left">
      <div class="hero-badge" data-editable="hero_badge"><i class="fas fa-certificate"></i> {{ setting('hero_badge', 'Centre Agréé · Maroc') }}</div>
      <h1 class="hero-title" data-editable="hero_title">
        @php
          $title = setting('hero_title', 'Votre partenaire de confiance pour les chronotachygraphes');
          $highlight = setting('hero_title_highlight', 'de confiance');
          if ($highlight && str_contains($title, $highlight)) {
            $title = str_replace($highlight, '<span>' . $highlight . '</span>', $title);
          }
        @endphp
        {!! $title !!}
      </h1>
      <p class="hero-desc" data-editable="hero_description">
        {{ setting('hero_description', 'Installation, vérification périodique, étalonnage et contrôle des chronotachygraphes et limiteurs de vitesse. Des prestations conformes aux exigences réglementaires nationales.') }}
      </p>
      <div class="hero-actions">
        <a href="{{ route('appointment') }}" class="btn-primary">
          <i class="fas fa-calendar-check"></i> Prendre rendez-vous
        </a>
        <a href="{{ route('services') }}" class="btn-secondary">
          <i class="fas fa-arrow-right"></i> Nos services
        </a>
      </div>

    </div>
    <div class="hero-visual scroll-reveal-right">
      <div class="hero-card-grid">
        <div class="hero-card">
          <div class="hero-card-icon" style="background:rgba(254,204,0,0.2)"><i class="fas fa-tools" style="color:#fecc00"></i></div>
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
    <div class="section-header scroll-reveal">
      <span class="section-badge" data-editable="services_badge"><i class="fas fa-cogs"></i> {{ setting('services_badge', 'Nos prestations') }}</span>
      <h2 class="section-title" data-editable="services_title">{{ setting('services_title', 'Des services complets et certifiés') }}</h2>
      <p class="section-desc" data-editable="services_desc">{{ setting('services_desc', 'Nous accompagnons les professionnels du transport avec des interventions techniques précises et conformes à la réglementation.') }}</p>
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
      <div class="scroll-reveal-left">
        <span class="section-badge" data-editable="why_badge"><i class="fas fa-star"></i> {{ setting('why_badge', 'Pourquoi nous choisir') }}</span>
        <h2 class="section-title" data-editable="why_title">{{ setting('why_title', 'Chronotachygraphe Detroit, la référence au Maroc') }}</h2>
        <p class="section-desc" style="margin-bottom:36px" data-editable="why_desc">{{ setting('why_desc', 'Notre équipe qualifiée, nos équipements modernes et notre engagement qualité garantissent des interventions fiables.') }}</p>
        <div class="why-list">
          @foreach([
            ['icon'=>'fa-user-graduate','title_key'=>'why_item1_title','title_def'=>'Personnel hautement qualifié','desc_key'=>'why_item1_desc','desc_def'=>'Techniciens formés et certifiés sur les dernières technologies.'],
            ['icon'=>'fa-microscope','title_key'=>'why_item2_title','title_def'=>'Équipements de contrôle modernes','desc_key'=>'why_item2_desc','desc_def'=>'Matériels de métrologie légale régulièrement étalonnés.'],
            ['icon'=>'fa-file-contract','title_key'=>'why_item3_title','title_def'=>'Conformité réglementaire','desc_key'=>'why_item3_desc','desc_def'=>'Respect strict des prescriptions des autorités compétentes.'],
            ['icon'=>'fa-bolt','title_key'=>'why_item4_title','title_def'=>'Service rapide et professionnel','desc_key'=>'why_item4_desc','desc_def'=>'Interventions planifiées pour minimiser l\'immobilisation de votre flotte.'],
          ] as $item)
            <div class="why-item">
              <div class="why-item-icon"><i class="fas {{ $item['icon'] }}"></i></div>
              <div>
                <h4 data-editable="{{ $item['title_key'] }}">{{ setting($item['title_key'], $item['title_def']) }}</h4>
                <p data-editable="{{ $item['desc_key'] }}">{{ setting($item['desc_key'], $item['desc_def']) }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
      <div class="why-visual scroll-reveal-right">
        <div class="why-stat-grid">
          @foreach([
            ['why_stat1_num', '500', 'why_stat1_label', 'Véhicules contrôlés'],
            ['why_stat2_num', '10+', 'why_stat2_label', 'Ans d\'expérience'],
            ['why_stat3_num', '100%', 'why_stat3_label', 'Conformité'],
            ['why_stat4_num', '24h', 'why_stat4_label', 'Délai moyen'],
          ] as $s)
            <div class="why-stat">
              <span class="why-stat-num" data-editable="{{ $s[0] }}">{{ setting($s[0], $s[1]) }}</span>
              <span class="why-stat-label" data-editable="{{ $s[2] }}">{{ setting($s[2], $s[3]) }}</span>
            </div>
          @endforeach
        </div>
        <div style="margin-top:32px;padding:24px;background:#ffffff;border-radius:12px;border:1px solid #e2e8f0;box-shadow:var(--shadow)">
          <div style="display:flex;gap:12px;align-items:center;margin-bottom:12px">
            <div style="width:40px;height:40px;background:rgba(201,168,76,0.2);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#C9A84C">
              <i class="fas fa-award"></i>
            </div>
            <div>
              <div style="color:var(--text);font-weight:700;font-size:0.9rem" data-editable="why_iso_title">{{ setting('why_iso_title', 'Démarche ISO 17020') }}</div>
              <div style="color:var(--text-muted);font-size:0.8rem" data-editable="why_iso_sub">{{ setting('why_iso_sub', 'Management qualité') }}</div>
            </div>
          </div>
          <p style="color:var(--text-muted);font-size:0.875rem;line-height:1.7" data-editable="why_iso_desc">{{ setting('why_iso_desc', 'Notre démarche d\'amélioration continue s\'inspire des exigences de la norme ISO/IEC 17020 applicable aux organismes d\'inspection.') }}</p>
          <a href="{{ route('iso17020') }}" style="color:#cca300;font-size:0.875rem;font-weight:600;display:inline-flex;align-items:center;gap:6px;margin-top:12px">En savoir plus <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ── FAQ ─────────────────────────────────────────────── --}}
@if($faqs->isNotEmpty())
<section class="section section-gray">
  <div class="container">
    <div class="section-header scroll-reveal">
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
<section class="cta-band scroll-reveal">
  <div class="container">
    <h2 data-editable="cta_title">{{ setting('cta_title', 'Prêt à assurer la conformité de votre flotte ?') }}</h2>
    <p data-editable="cta_desc">{{ setting('cta_desc', 'Réservez votre intervention en quelques clics. Notre équipe vous contactera dans les plus brefs délais.') }}</p>
    <a href="{{ route('appointment') }}" class="btn-white" data-editable="cta_btn_text">
      <i class="fas fa-calendar-check"></i> {{ setting('cta_btn_text', 'Prendre rendez-vous maintenant') }}
    </a>
  </div>
</section>

@endsection
