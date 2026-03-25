@extends('front.layouts.front')

@section('title', 'Accueil - Girly\'s Accessory')

@push('styles')
    <style>
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);
            position: relative;
            overflow: hidden;
            min-height: 600px;
            display: flex;
            align-items: center;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 107, 157, 0.1) 0%, rgba(155, 107, 157, 0.05) 70%);
            border-radius: 50%;
            animation: float 20s infinite;
        }

        @keyframes float {
            0% {
                transform: translate(0, 0) rotate(0deg);
            }

            33% {
                transform: translate(-5%, -5%) rotate(120deg);
            }

            66% {
                transform: translate(5%, 5%) rotate(240deg);
            }

            100% {
                transform: translate(0, 0) rotate(360deg);
            }
        }

        .hero-badge {
            background: var(--rose);
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            display: inline-block;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
            color: #2d2d2d;
        }

        .hero-title span {
            background: linear-gradient(135deg, var(--rose), var(--mauve));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-image-wrapper {
            position: relative;
            z-index: 2;
        }

        .hero-image {
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            overflow: hidden;
            box-shadow: 0 40px 60px rgba(255, 107, 157, 0.3);
            animation: morphing 10s infinite;
        }

        @keyframes morphing {
            0% {
                border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            }

            25% {
                border-radius: 58% 42% 75% 25% / 76% 46% 54% 24%;
            }

            50% {
                border-radius: 50% 50% 33% 67% / 55% 27% 73% 45%;
            }

            75% {
                border-radius: 33% 67% 58% 42% / 63% 68% 32% 37%;
            }

            100% {
                border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            }
        }

        .floating-badge {
            position: absolute;
            background: white;
            padding: 15px 25px;
            border-radius: 50px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 10px;
            animation: floatBadge 5s infinite;
        }

        .floating-badge-1 {
            top: 10%;
            left: -20px;
            animation-delay: 0s;
        }

        .floating-badge-2 {
            bottom: 10%;
            right: -20px;
            animation-delay: 2s;
        }

        @keyframes floatBadge {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-15px);
            }

            100% {
                transform: translateY(0);
            }
        }

        /* Catégories */
        .category-card {
            background: white;
            border-radius: 20px;
            padding: 0;
            text-align: center;
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(255, 107, 157, 0.1);
            border: 1px solid rgba(255, 107, 157, 0.2);
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(255, 107, 157, 0.2);
        }

        .category-card:hover img {
            transform: scale(1.1);
        }

        .category-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 107, 157, 0.9), rgba(155, 107, 157, 0.9));
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
            color: white;
            flex-direction: column;
        }

        .category-card:hover .category-overlay {
            opacity: 1;
        }

        /* Produits */
        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s;
            position: relative;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid #ffe9e9;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(255, 107, 157, 0.2);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--rose);
            color: white;
            padding: 5px 15px;
            border-radius: 25px;
            font-size: 0.8rem;
            font-weight: 500;
            z-index: 2;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
        }

        .product-badge.soldes {
            background: var(--mauve);
        }

        .product-image-wrapper {
            position: relative;
            overflow: hidden;
            height: 300px;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s;
        }

        .product-card:hover .product-image {
            transform: scale(1.1);
        }

        .product-overlay {
            position: absolute;
            bottom: -50px;
            left: 0;
            right: 0;
            background: white;
            padding: 15px;
            display: flex;
            justify-content: center;
            gap: 10px;
            transition: bottom 0.3s;
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.1);
        }

        .product-card:hover .product-overlay {
            bottom: 0;
        }

        .product-action {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--rose), var(--mauve));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
        }

        .product-action:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.4);
        }

        .product-info {
            padding: 20px;
        }

        .product-category {
            color: var(--rose);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .product-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #2d2d2d;
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .current-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--rose);
        }

        .old-price {
            font-size: 1rem;
            color: #999;
            text-decoration: line-through;
        }

        /* Bannières */
        .banner-card {
            background: white;
            border-radius: 30px;
            padding: 40px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s;
            border: 1px solid rgba(255, 107, 157, 0.2);
        }

        .banner-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(255, 107, 157, 0.2);
        }

        .banner-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 107, 157, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .banner-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: #2d2d2d;
        }

        .banner-title span {
            color: var(--rose);
        }

        .banner-btn {
            background: linear-gradient(135deg, var(--rose), var(--mauve));
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            transition: all 0.3s;
            cursor: pointer;
        }

        .banner-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 40px rgba(255, 107, 157, 0.3);
        }

        /* Instagram Feed */
        .instagram-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 40px;
        }

        .instagram-item {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            aspect-ratio: 1;
            cursor: pointer;
        }

        .instagram-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s;
        }

        .instagram-item:hover img {
            transform: scale(1.1);
        }

        .instagram-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 107, 157, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
            color: white;
            font-size: 2rem;
        }

        .instagram-item:hover .instagram-overlay {
            opacity: 1;
        }

        /* Newsletter */
        .newsletter-section {
            background: linear-gradient(135deg, var(--rose), var(--mauve));
            border-radius: 50px;
            padding: 60px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .newsletter-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, transparent 70%);
            border-radius: 50%;
            animation: rotate 30s infinite;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .newsletter-input {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            border-radius: 50px;
            padding: 15px 25px;
            color: white;
            font-size: 1rem;
            width: 100%;
        }

        .newsletter-input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .newsletter-btn {
            background: white;
            color: var(--rose);
            border: none;
            border-radius: 50px;
            padding: 15px 40px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .newsletter-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        /* Avantages */
        .feature-card {
            text-align: center;
            padding: 30px;
            transition: all 0.3s;
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: var(--cream);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: var(--rose);
            font-size: 2rem;
            transition: all 0.3s;
        }

        .feature-card:hover .feature-icon {
            background: var(--rose);
            color: white;
            transform: scale(1.1) rotate(360deg);
        }

        /* Avis */
        .avis-card {
            background: white;
            border-radius: 30px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(255, 107, 157, 0.1);
            transition: all 0.3s;
        }

        .avis-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(255, 107, 157, 0.2);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .instagram-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .newsletter-section {
                padding: 40px 20px;
            }

            .banner-title {
                font-size: 2rem;
            }

            .brand-card {
                background: white;
                border-radius: 30px;
                padding: 25px 15px;
                text-align: center;
                transition: all 0.3s;
                cursor: pointer;
                border: 1px solid #ffe9e9;
                box-shadow: 0 10px 30px rgba(255, 107, 157, 0.05);
                height: 100%;
            }

            .brand-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 20px 40px rgba(255, 107, 157, 0.15);
                border-color: transparent;
            }

            .brand-icon {
                width: 80px;
                height: 80px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 15px;
                transition: all 0.3s;
            }

            .brand-card:hover .brand-icon {
                transform: scale(1.1) rotate(360deg);
            }

            .brand-name {
                font-size: 1rem;
                font-weight: 600;
                margin-bottom: 5px;
                color: var(--dark);
            }

            .brand-followers {
                font-size: 0.8rem;
                color: #999;
                margin: 0;
            }
        }
    </style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="hero-badge">✨ Nouvelle collection 2024</span>
                    <h1 class="hero-title">
                        Soyez <span>unique</span>,<br>
                        soyez <span>vous-même</span>
                    </h1>
                    <p class="lead mb-4" style="color: #666; font-size: 1.2rem;">
                        Découvrez notre sélection d'accessoires tendance qui révéleront votre style.
                        Des pièces uniques pour des femmes uniques.
                    </p>
                    <div class="d-flex gap-3 mb-5">
                        <a href="{{ route('boutique') }}" class="btn btn-primary btn-lg px-5 py-3"
                            style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 50px;">
                            Découvrir <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                        <a href="#" class="btn btn-outline-secondary btn-lg px-5 py-3"
                            style="border-color: var(--rose); color: var(--rose); border-radius: 50px;">
                            <i class="fas fa-play me-2"></i>Lookbook
                        </a>
                    </div>

                    <!-- Statistiques -->
                    <div class="row g-4">
                        <div class="col-4">
                            <h3 class="fw-bold" style="color: var(--rose);">5000+</h3>
                            <p class="text-muted mb-0">Clientes satisfaites</p>
                        </div>
                        <div class="col-4">
                            <h3 class="fw-bold" style="color: var(--rose);">1000+</h3>
                            <p class="text-muted mb-0">Produits</p>
                        </div>
                        <div class="col-4">
                            <h3 class="fw-bold" style="color: var(--rose);">4.9</h3>
                            <p class="text-muted mb-0">Notes moyennes</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left">
                    <div class="hero-image-wrapper">
                        <div class="hero-image">
                            @php
                                $heroImage = \App\Models\Produit::where('est_active', true)
                                    ->whereNotNull('image')
                                    ->inRandomOrder()
                                    ->first();
                            @endphp
                            @if ($heroImage && $heroImage->image)
                                <img src="{{ asset('storage/' . $heroImage->image) }}" alt="Hero"
                                    style="width: 100%; height: 500px; object-fit: cover;">
                            @else
                                <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=600" alt="Hero"
                                    style="width: 100%; height: 500px; object-fit: cover;">
                            @endif
                        </div>

                        <!-- Badges flottants -->
                        <div class="floating-badge floating-badge-1">
                            <i class="fas fa-gem" style="color: var(--rose);"></i>
                            <span>Collection Luxe</span>
                        </div>
                        <div class="floating-badge floating-badge-2">
                            <i class="fas fa-tag" style="color: var(--mauve);"></i>
                            <span>-30% sur les sacs</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Catégories principales -->
@if ($categories->count() > 0)
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="hero-badge" style="background: var(--mauve);">Nos collections</span>
                <h2 style="font-size: 2.5rem; font-weight: 700; color: #2d2d2d;">
                    Explorez par <span style="color: var(--rose);">catégorie</span>
                </h2>
                <p class="text-muted">Des pièces soigneusement sélectionnées pour vous</p>
            </div>

            <div class="row g-4 justify-content-center">
                @foreach ($categories as $index => $categorie)
                    <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="{{ $index * 50 }}">
                        <a href="{{ route('categorie.show', $categorie->slug) }}" class="text-decoration-none">
                            <div class="category-card">
                                <div style="height: 200px; overflow: hidden;">
                                    @php
                                        // ✅ IMAGES QUI MARCHENT À 100%
                                        $images = [
                                            'Vêtements' => '1539008835657-9e8e9680c956',  // Robe élégante
                                            'Chaussures' => '1543163521-1bf539c55dd2',   // Chaussures à talons
                                            'Sacs & Accessoires' => '1483985988355-763728e1935b', // Sac à main
                                            'Beauté & Soins' => '1512496015851-a90fb38ba796', // Maquillage
                                            'default' => '1490481651871-ab68de25d43d'     // Image par défaut (vêtements)
                                        ];

                                        $imageId = $images[$categorie->nom] ?? $images['default'];
                                    @endphp
                                    <img src="https://images.unsplash.com/photo-{{ $imageId }}?w=400&h=400&fit=crop&auto=format"
                                         alt="{{ $categorie->nom }}"
                                         style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s;"
                                         loading="lazy">
                                </div>
                                <div style="padding: 20px;">
                                    <h3 class="category-title">{{ $categorie->nom }}</h3>
                                    <span class="category-count">
                                        @if ($categorie->total_produits > 0)
                                            {{ $categorie->total_produits }} articles
                                        @else
                                            <span class="text-muted">Bientôt disponible</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="category-overlay">
                                    <i class="fas fa-search fa-2x mb-2"></i>
                                    <span>Voir la collection</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

    <!-- Nouveautés -->
    @if ($nouveautes->count() > 0)
        <section class="py-5" style="background: var(--cream);">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <span class="hero-badge" style="background: var(--rose);">✨ Nouveautés</span>
                    <h2 style="font-size: 2.5rem; font-weight: 700; color: #2d2d2d;">
                        Les dernières <span style="color: var(--rose);">arrivages</span>
                    </h2>
                    <p class="text-muted">Des pièces exclusives qui viennent tout juste d'arriver</p>
                </div>

                <div class="row g-4">
                    @foreach ($nouveautes as $produit)
                        <div class="col-lg-3 col-md-4 col-6" data-aos="flip-up" data-aos-delay="{{ $loop->index * 50 }}">
                            <div class="product-card">
                                @if ($produit->prix_comparaison && $produit->prix_comparaison > $produit->prix)
                                    <div class="product-badge soldes">
                                        -{{ round((1 - $produit->prix / $produit->prix_comparaison) * 100) }}%</div>
                                @endif
                                <div class="product-image-wrapper">
                                    @if ($produit->image)
                                        <img src="{{ asset('storage/' . $produit->image) }}" alt="{{ $produit->nom }}"
                                            class="product-image">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=300"
                                            alt="Produit" class="product-image">
                                    @endif

                                    <div class="product-overlay">
                                        <button class="product-action" onclick="addToCart({{ $produit->id }})"
                                            title="Ajouter au panier">
                                            <i class="fas fa-shopping-bag"></i>
                                        </button>
                                        <button class="product-action" onclick="toggleWishlist({{ $produit->id }})"
                                            title="Ajouter aux favoris">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                        <a href="{{ route('produit.show', $produit->slug) }}" class="product-action"
                                            title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="product-info">
                                    <div class="product-category">{{ $produit->categorie->nom ?? 'Accessoire' }}</div>
                                    <h3 class="product-name">{{ Str::limit($produit->nom, 30) }}</h3>
                                    <div class="product-price">
                                        <span class="current-price">{{ number_format($produit->prix, 0, ',', ' ') }}
                                            FCFA</span>
                                        @if ($produit->prix_comparaison && $produit->prix_comparaison > $produit->prix)
                                            <span
                                                class="old-price">{{ number_format($produit->prix_comparaison, 0, ',', ' ') }}
                                                FCFA</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-5">
                    <a href="{{ route('boutique') }}" class="btn btn-primary btn-lg px-5 py-3"
                        style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 50px;">
                        Voir toute la collection <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif

    <!-- Bannières promotionnelles -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6" data-aos="fade-right">
                    <div class="banner-card">
                        <div class="row align-items-center">
                            <div class="col-7">
                                <span class="hero-badge" style="background: var(--mauve);">Collection Été</span>
                                <h3 class="banner-title mt-3">Jusqu'à <span>-40%</span></h3>
                                <p class="mb-4">Sur une sélection de robes et accessoires</p>
                                <button class="banner-btn">Je profite</button>
                            </div>
                            <div class="col-5">
                                <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=200"
                                    alt="Promo" class="img-fluid float-animation">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6" data-aos="fade-left">
                    <div class="banner-card" style="background: linear-gradient(135deg, var(--rose), var(--mauve));">
                        <div class="row align-items-center">
                            <div class="col-7">
                                <span class="hero-badge" style="background: white; color: var(--rose);">Nouveau</span>
                                <h3 class="banner-title mt-3" style="color: white;">Livraison <span
                                        style="color: white;">offerte</span></h3>
                                <p class="mb-4" style="color: rgba(255,255,255,0.9);">Dès 50 000 FCFA d'achat</p>
                                <button class="banner-btn" style="background: white; color: var(--rose);">En savoir
                                    plus</button>
                            </div>
                            <div class="col-5">
                                <i class="fas fa-truck fa-5x" style="color: white; animation: float 6s infinite;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Meilleures ventes -->
    @if ($meilleuresVentes->count() > 0)
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <span class="hero-badge" style="background: var(--gold-rose); color: var(--rose);">⭐ Coups de
                        cœur</span>
                    <h2 style="font-size: 2.5rem; font-weight: 700; color: #2d2d2d;">
                        Nos <span style="color: var(--rose);">meilleures ventes</span>
                    </h2>
                    <p class="text-muted">Les articles préférés de nos clientes</p>
                </div>

                <div class="row g-4">
                    @foreach ($meilleuresVentes as $produit)
                        <div class="col-lg-3 col-md-4 col-6" data-aos="flip-up"
                            data-aos-delay="{{ $loop->index * 50 }}">
                            <div class="product-card">
                                <div class="product-image-wrapper">
                                    @if ($produit->image)
                                        <img src="{{ asset('storage/' . $produit->image) }}" alt="{{ $produit->nom }}"
                                            class="product-image">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=300"
                                            alt="Produit" class="product-image">
                                    @endif

                                    <div class="product-overlay">
                                        <button class="product-action" title="Ajouter au panier">
                                            <i class="fas fa-shopping-bag"></i>
                                        </button>
                                        <button class="product-action" title="Ajouter aux favoris">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                        <a href="{{ route('produit.show', $produit->slug) }}" class="product-action"
                                            title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="product-info">
                                    <div class="product-category">{{ $produit->categorie->nom ?? 'Accessoire' }}</div>
                                    <h3 class="product-name">{{ Str::limit($produit->nom, 30) }}</h3>
                                    <div class="product-price">
                                        <span class="current-price">{{ number_format($produit->prix, 0, ',', ' ') }}
                                            FCFA</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Tendances du moment -->
    <section class="py-5" style="background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="hero-badge" style="background: var(--gold-rose); color: var(--rose);">🔥 EN VOGUE</span>
                <h2 style="font-size: 2.5rem; font-weight: 700;">Ce qui fait <span
                        style="color: var(--rose);">fureur</span></h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-right">
                    <div class="trend-card p-4" style="background: white; border-radius: 30px;">
                        <div class="d-flex align-items-center gap-3">
                            <span style="font-size: 3rem; color: var(--rose);">1</span>
                            <div>
                                <h4>Sacs à main</h4>
                                <p class="text-muted">+150% de ventes ce mois</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up">
                    <div class="trend-card p-4" style="background: white; border-radius: 30px;">
                        <div class="d-flex align-items-center gap-3">
                            <span style="font-size: 3rem; color: var(--rose);">2</span>
                            <div>
                                <h4>Bijoux fantaisie</h4>
                                <p class="text-muted">+120% de ventes ce mois</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-left">
                    <div class="trend-card p-4" style="background: white; border-radius: 30px;">
                        <div class="d-flex align-items-center gap-3">
                            <span style="font-size: 3rem; color: var(--rose);">3</span>
                            <div>
                                <h4>Chaussures</h4>
                                <p class="text-muted">+90% de ventes ce mois</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

  <!-- Instagram Feed - Version corrigée -->
<section class="py-5" style="background: var(--cream);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="hero-badge" style="background: var(--mauve);">
                <i class="fab fa-instagram me-2"></i>@girlys.accessory
            </span>
            <h2 style="font-size: 2.5rem; font-weight: 700; color: #2d2d2d;">
                Suivez-nous sur <span style="color: var(--rose);">Instagram</span>
            </h2>
            <p class="text-muted">Découvrez nos looks et ceux de nos clientes</p>
        </div>

        <div class="instagram-grid">
            <!-- Image 1 - Look du jour -->
            <div class="instagram-item" data-aos="zoom-in" data-aos-delay="50">
                <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=300&h=300&fit=crop&auto=format"
                     alt="Look du jour - Robe fleurie">
                <div class="instagram-overlay">
                    <div class="text-center">
                        <i class="fab fa-instagram fa-2x mb-2"></i>
                        <span class="d-block">@cliente.look</span>
                    </div>
                </div>
            </div>

            <!-- Image 2 - Sacs tendance -->
            <div class="instagram-item" data-aos="zoom-in" data-aos-delay="100">
                <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=300&h=300&fit=crop&auto=format"
                     alt="Sac à main tendance">
                <div class="instagram-overlay">
                    <div class="text-center">
                        <i class="fab fa-instagram fa-2x mb-2"></i>
                        <span class="d-block">#maboutique</span>
                    </div>
                </div>
            </div>

            <!-- Image 3 - Chaussures (CORRIGÉ) -->
            <div class="instagram-item" data-aos="zoom-in" data-aos-delay="150">
                <img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=300&h=300&fit=crop&auto=format"
                     alt="Chaussures tendance">
                <div class="instagram-overlay">
                    <div class="text-center">
                        <i class="fab fa-instagram fa-2x mb-2"></i>
                        <span class="d-block">@style.africain</span>
                    </div>
                </div>
            </div>

            <!-- Image 4 - Bijoux (CORRIGÉ) -->
            <div class="instagram-item" data-aos="zoom-in" data-aos-delay="200">
                <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=300&h=300&fit=crop&auto=format"
                     alt="Bijoux fantaisie">
                <div class="instagram-overlay">
                    <div class="text-center">
                        <i class="fab fa-instagram fa-2x mb-2"></i>
                        <span class="d-block">#accessoires</span>
                    </div>
                </div>
            </div>

            <!-- Image 5 - Makeup -->
            <div class="instagram-item" data-aos="zoom-in" data-aos-delay="250">
                <img src="https://images.unsplash.com/photo-1512496015851-a90fb38ba796?w=300&h=300&fit=crop&auto=format"
                     alt="Makeup et accessoires">
                <div class="instagram-overlay">
                    <div class="text-center">
                        <i class="fab fa-instagram fa-2x mb-2"></i>
                        <span class="d-block">@beaute.girly</span>
                    </div>
                </div>
            </div>

            <!-- Image 6 - Tenue complète -->
            <div class="instagram-item" data-aos="zoom-in" data-aos-delay="300">
                <img src="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=300&h=300&fit=crop&auto=format"
                     alt="Tenue complète">
                <div class="instagram-overlay">
                    <div class="text-center">
                        <i class="fab fa-instagram fa-2x mb-2"></i>
                        <span class="d-block">@look.girly</span>
                    </div>
                </div>
            </div>

            <!-- Image 7 - Détail accessoire -->
            <div class="instagram-item" data-aos="zoom-in" data-aos-delay="350">
                <img src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?w=300&h=300&fit=crop&auto=format"
                     alt="Détail accessoire">
                <div class="instagram-overlay">
                    <div class="text-center">
                        <i class="fab fa-instagram fa-2x mb-2"></i>
                        <span class="d-block">#detail</span>
                    </div>
                </div>
            </div>

            <!-- Image 8 - Cliente heureuse -->
            <div class="instagram-item" data-aos="zoom-in" data-aos-delay="400">
                <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=300&h=300&fit=crop&auto=format"
                     alt="Cliente satisfaite">
                <div class="instagram-overlay">
                    <div class="text-center">
                        <i class="fab fa-instagram fa-2x mb-2"></i>
                        <span class="d-block">@cliente.heureuse</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lien vers Instagram -->
        <div class="text-center mt-5">
            <a href="https://instagram.com" target="_blank" class="btn btn-outline-primary btn-lg px-5 py-3 rounded-pill"
               style="border-color: var(--rose); color: var(--rose);">
                <i class="fab fa-instagram me-2"></i>Suivez-nous @girlys.accessory
            </a>
        </div>
    </div>
</section>

    <!-- Marques partenaires -->
    <section class="py-5" style="background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="hero-badge" style="background: var(--mauve);">Nos partenaires</span>
                <h2 style="font-size: 2.5rem; font-weight: 700; color: #2d2d2d;">
                    Marques <span style="color: var(--rose);">prestigieuses</span>
                </h2>
                <p class="text-muted">Elles nous font confiance</p>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- Instagram -->
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="brand-card" onclick="window.open('https://instagram.com', '_blank')">
                        <div class="brand-icon" style="background: #E4405F10;">
                            <i class="fab fa-instagram fa-3x" style="color: #E4405F;"></i>
                        </div>
                        <h5 class="brand-name">Instagram</h5>
                        <p class="brand-followers">2.5M+</p>
                    </div>
                </div>

                <!-- Facebook -->
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="brand-card" onclick="window.open('https://facebook.com', '_blank')">
                        <div class="brand-icon" style="background: #1877F210;">
                            <i class="fab fa-facebook fa-3x" style="color: #1877F2;"></i>
                        </div>
                        <h5 class="brand-name">Facebook</h5>
                        <p class="brand-followers">3M+</p>
                    </div>
                </div>

                <!-- Pinterest -->
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="brand-card" onclick="window.open('https://pinterest.com', '_blank')">
                        <div class="brand-icon" style="background: #E6002310;">
                            <i class="fab fa-pinterest fa-3x" style="color: #E60023;"></i>
                        </div>
                        <h5 class="brand-name">Pinterest</h5>
                        <p class="brand-followers">1.2M+</p>
                    </div>
                </div>

                <!-- Twitter -->
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="brand-card" onclick="window.open('https://twitter.com', '_blank')">
                        <div class="brand-icon" style="background: #1DA1F210;">
                            <i class="fab fa-twitter fa-3x" style="color: #1DA1F2;"></i>
                        </div>
                        <h5 class="brand-name">Twitter</h5>
                        <p class="brand-followers">1.8M+</p>
                    </div>
                </div>

                <!-- TikTok -->
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="brand-card" onclick="window.open('https://tiktok.com', '_blank')">
                        <div class="brand-icon" style="background: #00000010;">
                            <i class="fab fa-tiktok fa-3x" style="color: #000000;"></i>
                        </div>
                        <h5 class="brand-name">TikTok</h5>
                        <p class="brand-followers">4M+</p>
                    </div>
                </div>

                <!-- YouTube (optionnel) -->
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="brand-card" onclick="window.open('https://youtube.com', '_blank')">
                        <div class="brand-icon" style="background: #FF000010;">
                            <i class="fab fa-youtube fa-3x" style="color: #FF0000;"></i>
                        </div>
                        <h5 class="brand-name">YouTube</h5>
                        <p class="brand-followers">1.5M+</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nos engagements - Version créative -->
    <section class="py-5 position-relative"
        style="background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%); overflow: hidden;">
        <!-- Éléments décoratifs -->
        <div class="position-absolute"
            style="top: -50px; left: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(255,107,157,0.1) 0%, transparent 70%); border-radius: 50%;">
        </div>
        <div class="position-absolute"
            style="bottom: -80px; right: -30px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(155,107,157,0.1) 0%, transparent 70%); border-radius: 50%;">
        </div>

        <div class="container position-relative">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="hero-badge" style="background: var(--mauve);">Pourquoi nous choisir</span>
                <h2 style="font-size: 2.5rem; font-weight: 700; color: #2d2d2d;">
                    Nos <span
                        style="background: linear-gradient(135deg, var(--rose), var(--mauve)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">engagements</span>
                </h2>
                <p class="text-muted">Des valeurs fortes pour une expérience unique</p>
            </div>

            <div class="row g-4">
                <!-- Engagement 1 - Éco-responsable -->
                <div class="col-md-6 col-lg-3" data-aos="flip-left" data-aos-delay="0">
                    <div class="engagement-card">
                        <div class="engagement-icon-wrapper">
                            <div class="engagement-icon">
                                <span class="engagement-emoji">🌱</span>
                            </div>
                            <div class="engagement-shine"></div>
                        </div>
                        <h4 class="engagement-title">Éco-responsable</h4>
                        <p class="engagement-text">Emballages 100% recyclés et zéro plastique</p>
                        <div class="engagement-badge">
                            <span class="badge-count">-30% CO2</span>
                        </div>
                        <div class="engagement-progress">
                            <div class="progress-bar" style="width: 85%"></div>
                        </div>
                    </div>
                </div>

                <!-- Engagement 2 - Made in Africa -->
                <div class="col-md-6 col-lg-3" data-aos="flip-left" data-aos-delay="100">
                    <div class="engagement-card">
                        <div class="engagement-icon-wrapper">
                            <div class="engagement-icon">
                                <span class="engagement-emoji">🤝</span>
                            </div>
                            <div class="engagement-shine"></div>
                        </div>
                        <h4 class="engagement-title">Made in Africa</h4>
                        <p class="engagement-text">Création locale, emplois et savoir-faire africain</p>
                        <div class="engagement-badge">
                            <span class="badge-count">+50 emplois</span>
                        </div>
                        <div class="engagement-progress">
                            <div class="progress-bar" style="width: 100%"></div>
                        </div>
                    </div>
                </div>

                <!-- Engagement 3 - 1 achat = 1 don -->
                <div class="col-md-6 col-lg-3" data-aos="flip-left" data-aos-delay="200">
                    <div class="engagement-card">
                        <div class="engagement-icon-wrapper">
                            <div class="engagement-icon">
                                <span class="engagement-emoji">💝</span>
                            </div>
                            <div class="engagement-shine"></div>
                        </div>
                        <h4 class="engagement-title">1 achat = 1 don</h4>
                        <p class="engagement-text">À une association de soutien aux femmes</p>
                        <div class="engagement-badge">
                            <span class="badge-count">5000+ dons</span>
                        </div>
                        <div class="engagement-progress">
                            <div class="progress-bar" style="width: 75%"></div>
                        </div>
                    </div>
                </div>

                <!-- Engagement 4 - Programme fidélité -->
                <div class="col-md-6 col-lg-3" data-aos="flip-left" data-aos-delay="300">
                    <div class="engagement-card">
                        <div class="engagement-icon-wrapper">
                            <div class="engagement-icon">
                                <span class="engagement-emoji">✨</span>
                            </div>
                            <div class="engagement-shine"></div>
                        </div>
                        <h4 class="engagement-title">Programme fidélité</h4>
                        <p class="engagement-text">Points cumulables, cadeaux et avantages exclusifs</p>
                        <div class="engagement-badge">
                            <span class="badge-count">-15% fidèle</span>
                        </div>
                        <div class="engagement-progress">
                            <div class="progress-bar" style="width: 90%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('styles')
        <style>
            .engagement-card {
                background: white;
                border-radius: 30px;
                padding: 35px 25px;
                text-align: center;
                transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
                position: relative;
                overflow: hidden;
                border: 1px solid rgba(255, 107, 157, 0.2);
                height: 100%;
                box-shadow: 0 20px 40px rgba(255, 107, 157, 0.1);
            }

            .engagement-card:hover {
                transform: translateY(-15px) scale(1.02);
                box-shadow: 0 30px 60px rgba(255, 107, 157, 0.2);
                border-color: transparent;
            }

            .engagement-icon-wrapper {
                position: relative;
                width: 100px;
                height: 100px;
                margin: 0 auto 20px;
            }

            .engagement-icon {
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, var(--rose), var(--mauve));
                border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
                display: flex;
                align-items: center;
                justify-content: center;
                animation: morphing 8s infinite;
                position: relative;
                z-index: 2;
                box-shadow: 0 20px 30px rgba(255, 107, 157, 0.3);
            }

            .engagement-emoji {
                font-size: 3rem;
                filter: drop-shadow(0 5px 10px rgba(0, 0, 0, 0.2));
            }

            .engagement-shine {
                position: absolute;
                top: -20%;
                left: -20%;
                width: 140%;
                height: 140%;
                background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 70%);
                opacity: 0;
                transition: opacity 0.4s;
                pointer-events: none;
                z-index: 3;
            }

            .engagement-card:hover .engagement-shine {
                opacity: 1;
                animation: shine 1s;
            }

            @keyframes shine {
                0% {
                    transform: scale(0.5);
                    opacity: 0;
                }

                50% {
                    transform: scale(1.2);
                    opacity: 0.5;
                }

                100% {
                    transform: scale(1);
                    opacity: 1;
                }
            }

            .engagement-title {
                font-size: 1.3rem;
                font-weight: 700;
                margin-bottom: 10px;
                color: var(--dark);
                position: relative;
                display: inline-block;
            }

            .engagement-title::after {
                content: '';
                position: absolute;
                bottom: -5px;
                left: 50%;
                transform: translateX(-50%);
                width: 0;
                height: 3px;
                background: linear-gradient(135deg, var(--rose), var(--mauve));
                transition: width 0.3s;
            }

            .engagement-card:hover .engagement-title::after {
                width: 50px;
            }

            .engagement-text {
                color: #666;
                font-size: 0.95rem;
                line-height: 1.6;
                margin-bottom: 20px;
            }

            .engagement-badge {
                margin-bottom: 15px;
            }

            .badge-count {
                background: var(--cream);
                color: var(--rose);
                padding: 5px 15px;
                border-radius: 30px;
                font-size: 0.85rem;
                font-weight: 600;
                display: inline-block;
                border: 1px solid rgba(255, 107, 157, 0.3);
            }

            .engagement-progress {
                width: 100%;
                height: 6px;
                background: #ffe9e9;
                border-radius: 10px;
                overflow: hidden;
                margin-top: 10px;
            }

            .progress-bar {
                height: 100%;
                background: linear-gradient(135deg, var(--rose), var(--mauve));
                border-radius: 10px;
                transition: width 1s ease;
            }

            .engagement-card:hover .progress-bar {
                animation: pulse-progress 1s;
            }

            @keyframes pulse-progress {

                0%,
                100% {
                    opacity: 1;
                }

                50% {
                    opacity: 0.7;
                }
            }

            @keyframes morphing {
                0% {
                    border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
                }

                25% {
                    border-radius: 58% 42% 75% 25% / 76% 46% 54% 24%;
                }

                50% {
                    border-radius: 50% 50% 33% 67% / 55% 27% 73% 45%;
                }

                75% {
                    border-radius: 33% 67% 58% 42% / 63% 68% 32% 37%;
                }

                100% {
                    border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
                }
            }
        </style>
    @endpush

    <!-- Avis clientes - Version premium -->
    @if (isset($avis) && $avis->count() > 0)
        <section class="py-5 position-relative" style="background: white; overflow: hidden;">
            <!-- Éléments décoratifs flottants -->
            <div class="position-absolute"
                style="top: 10%; left: 5%; width: 50px; height: 50px; background: var(--rose); opacity: 0.1; border-radius: 50%; animation: float 6s infinite;">
            </div>
            <div class="position-absolute"
                style="bottom: 15%; right: 8%; width: 80px; height: 80px; background: var(--mauve); opacity: 0.1; border-radius: 50%; animation: float 8s infinite reverse;">
            </div>
            <div class="position-absolute"
                style="top: 20%; right: 15%; width: 30px; height: 30px; background: var(--gold-rose); opacity: 0.1; border-radius: 50%; animation: float 5s infinite 1s;">
            </div>

            <div class="container position-relative">
                <div class="text-center mb-5" data-aos="fade-up">
                    <span class="hero-badge" style="background: var(--mauve);">⭐ 4.9/5</span>
                    <h2 style="font-size: 2.5rem; font-weight: 700; color: #2d2d2d;">
                        Elles <span style="color: var(--rose);">parlent</span> de nous
                    </h2>
                    <p class="text-muted">Ce que nos clientes pensent de Girly's Accessory</p>
                </div>

                <!-- Statistiques des avis -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="reviews-stats-card" data-aos="zoom-in">
                            <div class="row align-items-center">
                                <div class="col-md-4 text-center">
                                    <div class="average-rating-big">
                                        <span class="average-number">{{ number_format($noteMoyenne ?? 4.9, 1) }}</span>
                                        <span class="average-max">/5</span>
                                    </div>
                                    <div class="stars-big">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= round($noteMoyenne ?? 4.9))
                                                <i class="fas fa-star" style="color: #ffc107;"></i>
                                            @else
                                                <i class="far fa-star" style="color: #ffc107;"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <p class="text-muted mt-2">{{ $avis->count() }} avis vérifiés</p>
                                </div>
                                <div class="col-md-8">
                                    <div class="rating-breakdown">
                                        @php
                                            $ratings = [];
                                            for ($i = 5; $i >= 1; $i--) {
                                                $count = $avis->where('note', $i)->count();
                                                $percentage =
                                                    $avis->count() > 0 ? round(($count / $avis->count()) * 100) : 0;
                                                $ratings[$i] = ['count' => $count, 'percentage' => $percentage];
                                            }
                                        @endphp

                                        @foreach ($ratings as $note => $data)
                                            <div class="rating-row">
                                                <span class="rating-label">{{ $note }} étoiles</span>
                                                <div class="rating-bar-container">
                                                    <div class="rating-bar" style="width: {{ $data['percentage'] }}%;">
                                                    </div>
                                                </div>
                                                <span class="rating-percent">{{ $data['percentage'] }}%</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Carousel d'avis -->
                <div class="testimonials-slider" data-aos="fade-up">
                    <div class="row g-4">
                        @foreach ($avis as $index => $avi)
                            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                                <div class="testimonial-card">
                                    <div class="testimonial-header">
                                        <div class="testimonial-quote">
                                            <i class="fas fa-quote-left"></i>
                                        </div>
                                        <div class="testimonial-rating">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $avi->note)
                                                    <i class="fas fa-star"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>

                                    <div class="testimonial-body">
                                        @if ($avi->titre)
                                            <h5 class="testimonial-title">"{{ $avi->titre }}"</h5>
                                        @endif
                                        <p class="testimonial-text">"{{ Str::limit($avi->commentaire, 150) }}"</p>
                                    </div>

                                    <div class="testimonial-footer">
                                        <div class="testimonial-author">
                                            @php
                                                $utilisateur = $avi->utilisateur ?? null;
                                                $prenom = $utilisateur->prenom ?? 'Cliente';
                                                $nom = $utilisateur->nom ?? '';
                                                $photo = $utilisateur->photo ?? null;
                                                $initiales = substr($prenom, 0, 1) . substr($nom, 0, 1);
                                            @endphp

                                            <div class="author-avatar">
                                                @if ($photo)
                                                    <img src="{{ asset('storage/' . $photo) }}" alt="{{ $prenom }}">
                                                @else
                                                    <div class="avatar-placeholder">{{ $initiales ?: 'C' }}</div>
                                                @endif
                                            </div>
                                            <div class="author-info">
                                                <strong>{{ $prenom }} {{ $nom }}</strong>
                                                <span class="verified-badge">
                                                    <i class="fas fa-check-circle" style="color: #48bb78;"></i> Achat
                                                    vérifié
                                                </span>
                                            </div>
                                        </div>
                                        <div class="testimonial-date">
                                            <i class="far fa-clock"></i> {{ $avi->created_at->diffForHumans() }}
                                        </div>
                                    </div>

                                    <!-- Badge de confiance -->
                                    <div class="testimonial-badge">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Bouton pour voir plus -->
                <div class="text-center mt-5" data-aos="fade-up">
                    <a href="#" class="btn btn-outline-primary btn-lg px-5 py-3 rounded-pill"
                        style="border-color: var(--rose); color: var(--rose);">
                        Voir tous les avis <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </section>

        @push('styles')
            <style>
                /* Statistiques */
                .reviews-stats-card {
                    background: white;
                    border-radius: 40px;
                    padding: 30px;
                    box-shadow: 0 20px 40px rgba(255, 107, 157, 0.1);
                    border: 1px solid #ffe9e9;
                }

                .average-rating-big {
                    font-size: 3rem;
                    font-weight: 800;
                    color: var(--rose);
                    line-height: 1;
                }

                .average-number {
                    font-size: 4rem;
                }

                .average-max {
                    font-size: 2rem;
                    color: #999;
                }

                .stars-big {
                    font-size: 1.5rem;
                    margin-top: 10px;
                }

                .rating-breakdown {
                    padding-left: 20px;
                    border-left: 2px solid #ffe9e9;
                }

                .rating-row {
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    margin-bottom: 8px;
                }

                .rating-label {
                    width: 80px;
                    font-size: 0.9rem;
                    color: #666;
                }

                .rating-bar-container {
                    flex: 1;
                    height: 8px;
                    background: #ffe9e9;
                    border-radius: 10px;
                    overflow: hidden;
                }

                .rating-bar {
                    height: 100%;
                    background: linear-gradient(135deg, var(--rose), var(--mauve));
                    border-radius: 10px;
                    transition: width 1s;
                }

                .rating-percent {
                    width: 45px;
                    font-size: 0.9rem;
                    color: #666;
                    text-align: right;
                }

                /* Cartes témoignages */
                .testimonial-card {
                    background: white;
                    border-radius: 30px;
                    padding: 25px;
                    box-shadow: 0 10px 30px rgba(255, 107, 157, 0.1);
                    transition: all 0.4s;
                    position: relative;
                    border: 1px solid #ffe9e9;
                    height: 100%;
                    overflow: hidden;
                }

                .testimonial-card:hover {
                    transform: translateY(-15px);
                    box-shadow: 0 30px 60px rgba(255, 107, 157, 0.2);
                    border-color: transparent;
                }

                .testimonial-card:hover .testimonial-quote i {
                    transform: scale(1.2) rotate(10deg);
                }

                .testimonial-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 20px;
                }

                .testimonial-quote i {
                    font-size: 2rem;
                    color: var(--rose);
                    opacity: 0.3;
                    transition: all 0.3s;
                }

                .testimonial-rating {
                    color: #ffc107;
                    font-size: 1rem;
                }

                .testimonial-title {
                    font-size: 1.1rem;
                    font-weight: 600;
                    margin-bottom: 10px;
                    color: var(--dark);
                }

                .testimonial-text {
                    color: #666;
                    line-height: 1.6;
                    font-style: italic;
                    margin-bottom: 20px;
                }

                .testimonial-footer {
                    border-top: 1px solid #ffe9e9;
                    padding-top: 20px;
                    margin-top: 10px;
                }

                .testimonial-author {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    margin-bottom: 10px;
                }

                .author-avatar {
                    width: 50px;
                    height: 50px;
                    border-radius: 50%;
                    overflow: hidden;
                    border: 3px solid var(--rose);
                }

                .author-avatar img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                }

                .avatar-placeholder {
                    width: 100%;
                    height: 100%;
                    background: linear-gradient(135deg, var(--rose), var(--mauve));
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: white;
                    font-weight: 600;
                    font-size: 1.1rem;
                }

                .author-info {
                    display: flex;
                    flex-direction: column;
                }

                .author-info strong {
                    color: var(--dark);
                    font-size: 1rem;
                }

                .verified-badge {
                    font-size: 0.8rem;
                    color: #48bb78;
                    display: flex;
                    align-items: center;
                    gap: 3px;
                }

                .testimonial-date {
                    font-size: 0.8rem;
                    color: #999;
                    text-align: right;
                }

                .testimonial-badge {
                    position: absolute;
                    top: 10px;
                    right: 10px;
                    width: 30px;
                    height: 30px;
                    background: white;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 5px 15px rgba(255, 107, 157, 0.2);
                    color: var(--rose);
                    font-size: 0.9rem;
                    opacity: 0;
                    transform: scale(0);
                    transition: all 0.3s;
                }

                .testimonial-card:hover .testimonial-badge {
                    opacity: 1;
                    transform: scale(1);
                }

                @keyframes float {
                    0% {
                        transform: translate(0, 0);
                    }

                    50% {
                        transform: translate(0, 20px);
                    }

                    100% {
                        transform: translate(0, 0);
                    }
                }

                @media (max-width: 768px) {
                    .rating-breakdown {
                        border-left: none;
                        border-top: 2px solid #ffe9e9;
                        padding-left: 0;
                        padding-top: 20px;
                        margin-top: 20px;
                    }
                }
            </style>
        @endpush
    @endif

    <!-- Newsletter -->
    <section class="py-5">
        <div class="container">
            <div class="newsletter-section" data-aos="zoom-in">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: 15px;">Rejoignez la communauté</h2>
                        <p style="font-size: 1.1rem; opacity: 0.9;">Recevez -10% sur votre première commande et nos offres
                            exclusives</p>
                    </div>
                    <div class="col-lg-6">
                        <form class="d-flex gap-3"
                            onsubmit="event.preventDefault(); alert('Merci de votre inscription !');">
                            @csrf
                            <input type="email" class="newsletter-input" placeholder="Votre adresse email" required>
                            <button type="submit" class="newsletter-btn">Je m'inscris</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
<script>
    // ========================================
    // AJOUTER AU PANIER
    // ========================================
    function addToCart(productId) {
        @auth
            const btn = event.currentTarget;
            const originalHtml = btn.innerHTML;

            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            btn.disabled = true;

            fetch('/panier/ajouter/' + productId, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ quantite: 1 })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('✅ Produit ajouté au panier', 'success');
                    updateCartCount(data.count);
                    btn.innerHTML = '<i class="fas fa-check"></i>';
                    setTimeout(() => {
                        btn.innerHTML = originalHtml;
                        btn.disabled = false;
                    }, 1000);
                } else {
                    showNotification(data.message || '❌ Erreur', 'danger');
                    btn.innerHTML = originalHtml;
                    btn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                showNotification('❌ Erreur lors de l\'ajout', 'danger');
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
        @else
            window.location.href = '{{ route("login") }}';
        @endauth
    }

    // ========================================
    // FAVORIS (WISHLIST)
    // ========================================
    function toggleWishlist(productId) {
        @auth
            const btn = event.currentTarget;
            const icon = btn.querySelector('i');

            // Vérifier l'état actuel
            fetch('/compte/favoris/check/' + productId)
                .then(response => response.json())
                .then(data => {
                    const url = data.is_favorite
                        ? '/compte/favoris/supprimer/' + productId
                        : '/compte/favoris/ajouter/' + productId;

                    return fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    });
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Animer le cœur
                        icon.style.transform = 'scale(1.5)';
                        setTimeout(() => {
                            icon.style.transform = 'scale(1)';
                        }, 200);

                        showNotification(
                            data.message || (data.is_favorite ? '✅ Ajouté aux favoris' : '❌ Retiré des favoris'),
                            'success'
                        );
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showNotification('❌ Erreur lors de l\'opération', 'danger');
                });
        @else
            window.location.href = '{{ route("login") }}';
        @endauth
    }

    // ========================================
    // NOTIFICATIONS
    // ========================================
    function showNotification(message, type) {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type}`;
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            animation: slideIn 0.3s ease-out;
        `;

        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        toast.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas ${icon} me-2"></i>
                <span>${message}</span>
            </div>
        `;

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'slideOut 0.3s ease-out';
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 300);
        }, 3000);
    }

    // ========================================
    // METTRE À JOUR LE COMPTEUR PANIER
    // ========================================
    function updateCartCount(count) {
        const cartBadge = document.getElementById('cartCount');
        if (cartBadge) {
            cartBadge.textContent = count;
            cartBadge.style.display = count > 0 ? 'flex' : 'none';
        }
    }

    // Styles pour les animations
    const style = document.createElement('style');
    style.innerHTML = `
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
</script>
@endpush
@endsection
