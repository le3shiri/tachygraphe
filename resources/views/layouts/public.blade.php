<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - {{ setting('site_name', 'Chronotachygraphe Detroit') }}</title>
    <meta name="description" content="@yield('meta_description', setting('meta_description', 'Votre partenaire de confiance pour les chronotachygraphes au Maroc.'))">
    <meta name="keywords" content="chronotachygraphe, tachygraphe, limiteur vitesse, Maroc, Detroit, vérification, étalonnage">
    <meta property="og:title" content="@yield('title', 'Chronotachygraphe Detroit')">
    <meta property="og:description" content="@yield('meta_description', 'Centre spécialisé dans les chronotachygraphes au Maroc')">
    <meta property="og:type" content="website">

    <!-- Schema.org LocalBusiness -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "LocalBusiness",
        "name": "Chronotachygraphe Detroit",
        "description": "Centre spécialisé dans l'installation, vérification et contrôle des chronotachygraphes au Maroc",
        "url": "{{ config('app.url') }}",
        "telephone": "+212-XXX-XXXXXX",
        "address": {
            "@@type": "PostalAddress",
            "addressCountry": "MA"
        }
    }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/public.css') }}">
    @stack('styles')
</head>
<body>

<!-- ── Navigation ─────────────────────────────────────────────────── -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="{{ route('home') }}" class="nav-logo" data-editable="site_logo">
            <img src="{{ asset(setting('site_logo', 'Chronotachygraphe logo.png')) }}" alt="{{ setting('site_name', 'Chronotachygraphe Detroit') }} Logo" style="height: {{ setting('logo_height', 50) }}px; width: auto; object-fit: contain;">
        </a>

        <ul class="nav-links" id="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">À propos</a></li>
            <li class="nav-dropdown">
                <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Services <i class="fas fa-chevron-down"></i></a>
                <div class="dropdown-menu">
                    <a href="{{ route('services') }}#installation"><i class="fas fa-tools"></i> Installation</a>
                    <a href="{{ route('services') }}#verification"><i class="fas fa-check-circle"></i> Vérification</a>
                    <a href="{{ route('services') }}#etalonnage"><i class="fas fa-sliders-h"></i> Étalonnage</a>
                    <a href="{{ route('services') }}#limiteurs"><i class="fas fa-gauge-high"></i> Limiteurs de vitesse</a>
                </div>
            </li>
            <li><a href="{{ route('equipment') }}" class="{{ request()->routeIs('equipment') ? 'active' : '' }}">Équipements</a></li>
            <li><a href="{{ route('iso17020') }}" class="{{ request()->routeIs('iso17020') ? 'active' : '' }}">ISO 17020</a></li>
            <li><a href="{{ route('blog') }}" class="{{ request()->routeIs('blog*') ? 'active' : '' }}">Actualités</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
        </ul>

        <div class="nav-actions">
            <a href="{{ route('appointment') }}" class="btn-rdv" data-editable="nav_rdv_text">
                <i class="fas fa-calendar-check"></i>
                <span>{{ setting('nav_rdv_text', 'Prendre RDV') }}</span>
            </a>
            <button class="nav-toggle" id="nav-toggle" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</nav>

<!-- ── Main Content ────────────────────────────────────────────────── -->
<main>
    @if(session('success'))
        <div class="alert-success" id="alert-flash">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
            <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
        </div>
    @endif
    @yield('content')
</main>

<!-- ── Footer ─────────────────────────────────────────────────────── -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="footer-logo" data-editable="site_logo">
                    <img src="{{ asset(setting('site_logo', 'Chronotachygraphe logo.png')) }}" alt="{{ setting('site_name', 'Chronotachygraphe Detroit') }} Logo" style="height: 44px; width: auto; object-fit: contain;">
                </div>
                <p data-editable="footer_about">{{ setting('footer_about', 'Votre partenaire de confiance pour les chronotachygraphes au Maroc. Centre spécialisé, agréé et certifié.') }}</p>
                <div class="footer-social">
                    <a href="{{ setting('social_facebook', '#') }}" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="https://wa.me/{{ setting('contact_whatsapp', '212661148810') }}" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    <a href="{{ setting('social_linkedin', '#') }}" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
            <div class="footer-links">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Accueil</a></li>
                    <li><a href="{{ route('about') }}">À propos</a></li>
                    <li><a href="{{ route('services') }}">Nos services</a></li>
                    <li><a href="{{ route('equipment') }}">Nos équipements</a></li>
                    <li><a href="{{ route('accreditations') }}">Nos agréments</a></li>
                    <li><a href="{{ route('iso17020') }}">ISO 17020</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Services</h4>
                <ul>
                    <li><a href="{{ route('services') }}">Installation</a></li>
                    <li><a href="{{ route('services') }}">Vérification périodique</a></li>
                    <li><a href="{{ route('services') }}">Étalonnage</a></li>
                    <li><a href="{{ route('services') }}">Limiteurs de vitesse</a></li>
                    <li><a href="{{ route('faq') }}">FAQ</a></li>
                    <li><a href="{{ route('blog') }}">Actualités</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h4>Contact</h4>
                <div class="footer-contact-item" data-editable="contact_phone">
                    <i class="fas fa-phone"></i>
                    <span>{{ setting('contact_phone', '+212 539 934 450') }}</span>
                </div>
                <div class="footer-contact-item" data-editable="contact_whatsapp">
                    <i class="fab fa-whatsapp"></i>
                    <span>+{{ setting('contact_whatsapp', '212661148810') }}</span>
                </div>
                <div class="footer-contact-item" data-editable="contact_email">
                    <i class="fas fa-envelope"></i>
                    <span>{{ setting('contact_email', 'contact@detroit.ma') }}</span>
                </div>
                <div class="footer-contact-item" data-editable="contact_address">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>{{ setting('contact_address', 'Zone Industrielle, Tanger, Maroc') }}</span>
                </div>
                <div class="footer-contact-item" data-editable="contact_hours">
                    <i class="fas fa-clock"></i>
                    <span>{{ setting('contact_hours', 'Lun–Sam : 08h–18h') }}</span>
                </div>
                <a href="{{ route('appointment') }}" class="btn-rdv-footer">
                    <i class="fas fa-calendar-check"></i> Prendre rendez-vous
                </a>
            </div>
        </div>
        <div class="footer-bottom">
            <p data-editable="footer_copyright">&copy; {{ date('Y') }} {{ setting('footer_copyright', 'Chronotachygraphe Detroit — Tous droits réservés') }}</p>
            <div class="footer-bottom-links">
                <a href="#">Mentions légales</a>
                <a href="#">Politique de confidentialité</a>
                <a href="{{ route('login') }}">Administration</a>
            </div>
        </div>
    </div>
</footer>

<!-- WhatsApp Float Button -->
<a href="https://wa.me/{{ setting('contact_whatsapp', '212661148810') }}" class="whatsapp-float" target="_blank" aria-label="WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<script src="{{ asset('js/public.js') }}"></script>
@stack('scripts')

@if(auth()->check())
<script>
  // Interactive Iframe Live Customizer Script
  if (window.self !== window.top) {
    // Inject visual border markers and hand pointer styles for customizable elements
    const style = document.createElement('style');
    style.innerHTML = `
      [data-editable] {
        cursor: pointer !important;
        position: relative !important;
      }
      [data-editable]:hover {
        outline: 2px dashed #fecc00 !important;
        outline-offset: 4px !important;
        background-color: rgba(254, 204, 0, 0.05) !important;
      }
    `;
    document.head.appendChild(style);

    // Trap clicks on dynamic components and postMessage focus trigger to parent window
    document.addEventListener('click', function(e) {
      const editable = e.target.closest('[data-editable]');
      if (editable) {
        e.preventDefault();
        e.stopPropagation();
        
        const field = editable.getAttribute('data-editable');
        window.parent.postMessage({ type: 'focus_field', field: field }, '*');
      }
    }, true);
  }
</script>
@endif
</body>
</html>
