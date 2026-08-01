@extends('layouts.admin')

@section('title', 'Paramètres du Site')

@section('content')
<!-- Custom Split Screen Styles -->
<style>
  .settings-editor-container {
    display: flex;
    gap: 20px;
    height: calc(100vh - 170px);
    margin-top: 15px;
  }
  .settings-form-panel {
    flex: 0 0 450px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }
  .settings-form-header {
    padding: 16px 20px;
    border-bottom: 1px solid #e2e8f0;
    background: #f8fafc;
  }
  .settings-form-header h2 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1e293b;
  }
  .settings-tabs {
    display: flex;
    border-bottom: 1px solid #e2e8f0;
    background: #f8fafc;
    overflow-x: auto;
    scrollbar-width: thin;
    scrollbar-color: #e2e8f0 transparent;
    flex-shrink: 0;
  }
  .settings-tab-btn {
    padding: 10px 12px;
    font-size: 0.75rem;
    font-weight: 600;
    color: #64748b;
    border: none;
    background: transparent;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    white-space: nowrap;
    transition: all 0.2s;
    flex-shrink: 0;
  }
  .settings-tab-btn.active {
    color: #fecc00;
    border-bottom-color: #fecc00;
    background: #ffffff;
  }
  .settings-tab-btn:hover:not(.active) {
    color: #1e293b;
    background: rgba(0,0,0,0.03);
  }
  .settings-form-body {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
  }
  .settings-tab-content {
    display: none;
  }
  .settings-tab-content.active {
    display: block;
  }
  .settings-form-footer {
    padding: 16px 20px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
    display: flex;
    justify-content: flex-end;
  }
  .settings-preview-panel {
    flex: 1;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }
  .settings-preview-header {
    padding: 12px 20px;
    border-bottom: 1px solid #e2e8f0;
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .preview-status {
    font-size: 0.8rem;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .preview-status .indicator {
    width: 8px;
    height: 8px;
    background: #10b981;
    border-radius: 50%;
    display: inline-block;
  }
  .preview-frame-wrap {
    flex: 1;
    position: relative;
    background: #f1f5f9;
    overflow: hidden;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
    width: 100%;
  }
  .preview-frame-wrap iframe {
    position: absolute;
    top: 50%;
    left: 50%;
    border: none;
    background: #ffffff;
    transform-origin: center center;
    transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1);
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    border-radius: 8px;
  }
  .form-group {
    margin-bottom: 16px;
  }
  .form-group label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 6px;
  }
  .form-group input[type="text"],
  .form-group input[type="number"],
  .form-group input[type="email"],
  .form-group textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid #cbd5e1;
    border-radius: 8px;
    font-size: 0.9rem;
    color: #334155;
    outline: none;
    transition: border-color 0.2s;
  }
  .form-group input:focus,
  .form-group textarea:focus {
    border-color: #fecc00;
  }
  .field-highlight {
    animation: highlightFlash 1.5s ease;
  }
  @keyframes highlightFlash {
    0% { box-shadow: 0 0 0 3px rgba(254, 204, 0, 0.4); border-color: #fecc00; }
    100% { box-shadow: none; }
  }
  .logo-preview-box {
    margin-top: 10px;
    padding: 10px;
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    border-radius: 8px;
    text-align: center;
  }
</style>

<div class="page-header" style="margin-bottom: 0px;">
  <div>
    <h1 class="page-title">Configuration du Site</h1>
    <p class="page-subtitle">Modifiez le contenu public en temps réel avec l'éditeur visuel</p>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success" style="margin-top: 15px;">
    <i class="fas fa-check-circle"></i>
    <span>{{ session('success') }}</span>
  </div>
@endif

<div class="settings-editor-container">
  <!-- Left Side: Customizer Form -->
  <div class="settings-form-panel">
    <div class="settings-form-header">
      <h2>Éléments modifiables</h2>
    </div>
    
    <div class="settings-tabs">
      <button type="button" class="settings-tab-btn active" onclick="switchTab('branding')">Logo</button>
      <button type="button" class="settings-tab-btn" onclick="switchTab('hero')">Accueil</button>
      <button type="button" class="settings-tab-btn" onclick="switchTab('services')">Prestations</button>
      <button type="button" class="settings-tab-btn" onclick="switchTab('why')">Pourquoi</button>
      <button type="button" class="settings-tab-btn" onclick="switchTab('cta')">CTA</button>
      <button type="button" class="settings-tab-btn" onclick="switchTab('nav')">Navigation</button>
      <button type="button" class="settings-tab-btn" onclick="switchTab('footer_tab')">Footer</button>
      <button type="button" class="settings-tab-btn" onclick="switchTab('page_about')">À propos</button>
      <button type="button" class="settings-tab-btn" onclick="switchTab('page_services')">Pg Services</button>
      <button type="button" class="settings-tab-btn" onclick="switchTab('page_iso')">ISO 17020</button>
      <button type="button" class="settings-tab-btn" onclick="switchTab('page_contact')">Contact</button>
      <button type="button" class="settings-tab-btn" onclick="switchTab('page_appt')">Rendez-vous</button>
      <button type="button" class="settings-tab-btn" onclick="switchTab('contact')">Coordonnées</button>
      <button type="button" class="settings-tab-btn" onclick="switchTab('social')">Réseaux</button>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" style="display: contents;">
      @csrf
      <div class="settings-form-body">
        
        <!-- Tab: Branding -->
        <div class="settings-tab-content active" id="tab-branding">
          <div class="form-group">
            <label for="site_name">Nom du Site</label>
            <input type="text" id="site_name" name="site_name" value="{{ setting('site_name', 'Chronotachygraphe Detroit') }}" data-sync="site_name">
          </div>
          <div class="form-group">
            <label for="site_logo">Logo de l'entreprise</label>
            <input type="file" id="site_logo" name="site_logo" accept="image/*">
            <div class="logo-preview-box">
              <img id="logo-preview" src="{{ asset(setting('site_logo', 'Chronotachygraphe logo.png')) }}" alt="Logo preview" style="max-height: 50px; object-fit: contain;">
            </div>
          </div>
          <div class="form-group">
            <label for="logo_height">Hauteur du logo (px)</label>
            <input type="number" id="logo_height" name="logo_height" value="{{ setting('logo_height', 50) }}" data-sync="logo_height">
          </div>
          <div class="form-group">
            <label for="meta_title">Méta Titre (SEO)</label>
            <input type="text" id="meta_title" name="meta_title" value="{{ setting('meta_title', 'Chronotachygraphe Detroit - Centre Agréé Maroc') }}">
          </div>
          <div class="form-group">
            <label for="meta_description">Méta Description (SEO)</label>
            <textarea id="meta_description" name="meta_description" rows="3">{{ setting('meta_description', 'Votre partenaire de confiance pour les chronotachygraphes au Maroc.') }}</textarea>
          </div>
        </div>

        <!-- Tab: Hero Section -->
        <div class="settings-tab-content" id="tab-hero">
          <div class="form-group">
            <label for="hero_badge">Badge Supérieur</label>
            <input type="text" id="hero_badge" name="hero_badge" value="{{ setting('hero_badge', 'Centre Agréé · Maroc') }}" data-sync="hero_badge">
          </div>
          <div class="form-group">
            <label for="hero_title">Titre Principal</label>
            <textarea id="hero_title" name="hero_title" rows="3" data-sync="hero_title">{{ setting('hero_title', 'Votre partenaire de confiance pour les chronotachygraphes') }}</textarea>
          </div>
          <div class="form-group">
            <label for="hero_title_highlight">Texte surligné en or</label>
            <input type="text" id="hero_title_highlight" name="hero_title_highlight" value="{{ setting('hero_title_highlight', 'de confiance') }}" data-sync="hero_title_highlight">
          </div>
          <div class="form-group">
            <label for="hero_description">Description</label>
            <textarea id="hero_description" name="hero_description" rows="4" data-sync="hero_description">{{ setting('hero_description', 'Installation, vérification périodique, étalonnage et contrôle des chronotachygraphes et limiteurs de vitesse.') }}</textarea>
          </div>
        </div>

        <!-- Tab: Prestations (Services Header) -->
        <div class="settings-tab-content" id="tab-services">
          <div class="form-group">
            <label for="services_badge">Badge Prestations</label>
            <input type="text" id="services_badge" name="services_badge" value="{{ setting('services_badge', 'Nos prestations') }}" data-sync="services_badge">
          </div>
          <div class="form-group">
            <label for="services_title">Titre Prestations</label>
            <input type="text" id="services_title" name="services_title" value="{{ setting('services_title', 'Des services complets et certifiés') }}" data-sync="services_title">
          </div>
          <div class="form-group">
            <label for="services_desc">Description Prestations</label>
            <textarea id="services_desc" name="services_desc" rows="3" data-sync="services_desc">{{ setting('services_desc', 'Nous accompagnons les professionnels du transport avec des interventions techniques précises et conformes à la réglementation.') }}</textarea>
          </div>
        </div>

        <!-- Tab: Pourquoi Choisir (Why Choose Us content) -->
        <div class="settings-tab-content" id="tab-why">
          <div class="form-group">
            <label for="why_badge">Badge Pourquoi</label>
            <input type="text" id="why_badge" name="why_badge" value="{{ setting('why_badge', 'Pourquoi nous choisir') }}" data-sync="why_badge">
          </div>
          <div class="form-group">
            <label for="why_title">Titre Pourquoi</label>
            <input type="text" id="why_title" name="why_title" value="{{ setting('why_title', 'Chronotachygraphe Detroit, la référence au Maroc') }}" data-sync="why_title">
          </div>
          <div class="form-group">
            <label for="why_desc">Description Pourquoi</label>
            <textarea id="why_desc" name="why_desc" rows="3" data-sync="why_desc">{{ setting('why_desc', 'Notre équipe qualifiée, nos équipements modernes et notre engagement qualité garantissent des interventions fiables.') }}</textarea>
          </div>

          <h4 style="font-size:0.75rem; font-weight:700; color:#475569; text-transform:uppercase; margin:16px 0 8px; border-bottom:1px solid #e2e8f0; padding-bottom:4px;">Avantages (Grille)</h4>
          <div class="form-group">
            <label for="why_item1_title">Avantage 1 - Titre & Description</label>
            <input type="text" id="why_item1_title" name="why_item1_title" value="{{ setting('why_item1_title', 'Personnel hautement qualifié') }}" data-sync="why_item1_title">
            <input type="text" id="why_item1_desc" name="why_item1_desc" value="{{ setting('why_item1_desc', 'Techniciens formés et certifiés sur les dernières technologies.') }}" style="margin-top:5px;" data-sync="why_item1_desc">
          </div>
          <div class="form-group">
            <label for="why_item2_title">Avantage 2 - Titre & Description</label>
            <input type="text" id="why_item2_title" name="why_item2_title" value="{{ setting('why_item2_title', 'Équipements de contrôle modernes') }}" data-sync="why_item2_title">
            <input type="text" id="why_item2_desc" name="why_item2_desc" value="{{ setting('why_item2_desc', 'Matériels de métrologie légale régulièrement étalonnés.') }}" style="margin-top:5px;" data-sync="why_item2_desc">
          </div>
          <div class="form-group">
            <label for="why_item3_title">Avantage 3 - Titre & Description</label>
            <input type="text" id="why_item3_title" name="why_item3_title" value="{{ setting('why_item3_title', 'Conformité réglementaire') }}" data-sync="why_item3_title">
            <input type="text" id="why_item3_desc" name="why_item3_desc" value="{{ setting('why_item3_desc', 'Respect strict des prescriptions des autorités compétentes.') }}" style="margin-top:5px;" data-sync="why_item3_desc">
          </div>
          <div class="form-group">
            <label for="why_item4_title">Avantage 4 - Titre & Description</label>
            <input type="text" id="why_item4_title" name="why_item4_title" value="{{ setting('why_item4_title', 'Service rapide et professionnel') }}" data-sync="why_item4_title">
            <input type="text" id="why_item4_desc" name="why_item4_desc" value="{{ setting('why_item4_desc', 'Interventions planifiées pour minimiser l\'immobilisation de votre flotte.') }}" style="margin-top:5px;" data-sync="why_item4_desc">
          </div>

          <h4 style="font-size:0.75rem; font-weight:700; color:#475569; text-transform:uppercase; margin:16px 0 8px; border-bottom:1px solid #e2e8f0; padding-bottom:4px;">Statistiques</h4>
          <div class="form-group" style="display:grid; grid-template-columns:1fr 2fr; gap:6px;">
            <div><label style="font-size:0.7rem;">Stat 1 - Chiffre</label><input type="text" id="why_stat1_num" name="why_stat1_num" value="{{ setting('why_stat1_num', '500') }}" data-sync="why_stat1_num"></div>
            <div><label style="font-size:0.7rem;">Stat 1 - Label</label><input type="text" id="why_stat1_label" name="why_stat1_label" value="{{ setting('why_stat1_label', 'Véhicules contrôlés') }}" data-sync="why_stat1_label"></div>
          </div>
          <div class="form-group" style="display:grid; grid-template-columns:1fr 2fr; gap:6px;">
            <div><label style="font-size:0.7rem;">Stat 2 - Chiffre</label><input type="text" id="why_stat2_num" name="why_stat2_num" value="{{ setting('why_stat2_num', '10+') }}" data-sync="why_stat2_num"></div>
            <div><label style="font-size:0.7rem;">Stat 2 - Label</label><input type="text" id="why_stat2_label" name="why_stat2_label" value="{{ setting('why_stat2_label', 'Ans d\'expérience') }}" data-sync="why_stat2_label"></div>
          </div>
          <div class="form-group" style="display:grid; grid-template-columns:1fr 2fr; gap:6px;">
            <div><label style="font-size:0.7rem;">Stat 3 - Chiffre</label><input type="text" id="why_stat3_num" name="why_stat3_num" value="{{ setting('why_stat3_num', '100%') }}" data-sync="why_stat3_num"></div>
            <div><label style="font-size:0.7rem;">Stat 3 - Label</label><input type="text" id="why_stat3_label" name="why_stat3_label" value="{{ setting('why_stat3_label', 'Conformité') }}" data-sync="why_stat3_label"></div>
          </div>
          <div class="form-group" style="display:grid; grid-template-columns:1fr 2fr; gap:6px;">
            <div><label style="font-size:0.7rem;">Stat 4 - Chiffre</label><input type="text" id="why_stat4_num" name="why_stat4_num" value="{{ setting('why_stat4_num', '24h') }}" data-sync="why_stat4_num"></div>
            <div><label style="font-size:0.7rem;">Stat 4 - Label</label><input type="text" id="why_stat4_label" name="why_stat4_label" value="{{ setting('why_stat4_label', 'Délai moyen') }}" data-sync="why_stat4_label"></div>
          </div>

          <h4 style="font-size:0.75rem; font-weight:700; color:#475569; text-transform:uppercase; margin:16px 0 8px; border-bottom:1px solid #e2e8f0; padding-bottom:4px;">Démarche ISO</h4>
          <div class="form-group">
            <label for="why_iso_title">Titre ISO</label>
            <input type="text" id="why_iso_title" name="why_iso_title" value="{{ setting('why_iso_title', 'Démarche ISO 17020') }}" data-sync="why_iso_title">
          </div>
          <div class="form-group">
            <label for="why_iso_sub">Sous-titre ISO</label>
            <input type="text" id="why_iso_sub" name="why_iso_sub" value="{{ setting('why_iso_sub', 'Management qualité') }}" data-sync="why_iso_sub">
          </div>
          <div class="form-group">
            <label for="why_iso_desc">Description ISO</label>
            <textarea id="why_iso_desc" name="why_iso_desc" rows="3" data-sync="why_iso_desc">{{ setting('why_iso_desc', 'Notre démarche d\'amélioration continue s\'inspire des exigences de la norme ISO/IEC 17020 applicable aux organismes d\'inspection.') }}</textarea>
          </div>
        </div>

        <!-- Tab: Bande CTA (Footer Banner) -->
        <div class="settings-tab-content" id="tab-cta">
          <div class="form-group">
            <label for="cta_title">Titre Bande CTA</label>
            <input type="text" id="cta_title" name="cta_title" value="{{ setting('cta_title', 'Prêt à assurer la conformité de votre flotte ?') }}" data-sync="cta_title">
          </div>
          <div class="form-group">
            <label for="cta_desc">Description Bande CTA</label>
            <textarea id="cta_desc" name="cta_desc" rows="3" data-sync="cta_desc">{{ setting('cta_desc', 'Réservez votre intervention en quelques clics. Notre équipe vous contactera dans les plus brefs délais.') }}</textarea>
          </div>
          <div class="form-group">
            <label for="cta_btn_text">Texte du Bouton CTA</label>
            <input type="text" id="cta_btn_text" name="cta_btn_text" value="{{ setting('cta_btn_text', 'Prendre rendez-vous maintenant') }}" data-sync="cta_btn_text">
          </div>
        </div>

        <!-- Tab: Contact Details -->
        <div class="settings-tab-content" id="tab-contact">
          <div class="form-group">
            <label for="contact_email">E-mail de Contact</label>
            <input type="email" id="contact_email" name="contact_email" value="{{ setting('contact_email', 'contact@detroit.ma') }}" data-sync="contact_email">
          </div>
          <div class="form-group">
            <label for="contact_phone">Téléphone</label>
            <input type="text" id="contact_phone" name="contact_phone" value="{{ setting('contact_phone', '+212 539 934 450') }}" data-sync="contact_phone">
          </div>
          <div class="form-group">
            <label for="contact_whatsapp">Numéro WhatsApp (sans + ni espaces)</label>
            <input type="text" id="contact_whatsapp" name="contact_whatsapp" value="{{ setting('contact_whatsapp', '212661148810') }}" data-sync="contact_whatsapp">
          </div>
          <div class="form-group">
            <label for="contact_address">Adresse Physique</label>
            <input type="text" id="contact_address" name="contact_address" value="{{ setting('contact_address', 'Zone Industrielle, Tanger, Maroc') }}" data-sync="contact_address">
          </div>
          <div class="form-group">
            <label for="contact_hours">Horaires d'ouverture</label>
            <input type="text" id="contact_hours" name="contact_hours" value="{{ setting('contact_hours', 'Lun - Ven: 8:30 - 18:30 | Sam: 8:30 - 13:00') }}" data-sync="contact_hours">
          </div>
          <div class="form-group">
            <label for="contact_map_iframe">Lien Iframe Carte Google Maps (src)</label>
            <textarea id="contact_map_iframe" name="contact_map_iframe" rows="3">{{ setting('contact_map_iframe') }}</textarea>
          </div>
        </div>

        <!-- Tab: Social Networks -->
        <div class="settings-tab-content" id="tab-social">
          <div class="form-group">
            <label for="social_facebook">Lien Facebook</label>
            <input type="text" id="social_facebook" name="social_facebook" value="{{ setting('social_facebook', '#') }}">
          </div>
          <div class="form-group">
            <label for="social_linkedin">Lien LinkedIn</label>
            <input type="text" id="social_linkedin" name="social_linkedin" value="{{ setting('social_linkedin', '#') }}">
          </div>
        </div>

        <!-- Tab: Navigation -->
        <div class="settings-tab-content" id="tab-nav">
          <div class="form-group">
            <label for="nav_rdv_text">Texte bouton "Prendre RDV" (navbar)</label>
            <input type="text" id="nav_rdv_text" name="nav_rdv_text" value="{{ setting('nav_rdv_text', 'Prendre RDV') }}" data-sync="nav_rdv_text">
          </div>
        </div>

        <!-- Tab: Footer -->
        <div class="settings-tab-content" id="tab-footer_tab">
          <div class="form-group">
            <label for="footer_about">Texte "À propos" dans le footer</label>
            <textarea id="footer_about" name="footer_about" rows="3" data-sync="footer_about">{{ setting('footer_about', 'Votre partenaire de confiance pour les chronotachygraphes au Maroc. Centre spécialisé, agréé et certifié.') }}</textarea>
          </div>
          <div class="form-group">
            <label for="footer_copyright">Mention copyright (sans ©)</label>
            <input type="text" id="footer_copyright" name="footer_copyright" value="{{ setting('footer_copyright', 'Chronotachygraphe Detroit — Tous droits réservés') }}" data-sync="footer_copyright">
          </div>
        </div>

        <!-- Tab: Page À propos -->
        <div class="settings-tab-content" id="tab-page_about">
          <p style="font-size:0.7rem;color:#94a3b8;margin-bottom:12px">Page: /a-propos</p>
          <div class="form-group">
            <label>Badge Hero</label>
            <input type="text" name="about_hero_badge" value="{{ setting('about_hero_badge', 'À propos') }}" data-sync="about_hero_badge">
          </div>
          <div class="form-group">
            <label>Titre Hero</label>
            <input type="text" name="about_hero_title" value="{{ setting('about_hero_title', 'Qui sommes-nous ?') }}" data-sync="about_hero_title">
          </div>
          <div class="form-group">
            <label>Description Hero</label>
            <input type="text" name="about_hero_desc" value="{{ setting('about_hero_desc', 'Centre spécialisé dans les chronotachygraphes au Maroc') }}" data-sync="about_hero_desc">
          </div>
          <div class="form-group">
            <label>Badge Mission</label>
            <input type="text" name="about_mission_badge" value="{{ setting('about_mission_badge', 'Notre mission') }}" data-sync="about_mission_badge">
          </div>
          <div class="form-group">
            <label>Titre Mission</label>
            <input type="text" name="about_mission_title" value="{{ setting('about_mission_title', 'Une expertise technique au service du transport') }}" data-sync="about_mission_title">
          </div>
          <div class="form-group">
            <label>Paragraphe mission 1</label>
            <textarea name="about_mission_text1" rows="3" data-sync="about_mission_text1">{{ setting('about_mission_text1', 'Chronotachygraphe Detroit est un centre spécialisé dans les opérations d\'installation, de vérification, d\'étalonnage et de contrôle des chronotachygraphes.') }}</textarea>
          </div>
          <div class="form-group">
            <label>Paragraphe mission 2</label>
            <textarea name="about_mission_text2" rows="3" data-sync="about_mission_text2">{{ setting('about_mission_text2', 'Notre mission est d\'offrir aux professionnels du transport un service technique de haute qualité.') }}</textarea>
          </div>
          <div class="form-group">
            <label>Titre bloc "Nos valeurs"</label>
            <input type="text" name="about_values_title" value="{{ setting('about_values_title', 'Nos valeurs') }}" data-sync="about_values_title">
          </div>
          @foreach(['about_value1'=>'Qualité','about_value2'=>'Intégrité','about_value3'=>'Sécurité','about_value4'=>'Innovation','about_value5'=>'Satisfaction client','about_value6'=>'Amélioration continue'] as $key => $default)
          <div class="form-group">
            <label>{{ ucfirst(str_replace('about_value','',$key)). '. Valeur' }}</label>
            <input type="text" name="{{ $key }}" value="{{ setting($key, $default) }}" data-sync="{{ $key }}">
          </div>
          @endforeach
          <div class="form-group">
            <label>CTA - Titre</label>
            <input type="text" name="about_cta_title" value="{{ setting('about_cta_title', 'Contactez-nous pour en savoir plus') }}" data-sync="about_cta_title">
          </div>
          <div class="form-group">
            <label>CTA - Description</label>
            <input type="text" name="about_cta_desc" value="{{ setting('about_cta_desc', 'Notre équipe est à votre disposition pour répondre à toutes vos questions.') }}" data-sync="about_cta_desc">
          </div>
          <div class="form-group">
            <label>CTA - Texte bouton</label>
            <input type="text" name="about_cta_btn" value="{{ setting('about_cta_btn', 'Nous contacter') }}" data-sync="about_cta_btn">
          </div>
        </div>

        <!-- Tab: Page Services -->
        <div class="settings-tab-content" id="tab-page_services">
          <p style="font-size:0.7rem;color:#94a3b8;margin-bottom:12px">Page: /services</p>
          <div class="form-group">
            <label>Badge Hero</label>
            <input type="text" name="services_hero_badge" value="{{ setting('services_hero_badge', 'Services') }}" data-sync="services_hero_badge">
          </div>
          <div class="form-group">
            <label>Titre Hero</label>
            <input type="text" name="services_hero_title" value="{{ setting('services_hero_title', 'Nos services') }}" data-sync="services_hero_title">
          </div>
          <div class="form-group">
            <label>Description Hero</label>
            <input type="text" name="services_hero_desc" value="{{ setting('services_hero_desc', 'Prestations complètes et conformes à la réglementation') }}" data-sync="services_hero_desc">
          </div>
          <div class="form-group">
            <label>CTA - Titre</label>
            <input type="text" name="services_cta_title" value="{{ setting('services_cta_title', 'Prêt à planifier votre intervention ?') }}" data-sync="services_cta_title">
          </div>
          <div class="form-group">
            <label>CTA - Description</label>
            <input type="text" name="services_cta_desc" value="{{ setting('services_cta_desc', 'Réservez en ligne, nous vous confirmons rapidement.') }}" data-sync="services_cta_desc">
          </div>
          <div class="form-group">
            <label>CTA - Texte bouton</label>
            <input type="text" name="services_cta_btn" value="{{ setting('services_cta_btn', 'Prendre rendez-vous') }}" data-sync="services_cta_btn">
          </div>
        </div>

        <!-- Tab: Page ISO 17020 -->
        <div class="settings-tab-content" id="tab-page_iso">
          <p style="font-size:0.7rem;color:#94a3b8;margin-bottom:12px">Page: /iso-17020</p>
          <div class="form-group">
            <label>Titre Hero</label>
            <input type="text" name="iso_hero_title" value="{{ setting('iso_hero_title', 'ISO / IEC 17020') }}" data-sync="iso_hero_title">
          </div>
          <div class="form-group">
            <label>Sous-titre Hero</label>
            <input type="text" name="iso_hero_desc" value="{{ setting('iso_hero_desc', 'Notre engagement qualité') }}" data-sync="iso_hero_desc">
          </div>
          <div class="form-group">
            <label>Badge section</label>
            <input type="text" name="iso_badge" value="{{ setting('iso_badge', 'Qualité') }}" data-sync="iso_badge">
          </div>
          <div class="form-group">
            <label>Titre section</label>
            <input type="text" name="iso_section_title" value="{{ setting('iso_section_title', 'Démarche d\'amélioration continue') }}" data-sync="iso_section_title">
          </div>
          <div class="form-group">
            <label>Texte corps</label>
            <textarea name="iso_body_text" rows="4" data-sync="iso_body_text">{{ setting('iso_body_text', 'Notre ambition est d\'offrir à nos clients un niveau de confiance conforme aux standards internationaux.') }}</textarea>
          </div>
          @foreach(['Impartialité de nos inspections','Compétence de notre personnel','Maîtrise de nos équipements de mesure','Traçabilité des opérations','Gestion documentaire','Amélioration continue'] as $k => $def)
          <div class="form-group">
            <label>Point ISO {{ $k+1 }}</label>
            <input type="text" name="iso_point{{ $k+1 }}" value="{{ setting('iso_point'.($k+1), $def) }}" data-sync="iso_point{{ $k+1 }}">
          </div>
          @endforeach
        </div>

        <!-- Tab: Page Contact -->
        <div class="settings-tab-content" id="tab-page_contact">
          <p style="font-size:0.7rem;color:#94a3b8;margin-bottom:12px">Page: /contact</p>
          <div class="form-group">
            <label>Badge Hero</label>
            <input type="text" name="contact_hero_badge" value="{{ setting('contact_hero_badge', 'Contact') }}" data-sync="contact_hero_badge">
          </div>
          <div class="form-group">
            <label>Titre Hero</label>
            <input type="text" name="contact_hero_title" value="{{ setting('contact_hero_title', 'Contactez-nous') }}" data-sync="contact_hero_title">
          </div>
          <div class="form-group">
            <label>Description Hero</label>
            <input type="text" name="contact_hero_desc" value="{{ setting('contact_hero_desc', 'Notre équipe est à votre disposition pour toute demande.') }}" data-sync="contact_hero_desc">
          </div>
          <div class="form-group">
            <label>Titre carte coordonnées</label>
            <input type="text" name="contact_card_title" value="{{ setting('contact_card_title', 'Nos coordonnées') }}" data-sync="contact_card_title">
          </div>
          <div class="form-group">
            <label>Sous-titre carte</label>
            <input type="text" name="contact_card_subtitle" value="{{ setting('contact_card_subtitle', 'Disponibles du lundi au samedi, de 08h à 18h.') }}" data-sync="contact_card_subtitle">
          </div>
          <div class="form-group">
            <label>Titre formulaire</label>
            <input type="text" name="contact_form_title" value="{{ setting('contact_form_title', 'Envoyer un message') }}" data-sync="contact_form_title">
          </div>
          <div class="form-group">
            <label>Sous-titre formulaire</label>
            <input type="text" name="contact_form_subtitle" value="{{ setting('contact_form_subtitle', 'Nous vous répondrons dans les plus brefs délais.') }}" data-sync="contact_form_subtitle">
          </div>
        </div>

        <!-- Tab: Page Rendez-vous -->
        <div class="settings-tab-content" id="tab-page_appt">
          <p style="font-size:0.7rem;color:#94a3b8;margin-bottom:12px">Page: /rendez-vous</p>
          <div class="form-group">
            <label>Badge Hero</label>
            <input type="text" name="appt_hero_badge" value="{{ setting('appt_hero_badge', 'Rendez-vous') }}" data-sync="appt_hero_badge">
          </div>
          <div class="form-group">
            <label>Titre Hero</label>
            <input type="text" name="appt_hero_title" value="{{ setting('appt_hero_title', 'Prendre rendez-vous') }}" data-sync="appt_hero_title">
          </div>
          <div class="form-group">
            <label>Description Hero</label>
            <input type="text" name="appt_hero_desc" value="{{ setting('appt_hero_desc', 'Remplissez le formulaire ci-dessous. Nous vous confirmerons votre rendez-vous rapidement.') }}" data-sync="appt_hero_desc">
          </div>
          <div class="form-group">
            <label>Titre formulaire RDV</label>
            <input type="text" name="appt_form_title" value="{{ setting('appt_form_title', 'Demande de rendez-vous') }}" data-sync="appt_form_title">
          </div>
          <div class="form-group">
            <label>Sous-titre formulaire</label>
            <input type="text" name="appt_form_subtitle" value="{{ setting('appt_form_subtitle', 'Tous les champs marqués * sont obligatoires.') }}" data-sync="appt_form_subtitle">
          </div>
        </div>

      </div>
      <div class="settings-form-footer">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer les modifications</button>
      </div>
    </form>
  </div>

  <!-- Right Side: public preview window (Iframe) -->
  <div class="settings-preview-panel">
    <div class="settings-preview-header">
      <div class="preview-status">
        <span class="indicator"></span>
        <span>Aperçu en direct</span>
      </div>

      <!-- Viewport Controls -->
      <div class="viewport-toggles" style="display: flex; gap: 4px; background: #f1f5f9; padding: 4px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <button type="button" class="viewport-btn active" data-viewport="desktop" style="border: none; background: #ffffff; color: #1e293b; padding: 6px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); transition: all 0.2s;">
          <i class="fas fa-desktop"></i> PC
        </button>
        <button type="button" class="viewport-btn" data-viewport="tablet" style="border: none; background: transparent; color: #64748b; padding: 6px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: all 0.2s;">
          <i class="fas fa-tablet-alt"></i> Tablette
        </button>
        <button type="button" class="viewport-btn" data-viewport="mobile" style="border: none; background: transparent; color: #64748b; padding: 6px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: all 0.2s;">
          <i class="fas fa-mobile-alt"></i> Mobile
        </button>
      </div>

      <button type="button" class="btn btn-sm btn-ghost" onclick="reloadPreview()" title="Actualiser l'aperçu"><i class="fas fa-sync-alt"></i></button>
    </div>
    <div class="preview-frame-wrap">
      <iframe id="preview-frame" src="{{ route('home') }}"></iframe>
    </div>
  </div>
</div>

<script>
  // Tab Switching
  function switchTab(tabName) {
    document.querySelectorAll('.settings-tab-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.settings-tab-content').forEach(content => content.classList.remove('active'));
    
    // active state
    const activeBtn = Array.from(document.querySelectorAll('.settings-tab-btn')).find(btn => btn.getAttribute('onclick').includes(tabName));
    if (activeBtn) activeBtn.classList.add('active');
    
    const activeTab = document.getElementById('tab-' + tabName);
    if (activeTab) activeTab.classList.add('active');
  }

  // Reload iframe preview
  function reloadPreview() {
    const iframe = document.getElementById('preview-frame');
    iframe.src = iframe.src;
  }

  // Handle Logo Preview Image
  const logoInput = document.getElementById('site_logo');
  if (logoInput) {
    logoInput.addEventListener('change', function(e) {
      if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        reader.onload = function(evt) {
          document.getElementById('logo-preview').src = evt.target.result;
          
          // Also sync to iframe logo images!
          const iframe = document.getElementById('preview-frame');
          if (iframe && iframe.contentWindow) {
            const logoImgs = iframe.contentDocument.querySelectorAll('.nav-logo img, .footer-logo img');
            logoImgs.forEach(img => img.src = evt.target.result);
          }
        };
        reader.readAsDataURL(e.target.files[0]);
      }
    });
  }

  // Real-Time Preview Sync (Left Form -> Right Iframe)
  document.querySelectorAll('[data-sync]').forEach(input => {
    input.addEventListener('input', function() {
      const fieldName = this.getAttribute('data-sync');
      const value = this.value;
      
      const iframe = document.getElementById('preview-frame');
      if (iframe && iframe.contentWindow && iframe.contentDocument) {
        // Find elements with data-editable matching this field
        const editableElements = iframe.contentDocument.querySelectorAll('[data-editable="' + fieldName + '"]');
        
        editableElements.forEach(el => {
          if (fieldName === 'hero_title') {
            const highlightInput = document.getElementById('hero_title_highlight');
            const highlightText = highlightInput ? highlightInput.value : '';
            
            let updatedText = value;
            if (highlightText && updatedText.includes(highlightText)) {
              updatedText = updatedText.replace(highlightText, '<span>' + highlightText + '</span>');
              el.innerHTML = updatedText;
            } else {
              el.innerText = value;
            }
          } else if (fieldName === 'logo_height') {
            el.style.height = value + 'px';
          } else {
            el.innerText = value;
          }
        });
      }
    });
  });

  // Focus input helper when iframe clicks
  function focusField(fieldName) {
    const input = document.querySelector('[name="' + fieldName + '"]') || document.getElementById(fieldName);
    if (!input) return;
    
    const tabContent = input.closest('.settings-tab-content');
    if (tabContent) {
      const tabId = tabContent.id.replace('tab-', '');
      switchTab(tabId);
    }
    
    setTimeout(() => {
      input.scrollIntoView({ behavior: 'smooth', block: 'center' });
      input.focus();
      
      input.classList.remove('field-highlight');
      void input.offsetWidth; // trigger reflow
      input.classList.add('field-highlight');
    }, 100);
  }

  // Receive click-to-edit actions from iframe preview
  window.addEventListener('message', function(event) {
    if (event.data && event.data.type === 'focus_field') {
      focusField(event.data.field);
    }
  });

  // Viewport Resizing & Scaling Logic
  function applyViewportResize(viewport) {
    const iframe = document.getElementById('preview-frame');
    const wrapper = document.querySelector('.preview-frame-wrap');
    if (!iframe || !wrapper) return;
    
    const containerWidth = wrapper.clientWidth - 40; 
    const containerHeight = wrapper.clientHeight - 40; 
    
    let targetWidth = 1280; 
    
    if (viewport === 'desktop') {
      targetWidth = 1280;
    } else if (viewport === 'tablet') {
      targetWidth = 768;
    } else if (viewport === 'mobile') {
      targetWidth = 375;
    }
    
    // Calculate scale factor to fit container width
    const scale = Math.min(containerWidth / targetWidth, 1); 
    
    // Apply width, height, scale and center translation
    iframe.style.width = targetWidth + 'px';
    iframe.style.height = (containerHeight / scale) + 'px';
    iframe.style.transform = 'translate(-50%, -50%) scale(' + scale + ')';
    
    wrapper.setAttribute('data-active-viewport', viewport);
  }

  document.querySelectorAll('.viewport-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      // 1. Remove active states
      document.querySelectorAll('.viewport-btn').forEach(b => {
        b.classList.remove('active');
        b.style.background = 'transparent';
        b.style.color = '#64748b';
        b.style.boxShadow = 'none';
      });

      // 2. Add active states to current button
      this.classList.add('active');
      this.style.background = '#ffffff';
      this.style.color = '#1e293b';
      this.style.boxShadow = '0 1px 3px rgba(0,0,0,0.08)';

      // 3. Resize & Scale IFrame
      const viewport = this.getAttribute('data-viewport');
      applyViewportResize(viewport);
    });
  });

  // Keep scale factor aligned on window resize
  window.addEventListener('resize', function() {
    const wrapper = document.querySelector('.preview-frame-wrap');
    if (wrapper) {
      const activeViewport = wrapper.getAttribute('data-active-viewport') || 'desktop';
      applyViewportResize(activeViewport);
    }
  });

  // Initial scaling fit
  setTimeout(() => {
    applyViewportResize('desktop');
  }, 400);
</script>
@endsection
