@extends('layouts.public')
@section('title','Prendre rendez-vous')
@section('meta_description','Réservez votre rendez-vous en ligne chez Chronotachygraphe Detroit.')
@section('content')
<section class="page-hero">
  <div class="page-hero-grid"></div>
  <div class="container page-hero-content">
    <span class="section-badge" style="margin-bottom:16px" data-editable="appt_hero_badge"><i class="fas fa-calendar-check"></i> {{ setting('appt_hero_badge', 'Rendez-vous') }}</span>
    <h1 data-editable="appt_hero_title">{{ setting('appt_hero_title', 'Prendre rendez-vous') }}</h1>
    <p data-editable="appt_hero_desc">{{ setting('appt_hero_desc', 'Remplissez le formulaire ci-dessous. Nous vous confirmerons votre rendez-vous rapidement.') }}</p>
  </div>
</section>
<section class="section section-gray">
  <div class="container" style="max-width:760px">
    <div class="form-card">
      <h2 style="font-size:1.4rem;font-weight:800;margin-bottom:6px" data-editable="appt_form_title">{{ setting('appt_form_title', 'Demande de rendez-vous') }}</h2>
      <p style="color:var(--text-muted);margin-bottom:28px" data-editable="appt_form_subtitle">{{ setting('appt_form_subtitle', 'Tous les champs marqués * sont obligatoires.') }}</p>
      <form method="POST" action="{{ route('appointment.store') }}">
        @csrf
        <div class="form-row">
          <div class="form-group"><label>Nom complet *</label><input type="text" name="name" value="{{ old('name') }}" required>@error('name')<p style="color:#ef4444;font-size:0.8rem;margin-top:4px">{{ $message }}</p>@enderror</div>
          <div class="form-group"><label>Entreprise</label><input type="text" name="company" value="{{ old('company') }}"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Téléphone *</label><input type="tel" name="phone" value="{{ old('phone') }}" required>@error('phone')<p style="color:#ef4444;font-size:0.8rem;margin-top:4px">{{ $message }}</p>@enderror</div>
          <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ old('email') }}"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Immatriculation du véhicule</label><input type="text" name="plate" value="{{ old('plate') }}" placeholder="Ex: 12345-A-1"></div>
          <div class="form-group"><label>Service souhaité</label>
            <select name="service_id">
              <option value="">-- Sélectionner --</option>
              @foreach($services as $s)<option value="{{ $s->id }}" {{ old('service_id')==$s->id?'selected':'' }}>{{ $s->name_fr }}</option>@endforeach
            </select>
          </div>
        </div>
        <div class="form-group"><label>Date souhaitée *</label><input type="date" name="date" value="{{ old('date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>@error('date')<p style="color:#ef4444;font-size:0.8rem;margin-top:4px">{{ $message }}</p>@enderror</div>
        <div class="form-group"><label>Informations complémentaires</label><textarea name="notes">{{ old('notes') }}</textarea></div>
        <button type="submit" class="btn-primary" style="width:100%;justify-content:center;padding:16px"><i class="fas fa-calendar-check"></i> Soumettre ma demande</button>
      </form>
    </div>
  </div>
</section>
@endsection
