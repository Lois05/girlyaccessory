@extends('front.layouts.front')

@section('title', $categorie->nom . ' - Girly\'s Accessory')

@push('styles')
<style>
    /* Variables et animations */
    :root {
        --card-hover-transform: translateY(-10px);
        --transition-smooth: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    /* Pagination élégante */
    .pagination-wrapper {
        margin-top: 50px;
        padding: 20px;
        background: white;
        border-radius: 60px;
        box-shadow: 0 10px 30px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }

    .pagination {
        gap: 8px;
        margin-bottom: 0;
    }

    .page-item {
        margin: 0;
    }

    .page-link {
        min-width: 45px;
        height: 45px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #ffe9e9;
        border-radius: 15px !important;
        background: white;
        color: var(--dark);
        font-weight: 500;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        box-shadow: 0 5px 15px rgba(255,107,157,0.05);
    }

    .page-link i {
        font-size: 0.8rem;
    }

    .page-link:hover {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-color: transparent;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(255,107,157,0.3);
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-color: transparent;
        color: white;
        font-weight: 600;
        box-shadow: 0 10px 20px rgba(255,107,157,0.3);
    }

    .page-item.disabled .page-link {
        background: #f8f9fa;
        border-color: #ffe9e9;
        color: #ccc;
        opacity: 0.7;
        cursor: not-allowed;
        pointer-events: none;
        transform: none;
        box-shadow: none;
    }

    /* Effet de survol pour les boutons de navigation */
    .page-item:not(.disabled) .page-link:hover i {
        animation: bounce 0.5s ease infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(3px); }
    }

    .page-item:first-child .page-link:hover i {
        animation: bounce-left 0.5s ease infinite;
    }

    @keyframes bounce-left {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(-3px); }
    }

    /* Info pagination */
    .pagination-info {
        color: #666;
        font-size: 0.9rem;
        border-top: 2px dashed #ffe9e9;
        padding-top: 15px;
        margin-top: 15px;
    }

    .pagination-info strong {
        color: var(--rose);
        font-weight: 700;
    }

    /* Responsive pagination */
    @media (max-width: 768px) {
        .pagination-wrapper {
            padding: 15px;
            border-radius: 30px;
        }

        .page-link {
            min-width: 38px;
            height: 38px;
            font-size: 0.85rem;
        }

        .pagination-info {
            font-size: 0.8rem;
        }
    }

    @media (max-width: 576px) {
        .pagination {
            gap: 4px;
        }

        .page-link {
            min-width: 35px;
            height: 35px;
            border-radius: 10px !important;
        }

        .pagination-wrapper {
            padding: 12px;
        }
    }

    /* Hero section de la catégorie */
    .category-hero {
        background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);
        border-radius: 50px;
        padding: 60px 40px;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(255,107,157,0.15);
    }

    .category-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,107,157,0.1) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 20s infinite;
    }

    .category-hero-content {
        position: relative;
        z-index: 2;
    }

    .category-hero h1 {
        font-size: 4rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 15px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.05);
    }

    .category-hero h1 span {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }

    .category-description {
        font-size: 1.2rem;
        color: #666;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.8;
    }

    /* Statistiques de la catégorie */
    .category-stats {
        display: flex;
        justify-content: center;
        gap: 40px;
        margin-top: 30px;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--rose);
        line-height: 1;
    }

    .stat-label {
        color: #666;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Sous-catégories */
    .subcategories-section {
        margin-bottom: 50px;
    }

    .section-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 30px;
        position: relative;
        padding-bottom: 15px;
        color: var(--dark);
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 80px;
        height: 4px;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-radius: 2px;
    }

    .subcategories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
    }

    .subcategory-chip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 20px;
        background: white;
        border: 2px solid #ffe9e9;
        border-radius: 50px;
        transition: var(--transition-smooth);
        cursor: pointer;
        text-decoration: none;
        color: var(--dark);
    }

    .subcategory-chip:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(255,107,157,0.2);
    }

    .subcategory-chip.active {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-color: transparent;
        color: white;
    }

    .subcategory-chip.active .subcategory-count {
        background: white;
        color: var(--rose);
    }

    .subcategory-name {
        font-weight: 500;
        font-size: 1rem;
    }

    .subcategory-count {
        background: #ffe9e9;
        color: var(--rose);
        padding: 3px 10px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 600;
        transition: var(--transition-smooth);
    }

    /* Contrôles (tri et affichage) */
    .shop-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        background: white;
        padding: 15px 25px;
        border-radius: 60px;
        box-shadow: 0 10px 30px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }

    .results-info {
        color: #666;
        font-size: 0.95rem;
    }

    .results-info strong {
        color: var(--rose);
        font-size: 1.1rem;
    }

    .sort-select {
        border: 2px solid #ffe9e9;
        border-radius: 30px;
        padding: 10px 20px;
        color: var(--dark);
        font-weight: 500;
        outline: none;
        transition: all 0.3s;
        background: white;
        cursor: pointer;
    }

    .sort-select:focus {
        border-color: var(--rose);
        box-shadow: 0 0 0 4px rgba(255,107,157,0.1);
    }

    .view-toggle {
        display: flex;
        gap: 8px;
    }

    .view-btn {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        border: 2px solid #ffe9e9;
        background: white;
        color: #999;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
    }

    .view-btn:hover {
        border-color: var(--rose);
        color: var(--rose);
    }

    .view-btn.active {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-color: transparent;
        color: white;
    }

    /* Grille produits */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        margin-bottom: 40px;
    }

    .products-grid.list-view {
        grid-template-columns: 1fr;
    }

    .product-card {
        background: white;
        border-radius: 25px;
        overflow: hidden;
        transition: var(--transition-smooth);
        position: relative;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid #ffe9e9;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: var(--card-hover-transform);
        box-shadow: 0 20px 40px rgba(255,107,157,0.2);
    }

    .product-card.list-view {
        flex-direction: row;
        align-items: center;
    }

    .product-card.list-view .product-image-wrapper {
        width: 200px;
        padding-top: 0;
        height: 200px;
    }

    .product-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 2;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .badge {
        padding: 5px 15px;
        border-radius: 25px;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .badge-new {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
    }

    .badge-sale {
        background: #ff6b6b;
        color: white;
    }

    .product-image-wrapper {
        position: relative;
        overflow: hidden;
        padding-top: 100%;
        background: #f8f9fa;
    }

    .product-image {
        position: absolute;
        top: 0;
        left: 0;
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
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.5), transparent);
        padding: 30px 15px 15px;
        transform: translateY(100%);
        transition: transform 0.3s;
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .product-card:hover .product-overlay {
        transform: translateY(0);
    }

    .product-action {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
        color: var(--dark);
        font-size: 1.1rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .product-action:hover {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        transform: scale(1.1);
    }

    .product-info {
        padding: 20px;
        flex-grow: 1;
    }

    .product-category {
        color: var(--rose);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .product-name {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 10px;
        line-height: 1.4;
        transition: color 0.3s;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-decoration: none;
    }

    .product-name:hover {
        color: var(--rose);
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 10px;
    }

    .stars {
        color: #ffc107;
        font-size: 0.85rem;
    }

    .reviews-count {
        color: #999;
        font-size: 0.8rem;
    }

    .product-price {
        display: flex;
        align-items: baseline;
        gap: 8px;
        flex-wrap: wrap;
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

    .product-stock {
        margin-top: 10px;
        font-size: 0.8rem;
        color: #666;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .stock-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .stock-high { background: #48bb78; }
    .stock-medium { background: #f6ad55; }
    .stock-low { background: #f56565; }

    /* État vide */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 40px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        margin: 40px 0;
    }

    .empty-state i {
        font-size: 5rem;
        color: var(--rose);
        opacity: 0.3;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 2rem;
        margin-bottom: 10px;
        color: var(--dark);
    }

    .empty-state p {
        color: #666;
        margin-bottom: 30px;
    }

    /* Animations */
    @keyframes float {
        0% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(-5%, -5%) rotate(120deg); }
        66% { transform: translate(5%, 5%) rotate(240deg); }
        100% { transform: translate(0, 0) rotate(360deg); }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease-out forwards;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .products-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .category-hero h1 {
            font-size: 3rem;
        }
    }

    @media (max-width: 768px) {
        .products-grid {
            grid-template-columns: 1fr;
        }

        .shop-controls {
            flex-direction: column;
            gap: 15px;
            padding: 20px;
        }

        .category-hero h1 {
            font-size: 2.5rem;
        }

        .category-stats {
            flex-direction: column;
            gap: 15px;
        }

        .subcategories-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .subcategories-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero section de la catégorie -->
<div class="category-hero" data-aos="fade-down">
    <div class="category-hero-content text-center">
        <h1>
            {{ $categorie->nom }} <span>✨</span>
        </h1>
        @if($categorie->description)
            <p class="category-description">{{ $categorie->description }}</p>
        @endif

        <!-- Statistiques -->
        <div class="category-stats">
            <div class="stat-item">
                <div class="stat-number">{{ $produits->total() }}</div>
                <div class="stat-label">Produits</div>
            </div>
            @if($sousCategories->count() > 0)
            <div class="stat-item">
                <div class="stat-number">{{ $sousCategories->count() }}</div>
                <div class="stat-label">Sous-catégories</div>
            </div>
            @endif
        </div>
    </div>
</div>

<div class="container py-4">
    <!-- Fil d'Ariane élégant -->
    <nav aria-label="breadcrumb" class="mb-4" data-aos="fade-right">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item">
                <a href="{{ route('accueil') }}" style="color: var(--rose); text-decoration: none;">
                    <i class="fas fa-home me-1"></i>Accueil
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('boutique') }}" style="color: var(--rose); text-decoration: none;">
                    Boutique
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ $categorie->nom }}</li>
        </ol>
    </nav>

    <!-- Sous-catégories -->
    @if($sousCategories->count() > 0)
    <div class="subcategories-section" data-aos="fade-up">
        <h2 class="section-title">Sous-catégories</h2>
        <div class="subcategories-grid">
            <a href="{{ route('categorie.show', $categorie->slug) }}"
               class="subcategory-chip {{ !$selectedSousCategorieId ? 'active' : '' }}">
                <span class="subcategory-name">Tous les produits</span>
                <span class="subcategory-count">{{ $produits->total() }}</span>
            </a>
            @foreach($sousCategories as $sous)
            <a href="{{ route('categorie.show', $categorie->slug) }}?sous_categorie={{ $sous->id }}"
               class="subcategory-chip {{ $selectedSousCategorieId == $sous->id ? 'active' : '' }}">
                <span class="subcategory-name">{{ $sous->nom }}</span>
                <span class="subcategory-count">{{ $sous->produits_count }}</span>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Contrôles de la boutique -->
    <div class="shop-controls" data-aos="fade-up" data-aos-delay="100">
        <div class="results-info">
            <strong>{{ $produits->firstItem() ?? 0 }}</strong> - <strong>{{ $produits->lastItem() ?? 0 }}</strong> sur <strong>{{ $produits->total() }}</strong> produits
        </div>

        <div class="d-flex align-items-center gap-3">
            <select class="sort-select" onchange="window.location.href = this.value">
                <option value="{{ request()->fullUrlWithQuery(['tri' => 'nouveaute']) }}"
                        {{ request('tri') == 'nouveaute' ? 'selected' : '' }}>
                    🔥 Nouveautés
                </option>
                <option value="{{ request()->fullUrlWithQuery(['tri' => 'prix_asc']) }}"
                        {{ request('tri') == 'prix_asc' ? 'selected' : '' }}>
                    💰 Prix croissant
                </option>
                <option value="{{ request()->fullUrlWithQuery(['tri' => 'prix_desc']) }}"
                        {{ request('tri') == 'prix_desc' ? 'selected' : '' }}>
                    💰 Prix décroissant
                </option>
                <option value="{{ request()->fullUrlWithQuery(['tri' => 'nom_asc']) }}"
                        {{ request('tri') == 'nom_asc' ? 'selected' : '' }}>
                    📝 Nom (A-Z)
                </option>
                <option value="{{ request()->fullUrlWithQuery(['tri' => 'popularite']) }}"
                        {{ request('tri') == 'popularite' ? 'selected' : '' }}>
                    ⭐ Popularité
                </option>
            </select>

            <div class="view-toggle">
                <button class="view-btn active" onclick="toggleView('grid')" title="Vue grille">
                    <i class="fas fa-grid-2"></i>
                </button>
                <button class="view-btn" onclick="toggleView('list')" title="Vue liste">
                    <i class="fas fa-list"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Grille produits -->
    @if($produits->count() > 0)
    <div class="products-grid" id="productsGrid" data-aos="fade-up" data-aos-delay="150">
        @foreach($produits as $produit)
        <div class="product-card">
            <!-- Badges -->
            <div class="product-badge">
                @if($produit->created_at->diffInDays(now()) < 7)
                    <span class="badge badge-new">Nouveau</span>
                @endif
                @if($produit->prix_comparaison && $produit->prix_comparaison > $produit->prix)
                    <span class="badge badge-sale">-{{ round((1 - $produit->prix/$produit->prix_comparaison)*100) }}%</span>
                @endif
            </div>

            <!-- Image -->
            <div class="product-image-wrapper">
                @if($produit->image)
                    <img src="{{ asset('storage/'.$produit->image) }}" alt="{{ $produit->nom }}" class="product-image">
                @else
                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=400" alt="{{ $produit->nom }}" class="product-image">
                @endif

                <!-- Overlay actions -->
                <div class="product-overlay">
                    <button class="product-action" onclick="addToCart({{ $produit->id }})" title="Ajouter au panier">
                        <i class="fas fa-shopping-bag"></i>
                    </button>
                    <button class="product-action" onclick="addToWishlist({{ $produit->id }})" title="Ajouter aux favoris">
                        <i class="fas fa-heart"></i>
                    </button>
                    <a href="{{ route('produit.show', $produit->slug) }}" class="product-action" title="Voir détails">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            </div>

            <!-- Informations -->
            <div class="product-info">
                <div class="product-category">{{ $produit->categorie->nom ?? 'Accessoire' }}</div>
                <a href="{{ route('produit.show', $produit->slug) }}" class="product-name">
                    {{ $produit->nom }}
                </a>

                <!-- Note -->
                <div class="product-rating">
                    <div class="stars">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($produit->note_moyenne ?? 4.5))
                                <i class="fas fa-star"></i>
                            @else
                                <i class="far fa-star"></i>
                            @endif
                        @endfor
                    </div>
                    <span class="reviews-count">({{ rand(5, 50) }})</span>
                </div>

                <!-- Prix -->
                <div class="product-price">
                    <span class="current-price">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                    @if($produit->prix_comparaison && $produit->prix_comparaison > $produit->prix)
                        <span class="old-price">{{ number_format($produit->prix_comparaison, 0, ',', ' ') }} FCFA</span>
                    @endif
                </div>

                <!-- Stock -->
                <div class="product-stock">
                    @if($produit->stock > 10)
                        <span class="stock-indicator stock-high"></span>
                        <span>En stock</span>
                    @elseif($produit->stock > 0)
                        <span class="stock-indicator stock-medium"></span>
                        <span>Plus que {{ $produit->stock }}</span>
                    @else
                        <span class="stock-indicator stock-low"></span>
                        <span>Rupture</span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination élégante -->
    @if($produits->hasPages())
    <div class="pagination-wrapper" data-aos="fade-up">
        <nav aria-label="Navigation des pages">
            <ul class="pagination justify-content-center">
                {{-- Bouton Précédent --}}
                @if($produits->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link" aria-hidden="true">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $produits->previousPageUrl() }}" rel="prev" aria-label="Précédent">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                @endif

                {{-- Numéros de pages --}}
                @foreach($produits->getUrlRange(max(1, $produits->currentPage() - 2), min($produits->lastPage(), $produits->currentPage() + 2)) as $page => $url)
                    @if($page == $produits->currentPage())
                        <li class="page-item active" aria-current="page">
                            <span class="page-link">{{ $page }}</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach

                {{-- Bouton Suivant --}}
                @if($produits->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $produits->nextPageUrl() }}" rel="next" aria-label="Suivant">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link" aria-hidden="true">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    </li>
                @endif
            </ul>
        </nav>

        {{-- Info pagination --}}
        <div class="pagination-info text-center mt-3">
            <p class="text-muted small mb-0">
                Page <strong>{{ $produits->currentPage() }}</strong> sur <strong>{{ $produits->lastPage() }}</strong>
                · Affichage de <strong>{{ $produits->firstItem() ?? 0 }}</strong> à <strong>{{ $produits->lastItem() ?? 0 }}</strong>
                sur <strong>{{ $produits->total() }}</strong> produits
            </p>
        </div>
    </div>
    @endif

    @else
    <!-- État vide -->
    <div class="empty-state" data-aos="zoom-in">
        <i class="fas fa-box-open"></i>
        <h3>Aucun produit trouvé</h3>
        <p>Découvrez d'autres catégories ou revenez plus tard</p>
        <a href="{{ route('boutique') }}" class="btn btn-primary btn-lg px-5"
           style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 50px;">
            Voir tous les produits
        </a>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    let currentView = localStorage.getItem('productView') || 'grid';

    function toggleView(view) {
        const grid = document.getElementById('productsGrid');
        const buttons = document.querySelectorAll('.view-btn');

        if (!grid) return;

        currentView = view;
        localStorage.setItem('productView', view);

        if (view === 'list') {
            grid.classList.add('list-view');
            buttons[0]?.classList.remove('active');
            buttons[1]?.classList.add('active');
        } else {
            grid.classList.remove('list-view');
            buttons[0]?.classList.add('active');
            buttons[1]?.classList.remove('active');
        }
    }

    // Initialiser la vue
    document.addEventListener('DOMContentLoaded', function() {
        toggleView(currentView);
    });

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

    function addToWishlist(productId) {
        @auth
            const btn = event.currentTarget;
            const originalHtml = btn.innerHTML;

            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            btn.disabled = true;

            fetch('/compte/favoris/ajouter/' + productId, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('❤️ Ajouté aux favoris', 'success');
                    btn.innerHTML = '<i class="fas fa-heart" style="color: var(--rose);"></i>';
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

    function updateCartCount(count) {
        const badge = document.querySelector('.cart-badge');
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'flex' : 'none';
        }
    }

    // Ajouter les animations CSS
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
