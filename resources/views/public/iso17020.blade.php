@extends('layouts.public')
@section('title','ISO 17020 — Engagement Qualité')
@section('content')
<section class="page-hero"><div class="page-hero-grid"></div><div class="container page-hero-content"><h1>ISO / IEC 17020</h1><p>Notre engagement qualité</p></div></section>
<section class="section"><div class="container" style="max-width:900px">
<div class="section-header"><span class="section-badge"><i class="fas fa-award"></i> Qualité</span><h2 class="section-title">Démarche d'amélioration continue</h2></div>
<div style="background:var(--navy);border-radius:var(--radius-lg);padding:48px;margin-bottom:40px">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
@foreach(['Impartialité de nos inspections','Compétence de notre personnel','Maîtrise de nos équipements de mesure','Traçabilité des opérations','Gestion documentaire','Amélioration continue'] as $item)
<div style="display:flex;gap:12px;align-items:flex-start;padding:16px;background:rgba(255,255,255,0.05);border-radius:10px">
<i class="fas fa-check-circle" style="color:var(--blue-bright);margin-top:3px;flex-shrink:0"></i>
<span style="color:var(--chrome);font-size:0.9rem">{{ $item }}</span>
</div>
@endforeach
</div></div>
<p style="color:var(--text-muted);line-height:1.8;font-size:1.05rem">Notre ambition est d'offrir à nos clients un niveau de confiance conforme aux standards internationaux, en nous inspirant des exigences de la norme ISO/IEC 17020 applicable aux organismes d'inspection.</p>
</div></section>
@endsection
