@extends('layouts.public')
@section('title','ISO 17020 — Engagement Qualité')
@section('content')
<section class="page-hero"><div class="page-hero-grid"></div><div class="container page-hero-content">
  <h1 data-editable="iso_hero_title">{{ setting('iso_hero_title', 'ISO / IEC 17020') }}</h1>
  <p data-editable="iso_hero_desc">{{ setting('iso_hero_desc', 'Notre engagement qualité') }}</p>
</div></section>
<section class="section"><div class="container" style="max-width:900px">
<div class="section-header">
  <span class="section-badge" data-editable="iso_badge"><i class="fas fa-award"></i> {{ setting('iso_badge', 'Qualité') }}</span>
  <h2 class="section-title" data-editable="iso_section_title">{{ setting('iso_section_title', 'Démarche d\'amélioration continue') }}</h2>
</div>
<div style="background:var(--navy);border-radius:var(--radius-lg);padding:48px;margin-bottom:40px">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
@foreach([
  setting('iso_point1', 'Impartialité de nos inspections'),
  setting('iso_point2', 'Compétence de notre personnel'),
  setting('iso_point3', 'Maîtrise de nos équipements de mesure'),
  setting('iso_point4', 'Traçabilité des opérations'),
  setting('iso_point5', 'Gestion documentaire'),
  setting('iso_point6', 'Amélioration continue'),
] as $item)
<div style="display:flex;gap:12px;align-items:flex-start;padding:16px;background:rgba(255,255,255,0.05);border-radius:10px">
<i class="fas fa-check-circle" style="color:var(--blue-bright);margin-top:3px;flex-shrink:0"></i>
<span style="color:var(--chrome);font-size:0.9rem">{{ $item }}</span>
</div>
@endforeach
</div></div>
<p style="color:var(--text-muted);line-height:1.8;font-size:1.05rem" data-editable="iso_body_text">{{ setting('iso_body_text', 'Notre ambition est d\'offrir à nos clients un niveau de confiance conforme aux standards internationaux, en nous inspirant des exigences de la norme ISO/IEC 17020 applicable aux organismes d\'inspection.') }}</p>
</div></section>
@endsection
