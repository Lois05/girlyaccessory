<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Girly's Accessory - Votre destination shopping préférée">
    <meta name="author" content="Girly's Accessory">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Girly\'s Accessory') - Shopping de qualité</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />


    <link rel="apple-touch-icon" sizes="57x57" href="/apple-icon-57x57.png">
<link rel="apple-touch-icon" sizes="60x60" href="/apple-icon-60x60.png">
<link rel="apple-touch-icon" sizes="72x72" href="/apple-icon-72x72.png">
<link rel="apple-touch-icon" sizes="76x76" href="/apple-icon-76x76.png">
<link rel="apple-touch-icon" sizes="114x114" href="/apple-icon-114x114.png">
<link rel="apple-touch-icon" sizes="120x120" href="/apple-icon-120x120.png">
<link rel="apple-touch-icon" sizes="144x144" href="/apple-icon-144x144.png">
<link rel="apple-touch-icon" sizes="152x152" href="/apple-icon-152x152.png">
<link rel="apple-touch-icon" sizes="180x180" href="/apple-icon-180x180.png">
<link rel="icon" type="image/png" sizes="192x192"  href="/android-icon-192x192.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="96x96" href="/favicon-96x96.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/manifest.json">
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
<meta name="theme-color" content="#ffffff">
    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <!-- Custom CSS -->
    <style>
        :root {
            --rose: #ff6b9d;
            --rose-dark: #e55b8c;
            --mauve: #9b6b9d;
            --mauve-dark: #8a5b8c;
            --gold-rose: #f7cac9;
            --cream: #fff5f5;
            --soft-gray: #faf9f8;
            --dark: #2d2d2d;
            --gray: #666;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--dark);
            background-color: #ffffff;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
        }

        /* Top Bar */
        .top-bar {
            background: linear-gradient(135deg, var(--rose) 0%, var(--mauve) 100%);
            color: white;
            padding: 8px 0;
            font-size: 0.9rem;
        }

        .top-bar a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .top-bar a:hover {
            opacity: 0.8;
        }

        /* Main Header */
        .main-header {
            background: white;
            box-shadow: 0 2px 20px rgba(255,107,157,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s;
        }

        .main-header.scrolled {
            box-shadow: 0 5px 30px rgba(255,107,157,0.2);
        }

       /* Logo personnalisé */
.logo {
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 1.8rem;
    color: var(--rose);
}

.logo img {
    height: 60px;          /* Ajustez selon votre logo */
    width: auto;           /* Maintient les proportions */
    max-height: 70px;
    transition: transform 0.3s;
}

.logo img:hover {
    transform: scale(1.02);
}

/* Ajustement sur mobile */
@media (max-width: 768px) {
    .logo img {
        height: 45px;
    }
}

        /* Navigation */
        .nav-link {
            color: var(--dark);
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s;
            position: relative;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--rose);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, var(--rose) 0%, var(--mauve) 100%);
            transition: width 0.3s;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 70%;
        }

        /* Search Bar */
        .search-form {
            position: relative;
            width: 300px;
        }

        .search-input {
            width: 100%;
            padding: 10px 20px;
            padding-right: 45px;
            border: 2px solid #ffe9e9;
            border-radius: 30px;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--rose);
            box-shadow: 0 0 0 3px rgba(255,107,157,0.1);
        }

        .search-btn {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            transition: color 0.3s;
        }

        .search-btn:hover {
            color: var(--rose);
        }

        /* Header Icons */
        .icon-link {
            position: relative;
            color: var(--dark);
            font-size: 1.3rem;
            margin-left: 20px;
            transition: color 0.3s;
            text-decoration: none;
        }

        .icon-link:hover {
            color: var(--rose);
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: linear-gradient(135deg, var(--rose) 0%, var(--mauve) 100%);
            color: white;
            font-size: 0.7rem;
            font-weight: 600;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Mobile Menu */
        .mobile-menu-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--dark);
            cursor: pointer;
            display: none;
        }

        .mobile-menu {
            position: fixed;
            top: 0;
            left: -300px;
            width: 300px;
            height: 100vh;
            background: white;
            box-shadow: 2px 0 20px rgba(255,107,157,0.2);
            z-index: 2000;
            transition: left 0.3s;
            padding: 30px 20px;
        }

        .mobile-menu.open {
            left: 0;
        }

        .mobile-menu-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: none;
            border: none;
            font-size: 1.3rem;
            color: var(--dark);
            cursor: pointer;
        }

        .mobile-menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: rgba(0,0,0,0.5);
            z-index: 1999;
            display: none;
        }

        .mobile-menu-overlay.open {
            display: block;
        }

        /* Animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        @keyframes slideInLeft {
            from {
                transform: translateX(-100px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .float-animation {
            animation: float 6s ease-in-out infinite;
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        .slide-in-left {
            animation: slideInLeft 1s ease-out;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--mauve) 0%, var(--rose) 100%);
            color: white;
            padding: 60px 0 20px;
            margin-top: 60px;
        }

        .footer h5 {
            color: white;
            font-size: 1.2rem;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer h5::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background: white;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }

        .footer-contact {
            color: rgba(255,255,255,0.8);
            font-size: 0.95rem;
            margin-bottom: 10px;
        }

        .footer-contact i {
            width: 25px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: white;
            color: var(--rose);
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.2);
            margin-top: 40px;
            padding-top: 20px;
            text-align: center;
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
        }

        /* WhatsApp Float */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: #25d366;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            box-shadow: 0 10px 30px rgba(37, 211, 102, 0.3);
            z-index: 999;
            animation: pulse 2s infinite;
            transition: all 0.3s;
        }

        .whatsapp-float:hover {
            transform: scale(1.1);
            color: white;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .nav-menu {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            .search-form {
                width: 200px;
            }

            .logo {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .top-bar {
                display: none;
            }

            .search-form {
                display: none;
            }

            .whatsapp-float {
                bottom: 15px;
                right: 15px;
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <i class="fas fa-phone-alt me-2"></i> +229 01 51 11 06 20
                    <span class="mx-3">|</span>
                    <i class="fas fa-envelope me-2"></i> contact@girlys-accessory.com
                </div>
                <div class="col-md-6 text-end">
                    <a href="#" class="me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="me-3"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="me-3"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
<header class="main-header" id="mainHeader">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between py-3">
         <a href="{{ route('accueil') }}" class="logo">
    @if(file_exists(public_path('storage/images/logo.jpg')))
        <img src="{{ asset('storage/images/logo.jpg') }}" alt="Girly's Accessory" style="height: 50px;">
    @else
        Girly's <span>Accessory</span>
    @endif
</a>

            <!-- Desktop Navigation -->
            <nav class="nav-menu">
                <ul class="nav">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('accueil') ? 'active' : '' }}" href="{{ route('accueil') }}">
                            Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('boutique') ? 'active' : '' }}" href="{{ route('boutique') }}">
                            Boutique
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('blog.index') }}">
                            Blog
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('a-propos') ? 'active' : '' }}" href="{{ route('a-propos') }}">
                            À propos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                            Contact
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Search Form -->
            <form class="search-form" action="{{ route('recherche') }}" method="GET">
                <input type="text" name="q" class="search-input" placeholder="Rechercher un produit..." value="{{ request('q') }}">
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </form>

            <!-- Header Icons -->
            <div class="header-icons d-flex align-items-center">
                @auth
                    {{-- Si l'utilisateur est connecté --}}
                    @if(auth()->user()->est_admin)
                        {{-- ADMIN : lien vers son admin dashboard --}}
                        <a href="{{ route('admin.dashboard') }}" class="icon-link" title="Admin">
                            <i class="fas fa-crown"></i>
                        </a>
                    @else
                        {{-- CLIENT NORMAL : lien vers son compte client --}}
                        <a href="{{ route('client.dashboard') }}" class="icon-link" title="Mon compte">
                            <i class="far fa-user"></i>
                        </a>
                    @endif
                @else
                    {{-- NON CONNECTÉ : lien vers connexion --}}
                    <a href="{{ route('login') }}" class="icon-link" title="Se connecter">
                        <i class="far fa-user"></i>
                    </a>
                @endauth

                {{-- Panier - visible uniquement pour les clients (pas pour admin) --}}
                @auth
                    @if(!auth()->user()->est_admin)
                        <a href="{{ route('panier.index') }}" class="icon-link position-relative" title="Panier">
                            <i class="fas fa-shopping-bag"></i>
                            <span class="cart-badge" id="cartCount">{{ $panierCount ?? 0 }}</span>
                        </a>
                    @endif
                @else
                    {{-- Pour les visiteurs non connectés, on montre le panier --}}
                    <a href="{{ route('panier.index') }}" class="icon-link position-relative" title="Panier">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-badge" id="cartCount">{{ $panierCount ?? 0 }}</span>
                    </a>
                @endauth

                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </div>
</header>

<script>
// Mettre à jour le compteur du panier
function updateCartCount(count) {
    const badge = document.getElementById('cartCount');
    if (badge) {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
    }
}

// Écouter les événements personnalisés
document.addEventListener('cartUpdated', function(e) {
    updateCartCount(e.detail.count);
});
</script>
            </div>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <button class="mobile-menu-close" id="mobileMenuClose">
            <i class="fas fa-times"></i>
        </button>

        <div class="text-center mb-4">
            <a href="{{ route('accueil') }}" class="logo" style="font-size: 1.8rem;">
                Girly's <span>Accessory</span>
            </a>
        </div>

        <form class="mb-4" action="{{ route('recherche') }}" method="GET">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Rechercher...">
                <button class="btn btn-primary" type="submit" style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('accueil') ? 'active' : '' }}" href="{{ route('accueil') }}">
                    <i class="fas fa-home me-2"></i> Accueil
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('boutique') ? 'active' : '' }}" href="{{ route('boutique') }}">
                    <i class="fas fa-store me-2"></i> Boutique
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('blog.index') }}">
                    <i class="fas fa-blog me-2"></i> Blog
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('a-propos') ? 'active' : '' }}" href="{{ route('a-propos') }}">
                    <i class="fas fa-info-circle me-2"></i> À propos
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                    <i class="fas fa-envelope me-2"></i> Contact
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('client.dashboard') }}">
                    <i class="fas fa-user me-2"></i> Mon compte
                </a>
            </li>
        </ul>

        <hr>

        <div class="text-center mt-4">
            <div class="social-links justify-content-center">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
                <a href="#"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- WhatsApp Float -->
    <a href="https://wa.me/2290151110620" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>
 <!-- Popup de bienvenue -->
<div class="modal fade" id="welcomePopup" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 30px;">
            <div class="modal-body text-center p-5">
                <i class="fas fa-gift fa-4x" style="color: var(--rose);"></i>
                <h3 class="mt-3">Bienvenue chez Girly's !</h3>
                <p class="mb-4 text-muted">Recevez -10% sur votre première commande</p>
                <input type="email" class="form-control mb-3" placeholder="Votre email">
                <button class="btn btn-primary w-100 mb-3" style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none;">
                    Je profite de l'offre
                </button>

                <!-- Checkbox "Ne plus afficher" -->
                <div class="form-check text-start">
                    <input type="checkbox" class="form-check-input" id="dontShowAgain">
                    <label class="form-check-label small text-muted" for="dontShowAgain">
                        Ne plus afficher ce message
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Quick View Modal -->
<div class="modal fade quick-view-modal" id="quickViewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Aperçu rapide</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="quickViewContent">
                <!-- Contenu chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <h5>Girly's Accessory</h5>
                    <p class="text-white-50 mb-4">
                        Votre destination shopping préférée pour des accessoires de qualité à prix abordables.
                    </p>
                    <div class="footer-contact">
                        <i class="fas fa-map-marker-alt me-2"></i> Cotonou, Bénin
                    </div>
                    <div class="footer-contact">
                        <i class="fas fa-phone me-2"></i> +229 51 11 06 20
                    </div>
                    <div class="footer-contact">
                        <i class="fas fa-envelope me-2"></i> contact@girlys-accessory.com
                    </div>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5>Liens rapides</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('accueil') }}">Accueil</a></li>
                        <li><a href="{{ route('boutique') }}">Boutique</a></li>
                        <li><a href="{{ route('blog.index') }}">Blog</a></li>
                        <li><a href="{{ route('a-propos') }}">À propos</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5>Informations</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('cgv') }}">CGV</a></li>
                        <li><a href="{{ route('mentions-legales') }}">Mentions légales</a></li>
                        <li><a href="{{ route('faq') }}">FAQ</a></li>
                        <li><a href="#">Livraison</a></li>
                        <li><a href="#">Retours</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h5>Newsletter</h5>
                    <p class="text-white-50">Inscrivez-vous pour recevoir nos offres exclusives</p>
                    <form class="mb-3" onsubmit="event.preventDefault(); alert('Merci de votre inscription !');">
                        <div class="input-group">
                            <input type="email" class="form-control bg-transparent text-white border-white-50" placeholder="Votre email">
                            <button class="btn btn-light" type="submit" style="color: var(--rose);">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                    <p class="text-white-50 small">
                        En vous inscrivant, vous acceptez de recevoir nos newsletters.
                    </p>
                </div>
            </div>

            <div class="footer-bottom">
                <p class="mb-0">&copy; {{ date('Y') }} Girly's Accessory. Tous droits réservés. Créé avec <i class="fas fa-heart" style="color: var(--rose);"></i> en Côte d'Ivoire</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <script>
        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.getElementById('mainHeader');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Mobile menu
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenuClose = document.getElementById('mobileMenuClose');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');

        function openMobileMenu() {
            mobileMenu.classList.add('open');
            mobileMenuOverlay.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            mobileMenu.classList.remove('open');
            mobileMenuOverlay.classList.remove('open');
            document.body.style.overflow = '';
        }

        mobileMenuBtn.addEventListener('click', openMobileMenu);
        mobileMenuClose.addEventListener('click', closeMobileMenu);
        mobileMenuOverlay.addEventListener('click', closeMobileMenu);

        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
        });

        // Welcome Popup
      document.addEventListener('DOMContentLoaded', function() {
    // Vérifier si l'utilisateur a coché "Ne plus afficher"
    const nePlusAfficher = localStorage.getItem('nePlusAfficherPopup');

    if (!nePlusAfficher) {
        setTimeout(function() {
            const welcomeModal = new bootstrap.Modal(document.getElementById('welcomePopup'));
            welcomeModal.show();
        }, 3000);
    }

    // Gérer le checkbox "Ne plus afficher"
    document.getElementById('dontShowAgain').addEventListener('change', function(e) {
        if (e.target.checked) {
            localStorage.setItem('nePlusAfficherPopup', 'true');
        } else {
            localStorage.removeItem('nePlusAfficherPopup');
        }
    });
});
    </script>

    @stack('scripts')

    <!-- Modal Lookbook -->
<div class="modal fade" id="lookbookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Fermer"></button>
                <div class="ratio ratio-16x9">
                    <iframe id="lookbookVideo" src="" title="Lookbook Girly's" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
