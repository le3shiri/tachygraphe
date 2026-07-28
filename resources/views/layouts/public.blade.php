<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Chronotachygraphe Detroit – Centre spécialisé dans l\'installation, vérification et contrôle des chronotachygraphes et limiteurs de vitesse au Maroc.')">
    <meta name="keywords" content="chronotachygraphe, tachygraphe, limiteur vitesse, Maroc, Detroit, vérification, étalonnage">
    <meta property="og:title" content="@yield('title', 'Chronotachygraphe Detroit')">
    <meta property="og:description" content="@yield('meta_description', 'Centre spécialisé dans les chronotachygraphes au Maroc')">
    <meta property="og:type" content="website">
    <title>@yield('title', 'Chronotachygraphe Detroit') | Chronotachygraphe Detroit</title>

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
        <a href="{{ route('home') }}" class="nav-logo">
            <div class="logo-icon">
                <i class="fas fa-tachometer-alt"></i>
            </div>
            <div class="logo-text">
                <span class="logo-main">DETROIT</span>
                <span class="logo-sub">Chronotachygraphe</span>
            </div>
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
            <a href="{{ route('appointment') }}" class="btn-rdv">
                <i class="fas fa-calendar-check"></i>
                <span>Prendre RDV</span>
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
                <div class="footer-logo">
                    <i class="fas fa-tachometer-alt"></i>
                    <div>
                        <span>DETROIT</span>
                        <small>Chronotachygraphe</small>
                    </div>
                </div>
                <p>Votre partenaire de confiance pour les chronotachygraphes au Maroc. Centre spécialisé, agréé et certifié.</p>
                <div class="footer-social">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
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
                <div class="footer-contact-item">
                    <i class="fas fa-phone"></i>
                    <span>+212 XXX-XXXXXX</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fab fa-whatsapp"></i>
                    <span>+212 XXX-XXXXXX</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>contact@chronotachygraphe-detroit.ma</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Maroc</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-clock"></i>
                    <span>Lun–Sam : 08h–18h</span>
                </div>
                <a href="{{ route('appointment') }}" class="btn-rdv-footer">
                    <i class="fas fa-calendar-check"></i> Prendre rendez-vous
                </a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Chronotachygraphe Detroit — Tous droits réservés</p>
            <div class="footer-bottom-links">
                <a href="#">Mentions légales</a>
                <a href="#">Politique de confidentialité</a>
                <a href="{{ route('login') }}">Administration</a>
            </div>
        </div>
    </div>
</footer>

<!-- WhatsApp Float Button -->
<a href="https://wa.me/212XXXXXXXXX" class="whatsapp-float" target="_blank" aria-label="WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<script src="{{ asset('js/public.js') }}"></script>
@stack('scripts')
</body>
</html>
