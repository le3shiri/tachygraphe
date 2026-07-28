@extends('layouts.public')
@section('title','Nos équipements')
@section('content')
<section class="page-hero"><div class="page-hero-grid"></div><div class="container page-hero-content"><h1>Nos équipements</h1><p>Des équipements de contrôle modernes et certifiés</p></div></section>
<section class="section"><div class="container"><div class="section-header"><span class="section-badge"><i class="fas fa-microscope"></i> Équipements</span><h2 class="section-title">Technologie de pointe</h2><p class="section-desc">Nos équipements font l'objet d'un suivi rigoureux, d'étalonnages réguliers et d'une maintenance préventive.</p></div>
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px">
@foreach(['Station de téléchargement','Outil de calibration DTCO','Testeur de vitesse','Simulateur de roue','Interface de diagnostic','Logiciel d\'analyse'] as $eq)
<div class="service-card"><div class="service-icon"><i class="fas fa-microscope"></i></div><h3>{{ $eq }}</h3><p>Équipement de métrologie légale régulièrement étalonné et certifié.</p></div>
@endforeach
</div></div></section>
@endsection
