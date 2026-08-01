@extends('layouts.public')
@section('title', 'Contact')
@section('meta_description', 'Contactez Chronotachygraphe Detroit pour toute demande d\'information ou rendez-vous.')
@section('content')
<section class="page-hero">
  <div class="page-hero-grid"></div>
  <div class="container page-hero-content">
    <span class="section-badge" style="margin-bottom:16px" data-editable="contact_hero_badge"><i class="fas fa-envelope"></i> {{ setting('contact_hero_badge', 'Contact') }}</span>
    <h1 data-editable="contact_hero_title">{{ setting('contact_hero_title', 'Contactez-nous') }}</h1>
    <p data-editable="contact_hero_desc">{{ setting('contact_hero_desc', 'Notre équipe est à votre disposition pour toute demande d\'information ou devis.') }}</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">
      <div class="contact-info-card">
        <h3 data-editable="contact_card_title">{{ setting('contact_card_title', 'Nos coordonnées') }}</h3>
        <p data-editable="contact_card_subtitle">{{ setting('contact_card_subtitle', 'Disponibles du lundi au samedi, de 08h à 18h.') }}</p>
        <div class="contact-item" data-editable="contact_phone"><div class="contact-item-icon"><i class="fas fa-phone"></i></div><div><h5>Téléphone</h5><p>{{ setting('contact_phone', '+212 539 934 450') }}</p></div></div>
        <div class="contact-item" data-editable="contact_whatsapp"><div class="contact-item-icon"><i class="fab fa-whatsapp"></i></div><div><h5>WhatsApp</h5><p>+{{ setting('contact_whatsapp', '212661148810') }}</p></div></div>
        <div class="contact-item" data-editable="contact_email"><div class="contact-item-icon"><i class="fas fa-envelope"></i></div><div><h5>Email</h5><p>{{ setting('contact_email', 'contact@detroit.ma') }}</p></div></div>
        <div class="contact-item" data-editable="contact_address"><div class="contact-item-icon"><i class="fas fa-map-marker-alt"></i></div><div><h5>Adresse</h5><p>{{ setting('contact_address', 'Zone Industrielle, Tanger, Maroc') }}</p></div></div>
        <div class="contact-item" data-editable="contact_hours"><div class="contact-item-icon"><i class="fas fa-clock"></i></div><div><h5>Horaires</h5><p>{{ setting('contact_hours', 'Lun–Sam : 08h – 18h') }}</p></div></div>
      </div>
      <div class="form-card">
        <h3 style="font-size:1.3rem;font-weight:800;margin-bottom:6px" data-editable="contact_form_title">{{ setting('contact_form_title', 'Envoyer un message') }}</h3>
        <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:24px" data-editable="contact_form_subtitle">{{ setting('contact_form_subtitle', 'Nous vous répondrons dans les plus brefs délais.') }}</p>
        <form method="POST" action="{{ route('contact.store') }}">
          @csrf
          <div class="form-row">
            <div class="form-group"><label>Nom *</label><input type="text" name="name" value="{{ old('name') }}" required placeholder="Votre nom">@error('name')<p style="color:#ef4444;font-size:0.8rem;margin-top:4px">{{ $message }}</p>@enderror</div>
            <div class="form-group"><label>Entreprise</label><input type="text" name="company" value="{{ old('company') }}" placeholder="Nom de votre société"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Téléphone</label><input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+212 ..."></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" placeholder="votre@email.com"></div>
          </div>
          <div class="form-group"><label>Sujet *</label><input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Objet de votre message">@error('subject')<p style="color:#ef4444;font-size:0.8rem;margin-top:4px">{{ $message }}</p>@enderror</div>
          <div class="form-group"><label>Message *</label><textarea name="message" required placeholder="Décrivez votre demande...">{{ old('message') }}</textarea>@error('message')<p style="color:#ef4444;font-size:0.8rem;margin-top:4px">{{ $message }}</p>@enderror</div>
          <button type="submit" class="btn-primary" style="width:100%;justify-content:center"><i class="fas fa-paper-plane"></i> Envoyer le message</button>
        </form>
      </div>
    </div>
    <div style="margin-top:48px;border-radius:var(--radius-lg);overflow:hidden;height:350px;border:1px solid #e4e8f0">
      @if(setting('contact_map_iframe'))
        <iframe src="{{ setting('contact_map_iframe') }}" width="100%" height="350" style="border:0" allowfullscreen loading="lazy"></iframe>
      @else
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3323.9!2d-7.6!3d33.6!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sChronotachygraphe+Detroit!5e0!3m2!1sfr!2sma!4v1" width="100%" height="350" style="border:0" allowfullscreen loading="lazy"></iframe>
      @endif
    </div>
  </div>
</section>
@endsection
