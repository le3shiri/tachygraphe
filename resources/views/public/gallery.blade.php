@extends('layouts.public')
@section('title','Galerie')
@section('content')
<section class="page-hero"><div class="page-hero-grid"></div><div class="container page-hero-content"><h1>Galerie</h1><p>Notre atelier, équipements et interventions</p></div></section>
<section class="section"><div class="container"><div class="section-header"><h2 class="section-title">Photos de notre centre</h2><p class="section-desc">Découvrez notre atelier, nos équipements et nos interventions techniques.</p></div>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px">
@for($i=1;$i<=6;$i++)<div style="background:var(--navy);border-radius:var(--radius);aspect-ratio:4/3;display:flex;align-items:center;justify-content:center;color:var(--chrome)"><i class="fas fa-image" style="font-size:2rem;opacity:0.3"></i></div>@endfor
</div></div></section>
@endsection
