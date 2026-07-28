@extends('layouts.public')
@section('title','Nos services')
@section('content')
<section class="page-hero"><div class="page-hero-grid"></div><div class="container page-hero-content"><span class="section-badge"><i class="fas fa-cogs"></i> Services</span><h1>Nos services</h1><p>Prestations complètes et conformes à la réglementation</p></div></section>
<section class="section"><div class="container">
  <div class="services-grid">
    @foreach($services as $s)
      <div class="service-card" id="{{ Str::slug($s->name_fr) }}">
        <div class="service-icon"><i class="fas {{ $s->icon ?? 'fa-tools' }}"></i></div>
        <h3>{{ $s->name_fr }}</h3>
        <p>{{ $s->description_fr ?? 'Prestation réalisée selon les normes en vigueur.' }}</p>
        @if($s->duration_minutes)<p style="margin-top:12px;font-size:0.8rem;color:var(--text-muted)"><i class="fas fa-clock"></i> Durée estimée : {{ $s->duration_minutes }} min</p>@endif
        <a href="{{ route('appointment') }}" class="service-link" style="margin-top:16px"><i class="fas fa-calendar-check"></i> Prendre rendez-vous</a>
      </div>
    @endforeach
  </div>
</div></section>
<section class="cta-band"><div class="container"><h2>Prêt à planifier votre intervention ?</h2><p>Réservez en ligne, nous vous confirmons rapidement.</p><a href="{{ route('appointment') }}" class="btn-white"><i class="fas fa-calendar-check"></i> Prendre rendez-vous</a></div></section>
@endsection
