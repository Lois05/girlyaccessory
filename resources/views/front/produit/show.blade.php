@extends('front.layouts.front')

@section('title', $produit->nom . ' - Girly\'s Accessory')

@push('styles')
<style>
    /* ========================================
       VARIABLES ET ANIMATIONS
    ======================================== */
    :root {
        --card-hover-transform: translateY(-5px);
        --transition-smooth: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    @keyframes shimmer {
        0% { background-position: -1000px 0; }
        100% { background-position: 1000px 0; }
    }

    /* ========================================
       BREADCRUMB
    ======================================== */
    .breadcrumb-custom {
        background: white;
        padding: 15px 25px;
        border-radius: 50px;
        box-shadow: 0 10px 30px rgba(255,107,157,0.1);
        margin-bottom: 30px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .breadcrumb-custom a {
        color: var(--rose);
        text-decoration: none;
        transition: color 0.3s;
    }

    .breadcrumb-custom a:hover {
        color: var(--mauve);
    }

    .breadcrumb-custom i {
        color: #999;
        font-size: 0.8rem;
    }

    /* ========================================
       GALERIE
    ======================================== */
    .product-gallery {
        position: sticky;
        top: 100px;
        background: white;
        border-radius: 30px;
        padding: 20px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }

    .main-image-container {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 20px;
        cursor: zoom-in;
        background: #f8f9fa;
    }

    .main-image {
        width: 100%;
        height: 500px;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .main-image-container:hover .main-image {
        transform: scale(1.1);
    }

    .zoom-lens {
        position: absolute;
        width: 150px;
        height: 150px;
        border: 2px solid var(--rose);
        background: rgba(255,255,255,0.3);
        border-radius: 50%;
        pointer-events: none;
        display: none;
    }

    .main-image-container:hover .zoom-lens {
        display: block;
    }

    .zoom-result {
        position: absolute;
        top: 0;
        left: 100%;
        width: 400px;
        height: 400px;
        border: 2px solid var(--rose);
        border-radius: 10px;
        overflow: hidden;
        background: white;
        display: none;
        z-index: 1000;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }

    .main-image-container:hover .zoom-result {
        display: block;
    }

    .zoom-result img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .thumbnail-images {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }

    .thumbnail-item {
        border-radius: 15px;
        overflow: hidden;
        cursor: pointer;
        border: 3px solid transparent;
        transition: var(--transition-smooth);
        position: relative;
        aspect-ratio: 1;
    }

    .thumbnail-item::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255,107,157,0.2);
        opacity: 0;
        transition: opacity 0.3s;
    }

    .thumbnail-item:hover::after {
        opacity: 1;
    }

    .thumbnail-item.active {
        border-color: var(--rose);
        transform: scale(1.05);
    }

    .thumbnail-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* ========================================
       BADGES PRODUIT
    ======================================== */
    .product-badges {
        position: absolute;
        top: 20px;
        left: 20px;
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .badge-custom {
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        animation: pulse 2s infinite;
    }

    .badge-new {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
    }

    .badge-sale {
        background: #ff6b6b;
        color: white;
    }

    .badge-hot {
        background: #ffa502;
        color: white;
    }

    .badge-stock {
        position: absolute;
        top: 20px;
        right: 20px;
        background: white;
        color: var(--dark);
        padding: 8px 20px;
        border-radius: 30px;
        font-weight: 500;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    /* ========================================
       INFORMATIONS PRODUIT
    ======================================== */
    .product-info {
        padding-left: 40px;
        animation: fadeIn 0.8s ease-out;
    }

    .product-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 20px;
        color: var(--dark);
        line-height: 1.2;
    }

    .product-title span {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
        padding: 15px 0;
        border-top: 2px solid #ffe9e9;
        border-bottom: 2px solid #ffe9e9;
    }

    .stars {
        color: #ffc107;
        font-size: 1.2rem;
        letter-spacing: 2px;
    }

    .rating-count {
        color: #666;
        font-size: 0.95rem;
        cursor: pointer;
        transition: color 0.3s;
    }

    .rating-count:hover {
        color: var(--rose);
    }

    .product-price {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--rose);
        margin-bottom: 25px;
        display: flex;
        align-items: baseline;
        gap: 15px;
        flex-wrap: wrap;
    }

    .old-price {
        font-size: 1.5rem;
        color: #999;
        text-decoration: line-through;
    }

    .price-save {
        background: #e3fcef;
        color: #0b4b31;
        padding: 5px 15px;
        border-radius: 30px;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .product-description {
        color: #666;
        line-height: 1.8;
        margin-bottom: 30px;
        font-size: 1.1rem;
    }

    /* ========================================
       VARIATIONS (TAILLE, COULEUR)
    ======================================== */
    .variations-wrapper {
        margin-bottom: 30px;
    }

    .variation-section {
        margin-bottom: 25px;
    }

    .variation-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 15px;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .variation-title i {
        color: var(--rose);
    }

    .variation-options {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .variation-option {
        padding: 12px 25px;
        border: 2px solid #ffe9e9;
        border-radius: 40px;
        cursor: pointer;
        transition: var(--transition-smooth);
        font-weight: 500;
        background: white;
        position: relative;
        min-width: 60px;
        text-align: center;
    }

    .variation-option:hover {
        border-color: var(--rose);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(255,107,157,0.2);
    }

    .variation-option.active {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        border-color: transparent;
    }

    .variation-option.disabled {
        opacity: 0.5;
        cursor: not-allowed;
        background: #f8f9fa;
    }

    .color-option {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        padding: 0;
        border: 3px solid transparent;
    }

    .color-option.active {
        border-color: var(--rose);
        transform: scale(1.1);
    }

    .color-option .color-preview {
        width: 100%;
        height: 100%;
        border-radius: 50%;
    }

    /* ========================================
       QUANTITÉ
    ======================================== */
    .quantity-selector {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
        background: white;
        padding: 15px 25px;
        border-radius: 60px;
        border: 2px solid #ffe9e9;
        display: inline-flex;
    }

    .quantity-btn {
        width: 45px;
        height: 45px;
        border: 2px solid #ffe9e9;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition-smooth);
        font-size: 1.2rem;
        color: var(--dark);
    }

    .quantity-btn:hover:not(:disabled) {
        background: var(--rose);
        color: white;
        border-color: transparent;
        transform: scale(1.1);
    }

    .quantity-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .quantity-input {
        width: 70px;
        text-align: center;
        border: none;
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--dark);
    }

    .stock-info {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #666;
        font-size: 1rem;
    }

    .stock-indicator {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    .stock-high { background: #48bb78; }
    .stock-medium { background: #f6ad55; }
    .stock-low { background: #f56565; }

    /* ========================================
       ACTIONS
    ======================================== */
    .action-buttons {
        display: flex;
        gap: 15px;
        margin-bottom: 40px;
    }

    .add-to-cart {
        flex: 2;
        padding: 18px 30px;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        border: none;
        border-radius: 60px;
        font-size: 1.2rem;
        font-weight: 700;
        transition: var(--transition-smooth);
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .add-to-cart::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s;
    }

    .add-to-cart:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(255,107,157,0.4);
    }

    .add-to-cart:hover::before {
        left: 100%;
    }

    .add-to-wishlist {
        flex: 1;
        padding: 18px;
        background: white;
        color: var(--rose);
        border: 2px solid var(--rose);
        border-radius: 60px;
        font-size: 1.2rem;
        font-weight: 700;
        transition: var(--transition-smooth);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .add-to-wishlist:hover {
        background: var(--rose);
        color: white;
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(255,107,157,0.2);
    }

    .add-to-wishlist.active {
        background: var(--rose);
        color: white;
    }

    /* ========================================
       MÉTADONNÉES
    ======================================== */
    .product-meta {
        background: #f8f9fa;
        border-radius: 30px;
        padding: 25px;
    }

    .meta-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 20px;
    }

    .meta-item {
        text-align: center;
    }

    .meta-icon {
        width: 50px;
        height: 50px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        color: var(--rose);
        font-size: 1.2rem;
        box-shadow: 0 10px 20px rgba(255,107,157,0.1);
    }

    .meta-label {
        font-size: 0.85rem;
        color: #999;
        margin-bottom: 5px;
    }

    .meta-value {
        font-weight: 600;
        color: var(--dark);
    }

    .meta-divider {
        border-top: 2px dashed #ffe9e9;
        margin: 20px 0;
    }

    .meta-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    /* ========================================
       AVIS
    ======================================== */
    .avis-card {
        background: white;
        border-radius: 30px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(255,107,157,0.1);
        transition: var(--transition-smooth);
        border: 1px solid #ffe9e9;
        height: 100%;
    }

    .avis-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(255,107,157,0.2);
    }

    .reviews-section {
        background: white;
        border-radius: 40px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        margin-top: 50px;
    }

    .reviews-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    /* ========================================
       PRODUITS SIMILAIRES
    ======================================== */
    .similar-products-section {
        margin-top: 80px;
        padding: 60px 0;
        background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);
        border-radius: 60px 60px 0 0;
        position: relative;
        overflow: hidden;
    }

    .similar-products-section::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,107,157,0.1) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 20s infinite;
    }

    .section-header {
        text-align: center;
        margin-bottom: 50px;
        position: relative;
        z-index: 2;
    }

    .section-badge {
        display: inline-block;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 0.9rem;
        font-weight: 500;
        letter-spacing: 1px;
        margin-bottom: 15px;
        box-shadow: 0 10px 20px rgba(255,107,157,0.2);
        animation: pulse 2s infinite;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 10px;
    }

    .section-title span {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .section-description {
        color: #666;
        font-size: 1.1rem;
    }

    .similar-products-slider {
        position: relative;
        z-index: 2;
        padding: 0 40px;
    }

    .similar-swiper {
        padding: 20px 10px 60px;
    }

    .similar-product-card {
        background: white;
        border-radius: 30px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
        box-shadow: 0 15px 30px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
        height: 100%;
        margin: 10px 0;
    }

    .similar-product-card:hover {
        transform: translateY(-15px) scale(1.02);
        box-shadow: 0 30px 60px rgba(255,107,157,0.2);
        border-color: transparent;
    }

    .similar-product-card .product-badges {
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .similar-product-card .badge {
        padding: 5px 15px;
        border-radius: 25px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .similar-product-card .product-image-wrapper {
        position: relative;
        overflow: hidden;
        padding-top: 100%;
        background: #f8f9fa;
    }

    .similar-product-card .product-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s;
    }

    .similar-product-card:hover .product-image {
        transform: scale(1.1);
    }

    .product-actions {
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
        z-index: 5;
    }

    .similar-product-card:hover .product-actions {
        transform: translateY(0);
    }

    .action-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
        color: var(--dark);
        font-size: 1rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .action-btn:hover {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        transform: scale(1.1);
    }

    .similar-product-card .product-info {
        padding: 20px;
        text-align: center;
    }

    .similar-product-card .product-category {
        color: var(--rose);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .similar-product-card .product-name {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 10px;
        line-height: 1.4;
    }

    .similar-product-card .product-name a {
        color: var(--dark);
        text-decoration: none;
        transition: color 0.3s;
    }

    .similar-product-card .product-name a:hover {
        color: var(--rose);
    }

    .similar-product-card .product-price {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }

    .similar-product-card .current-price {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--rose);
    }

    .similar-product-card .old-price {
        font-size: 0.9rem;
        color: #999;
        text-decoration: line-through;
    }

    .quick-add {
        width: 100%;
        padding: 10px;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        border: none;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        opacity: 0;
        transform: translateY(10px);
    }

    .similar-product-card:hover .quick-add {
        opacity: 1;
        transform: translateY(0);
    }

    .quick-add:hover {
        transform: scale(1.02);
        box-shadow: 0 10px 20px rgba(255,107,157,0.3);
    }

    .swiper-button-prev.similar-prev,
    .swiper-button-next.similar-next {
        width: 45px;
        height: 45px;
        background: white;
        border-radius: 50%;
        box-shadow: 0 10px 20px rgba(255,107,157,0.2);
        color: var(--rose);
        transition: all 0.3s;
    }

    .swiper-button-prev.similar-prev::after,
    .swiper-button-next.similar-next::after {
        font-size: 1.2rem;
        font-weight: bold;
    }

    .swiper-button-prev.similar-prev:hover,
    .swiper-button-next.similar-next:hover {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        transform: scale(1.1);
    }

    .swiper-pagination.similar-pagination {
        bottom: 0 !important;
    }

    .swiper-pagination.similar-pagination .swiper-pagination-bullet {
        width: 10px;
        height: 10px;
        background: var(--rose);
        opacity: 0.3;
        transition: all 0.3s;
    }

    .swiper-pagination.similar-pagination .swiper-pagination-bullet-active {
        width: 25px;
        border-radius: 5px;
        opacity: 1;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
    }

    /* ========================================
       SKELETON LOADING
    ======================================== */
    .skeleton {
        background: linear-gradient(90deg, #f0f0f0 25%, #f8f8f8 50%, #f0f0f0 75%);
        background-size: 1000px 100%;
        animation: shimmer 2s infinite;
    }

    /* ========================================
       RESPONSIVE
    ======================================== */
    @media (max-width: 992px) {
        .product-gallery {
            position: static;
            margin-bottom: 40px;
        }

        .product-info {
            padding-left: 0;
        }

        .product-title {
            font-size: 2.5rem;
        }

        .reviews-header {
            flex-direction: column;
            gap: 20px;
        }

        .similar-products-slider {
            padding: 0 20px;
        }

        .swiper-button-prev.similar-prev,
        .swiper-button-next.similar-next {
            display: none;
        }
    }

    @media (max-width: 768px) {
        .action-buttons {
            flex-direction: column;
        }

        .meta-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .product-title {
            font-size: 2rem;
        }

        .quantity-selector {
            width: 100%;
            justify-content: space-between;
        }

        .section-title {
            font-size: 2rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <!-- Fil d'ariane -->
    <nav class="breadcrumb-custom" data-aos="fade-down">
        <a href="{{ route('accueil') }}">Accueil</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('boutique') }}">Boutique</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('categorie.show', $produit->categorie->slug) }}">{{ $produit->categorie->nom }}</a>
        <i class="fas fa-chevron-right"></i>
        <span class="text-muted">{{ Str::limit($produit->nom, 30) }}</span>
    </nav>

    <div class="row">
        <!-- Galerie -->
        <div class="col-lg-6" data-aos="fade-right">
            <div class="product-gallery">
                <!-- Badges -->
                <div class="product-badges">
                    @if($produit->created_at->diffInDays(now()) < 7)
                        <span class="badge-custom badge-new">Nouveau</span>
                    @endif
                    @if($produit->prix_comparaison && $produit->prix_comparaison > $produit->prix)
                        <span class="badge-custom badge-sale">-{{ round((1 - $produit->prix/$produit->prix_comparaison)*100) }}%</span>
                    @endif
                </div>

                <!-- Stock badge -->
                @if($produit->stock > 0)
                    <div class="badge-stock">
                        <i class="fas fa-check-circle" style="color: #48bb78;"></i>
                        En stock ({{ $produit->stock }})
                    </div>
                @else
                    <div class="badge-stock" style="color: #f56565;">
                        <i class="fas fa-times-circle"></i>
                        Rupture de stock
                    </div>
                @endif

                <!-- Image principale avec zoom -->
                <div class="main-image-container" id="mainImageContainer">
                    @if($produit->image)
                        <img src="{{ asset('storage/'.$produit->image) }}"
                             alt="{{ $produit->nom }}"
                             class="main-image"
                             id="main-product-image">
                    @else
                        <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=600"
                             alt="Produit"
                             class="main-image"
                             id="main-product-image">
                    @endif

                    <!-- Loupe de zoom -->
                    <div class="zoom-lens" id="zoomLens"></div>

                    <!-- Résultat du zoom -->
                    <div class="zoom-result" id="zoomResult">
                        <img src="{{ asset('storage/'.$produit->image) }}" alt="" id="zoomResultImage">
                    </div>
                </div>

                <!-- Miniatures -->
                @if($produit->images->count() > 0 || $produit->image)
                <div class="thumbnail-images">
                    <div class="thumbnail-item active" onclick="changeImage('{{ asset('storage/'.$produit->image) }}', this)">
                        <img src="{{ asset('storage/'.$produit->image) }}" alt="">
                    </div>
                    @foreach($produit->images as $image)
                    <div class="thumbnail-item" onclick="changeImage('{{ asset('storage/'.$image->chemin) }}', this)">
                        <img src="{{ asset('storage/'.$image->chemin) }}" alt="">
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        <!-- Infos produit -->
        <div class="col-lg-6">
            <div class="product-info">
                <h1 class="product-title">
                    {{ $produit->nom }}
                    <span>✨</span>
                </h1>

                <!-- Rating -->
                <div class="product-rating">
                    <div class="stars">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($noteMoyenne))
                                <i class="fas fa-star"></i>
                            @else
                                <i class="far fa-star"></i>
                            @endif
                        @endfor
                    </div>
                    <span class="rating-count" onclick="document.getElementById('reviews-section').scrollIntoView({behavior: 'smooth'})">
                        {{ $avis->count() }} avis clients
                    </span>
                </div>

                <!-- Prix -->
                <div class="product-price">
                    <span id="current-price">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                    @if($produit->prix_comparaison && $produit->prix_comparaison > $produit->prix)
                        <span class="old-price">{{ number_format($produit->prix_comparaison, 0, ',', ' ') }} FCFA</span>
                        @php
                            $save = $produit->prix_comparaison - $produit->prix;
                        @endphp
                        <span class="price-save">Économisez {{ number_format($save, 0, ',', ' ') }} FCFA</span>
                    @endif
                </div>

                <!-- Description -->
                <div class="product-description">
                    {{ $produit->description }}
                </div>

                <!-- Variations (Taille, Couleur, etc.) -->
                @if($produit->variations->count() > 0)
                <div class="variations-wrapper">
                    @php
                        $groupedVariations = [];
                        foreach($produit->variations as $variation) {
                            foreach($variation->valeursAttribut as $valeur) {
                                $attributNom = $valeur->attribut->nom;
                                if (!isset($groupedVariations[$attributNom])) {
                                    $groupedVariations[$attributNom] = [];
                                }
                                $groupedVariations[$attributNom][] = [
                                    'id' => $variation->id,
                                    'valeur' => $valeur->valeur,
                                    'code_couleur' => $valeur->code_couleur,
                                    'stock' => $variation->stock,
                                    'prix' => $variation->prix
                                ];
                            }
                        }
                    @endphp

                    @foreach($groupedVariations as $attribut => $valeurs)
                        @if($attribut == 'Couleur' || $attribut == 'couleur')
                        <div class="variation-section">
                            <h4 class="variation-title">
                                <i class="fas fa-palette"></i>
                                {{ $attribut }}
                            </h4>
                            <div class="variation-options">
                                @foreach($valeurs as $index => $valeur)
                                <div class="variation-option color-option {{ $valeur['stock'] <= 0 ? 'disabled' : '' }} {{ $index === 0 ? 'active' : '' }}"
                                     data-variation-id="{{ $valeur['id'] }}"
                                     data-prix="{{ $valeur['prix'] ?? $produit->prix }}"
                                     data-stock="{{ $valeur['stock'] }}"
                                     onclick="selectVariation(this, '{{ $attribut }}', '{{ $valeur['valeur'] }}')">
                                    <div class="color-preview" style="background-color: {{ $valeur['code_couleur'] ?? '#ff6b9d' }};"></div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @else
                        <div class="variation-section">
                            <h4 class="variation-title">
                                <i class="fas fa-ruler"></i>
                                {{ $attribut }}
                            </h4>
                            <div class="variation-options">
                                @foreach($valeurs as $index => $valeur)
                                <div class="variation-option {{ $valeur['stock'] <= 0 ? 'disabled' : '' }} {{ $index === 0 ? 'active' : '' }}"
                                     data-variation-id="{{ $valeur['id'] }}"
                                     data-prix="{{ $valeur['prix'] ?? $produit->prix }}"
                                     data-stock="{{ $valeur['stock'] }}"
                                     onclick="selectVariation(this, '{{ $attribut }}', '{{ $valeur['valeur'] }}')">
                                    {{ $valeur['valeur'] }}
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
                @endif

                <!-- Quantité -->
                <div class="quantity-selector">
                    <span class="variation-title">
                        <i class="fas fa-sort-amount-up"></i>
                        Quantité
                    </span>
                    <div class="d-flex align-items-center gap-2">
                        <button class="quantity-btn" onclick="updateQuantity(-1)" {{ $produit->stock <= 0 ? 'disabled' : '' }}>
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" class="quantity-input" id="quantity" value="1" min="1" max="{{ $produit->stock }}" readonly>
                        <button class="quantity-btn" onclick="updateQuantity(1)" {{ $produit->stock <= 0 ? 'disabled' : '' }}>
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>

                    <!-- Stock info -->
                    <div class="stock-info" id="stock-info">
                        @if($produit->stock > 10)
                            <span class="stock-indicator stock-high"></span>
                            <span>En stock ({{ $produit->stock }} disponibles)</span>
                        @elseif($produit->stock > 0)
                            <span class="stock-indicator stock-medium"></span>
                            <span>Plus que {{ $produit->stock }} en stock</span>
                        @else
                            <span class="stock-indicator stock-low"></span>
                            <span>Rupture de stock</span>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="action-buttons">
                    <button class="add-to-cart" onclick="addToCart()" {{ $produit->stock <= 0 ? 'disabled' : '' }}>
                        <i class="fas fa-shopping-bag me-2"></i>
                        @if($produit->stock > 0)
                            Ajouter au panier
                        @else
                            Indisponible
                        @endif
                    </button>
                    <button class="add-to-wishlist {{ auth()->check() && auth()->user()->favoris->contains('produit_id', $produit->id) ? 'active' : '' }}"
                            onclick="toggleWishlist({{ $produit->id }})">
                        <i class="fas fa-heart"></i>
                    </button>
                </div>

                <!-- Métadonnées -->
                <div class="product-meta">
                    <div class="meta-grid">
                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-tag"></i>
                            </div>
                            <div class="meta-label">SKU</div>
                            <div class="meta-value">{{ $produit->sku }}</div>
                        </div>

                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-folder"></i>
                            </div>
                            <div class="meta-label">Catégorie</div>
                            <div class="meta-value">
                                <a href="{{ route('categorie.show', $produit->categorie->slug) }}" style="color: var(--rose);">
                                    {{ $produit->categorie->nom }}
                                </a>
                            </div>
                        </div>

                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="meta-label">Ajouté le</div>
                            <div class="meta-value">{{ $produit->created_at->format('d/m/Y') }}</div>
                        </div>
                    </div>

                    <div class="meta-divider"></div>

                    <div class="meta-row">
                        <span>Paiement sécurisé</span>
                        <span>
                            <i class="fab fa-cc-visa"></i>
                            <i class="fab fa-cc-mastercard"></i>
                            <i class="fas fa-mobile-alt"></i>
                        </span>
                    </div>

                    <div class="meta-row">
                        <span>Livraison</span>
                        <span>24h - 48h</span>
                    </div>

                    <div class="meta-row">
                        <span>Retours</span>
                        <span>30 jours gratuits</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Avis clients -->
    <!-- Au lieu du lien -->
<button class="btn btn-outline-primary rounded-pill px-4" id="openAvisModalBtn"
        style="border-color: var(--rose); color: var(--rose);">
    <i class="fas fa-pen me-2"></i>Écrire un avis
</button>

<!-- Modal -->
<div class="modal fade" id="avisModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Donner mon avis</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="avisForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Votre note</label>
                        <div class="rating-input d-flex gap-2 mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="far fa-star fs-3" data-value="{{ $i }}" style="cursor: pointer; color: #ffc107;"></i>
                            @endfor
                            <input type="hidden" name="note" id="note" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Titre (optionnel)</label>
                        <input type="text" name="titre" class="form-control" maxlength="255">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Votre commentaire <span class="text-danger">*</span></label>
                        <textarea name="commentaire" rows="4" class="form-control" required minlength="10" maxlength="1000"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary" id="submitAvisBtn">Envoyer</button>
                </div>
            </form>
        </div>
    </div>
</div>

        <!-- Moyenne des notes -->
        <div class="text-center mb-5">
            <div class="display-1 fw-bold" style="color: var(--rose);">{{ number_format($noteMoyenne, 1) }}</div>
            <div class="stars fs-3 mb-2">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= round($noteMoyenne))
                        <i class="fas fa-star"></i>
                    @else
                        <i class="far fa-star"></i>
                    @endif
                @endfor
            </div>
            <p class="text-muted">{{ $avis->count() }} avis clients</p>
        </div>

        <!-- Liste des avis -->
        <div class="row g-4">
            @foreach($avis as $avi)
            <div class="col-md-6">
                <div class="avis-card">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        @php
                            $user = $avi->utilisateur;
                            $initiales = $user ? (substr($user->prenom ?? 'C', 0, 1) . substr($user->nom ?? 'L', 0, 1)) : 'CL';
                        @endphp

                        @if($user && $user->photo)
                            <img src="{{ asset('storage/'.$user->photo) }}" alt="" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                        @else
                            <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--rose), var(--mauve)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                {{ $initiales }}
                            </div>
                        @endif

                        <div>
                            <strong>{{ $user->prenom ?? 'Client' }} {{ $user->nom ?? '' }}</strong>
                            <div class="text-warning small">
                                @for($j = 1; $j <= 5; $j++)
                                    @if($j <= $avi->note)
                                        <i class="fas fa-star"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                        <small class="text-muted ms-auto">{{ $avi->created_at->format('d/m/Y') }}</small>
                    </div>

                    @if($avi->titre)
                        <h6 class="fw-bold mb-2">{{ $avi->titre }}</h6>
                    @endif

                    <p class="text-muted mb-0">{{ $avi->commentaire }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </section>
   

    <!-- Produits similaires -->
    @if($similaires->count() > 0)
    <section class="similar-products-section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <span class="section-badge">Complétez votre look</span>
                <h2 class="section-title">Vous aimerez <span>aussi</span></h2>
                <p class="section-description">Découvrez des articles qui pourraient vous plaire</p>
            </div>

            <div class="similar-products-slider" data-aos="fade-up" data-aos-delay="100">
                <div class="swiper similar-swiper">
                    <div class="swiper-wrapper">
                        @foreach($similaires as $produit)
                        <div class="swiper-slide">
                            <div class="similar-product-card">
                                <!-- Badges -->
                                <div class="product-badges">
                                    @if($produit->created_at->diffInDays(now()) < 7)
                                        <span class="badge badge-new">Nouveau</span>
                                    @endif
                                    @if($produit->prix_comparaison && $produit->prix_comparaison > $produit->prix)
                                        <span class="badge badge-sale">-{{ round((1 - $produit->prix/$produit->prix_comparaison)*100) }}%</span>
                                    @endif
                                </div>

                                <!-- Image avec effet -->
                                <div class="product-image-wrapper">
                                    <a href="{{ route('produit.show', $produit->slug) }}">
                                        @if($produit->image)
                                            <img src="{{ asset('storage/'.$produit->image) }}"
                                                 alt="{{ $produit->nom }}"
                                                 class="product-image"
                                                 loading="lazy">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=400"
                                                 alt="{{ $produit->nom }}"
                                                 class="product-image"
                                                 loading="lazy">
                                        @endif
                                    </a>

                                    <!-- Overlay actions -->
                                    <div class="product-actions">
                                        <button class="action-btn" onclick="addToCart({{ $produit->id }})" title="Ajouter au panier">
                                            <i class="fas fa-shopping-bag"></i>
                                        </button>
                                        <button class="action-btn" onclick="addToWishlist({{ $produit->id }})" title="Ajouter aux favoris">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                        <a href="{{ route('produit.show', $produit->slug) }}" class="action-btn" title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>

                                <!-- Informations produit -->
                                <div class="product-info">
                                    <div class="product-category">{{ $produit->categorie->nom ?? 'Accessoire' }}</div>
                                    <h3 class="product-name">
                                        <a href="{{ route('produit.show', $produit->slug) }}">{{ Str::limit($produit->nom, 40) }}</a>
                                    </h3>

                                    <!-- Prix -->
                                    <div class="product-price">
                                        <span class="current-price">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                                        @if($produit->prix_comparaison && $produit->prix_comparaison > $produit->prix)
                                            <span class="old-price">{{ number_format($produit->prix_comparaison, 0, ',', ' ') }} FCFA</span>
                                        @endif
                                    </div>

                                    <!-- Bouton rapide -->
                                    <button class="quick-add" onclick="addToCart({{ $produit->id }})">
                                        <i class="fas fa-plus me-2"></i>Ajouter
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Navigation -->
                    <div class="swiper-button-prev similar-prev"></div>
                    <div class="swiper-button-next similar-next"></div>

                    <!-- Pagination -->
                    <div class="swiper-pagination similar-pagination"></div>
                </div>
            </div>
        </div>
    </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Variables globales
    const csrfToken = '{{ csrf_token() }}';
    const isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
    let selectedVariationId = null;
    let currentPrice = {{ $produit->prix }};
    let currentStock = {{ $produit->stock }};

    // ========================================
    // ZOOM SUR L'IMAGE
    // ========================================
    const container = document.getElementById('mainImageContainer');
    if (container) {
        const lens = document.getElementById('zoomLens');
        const result = document.getElementById('zoomResult');
        const resultImage = document.getElementById('zoomResultImage');

        container.addEventListener('mousemove', function(e) {
            const rect = container.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const lensSize = 150;
            const lensX = x - lensSize/2;
            const lensY = y - lensSize/2;

            lens.style.left = Math.max(0, Math.min(rect.width - lensSize, lensX)) + 'px';
            lens.style.top = Math.max(0, Math.min(rect.height - lensSize, lensY)) + 'px';

            const zoomRatio = 2;
            if (resultImage) {
                resultImage.style.width = (rect.width * zoomRatio) + 'px';
                resultImage.style.height = (rect.height * zoomRatio) + 'px';
                resultImage.style.left = -(lensX * zoomRatio) + 'px';
                resultImage.style.top = -(lensY * zoomRatio) + 'px';
            }
        });
    }

    // ========================================
    // CHANGEMENT D'IMAGE
    // ========================================
    function changeImage(src, element) {
        const mainImage = document.getElementById('main-product-image');
        if (mainImage) mainImage.src = src;

        const zoomResultImage = document.getElementById('zoomResultImage');
        if (zoomResultImage) zoomResultImage.src = src;

        document.querySelectorAll('.thumbnail-item').forEach(item => {
            item.classList.remove('active');
        });
        if (element) element.classList.add('active');
    }

    // ========================================
    // VARIATIONS (TAILLE, COULEUR)
    // ========================================
    function selectVariation(element, attribut, valeur) {
        // Désactiver toutes les options actives
        document.querySelectorAll('.variation-option').forEach(opt => {
            opt.classList.remove('active');
        });

        // Activer l'option sélectionnée
        element.classList.add('active');

        // Récupérer les données de la variation
        selectedVariationId = element.dataset.variationId;
        const variationPrice = parseFloat(element.dataset.prix);
        const variationStock = parseInt(element.dataset.stock);

        // Mettre à jour le prix si différent
        if (variationPrice && variationPrice !== currentPrice) {
            currentPrice = variationPrice;
            document.getElementById('current-price').textContent = new Intl.NumberFormat('fr-FR').format(currentPrice) + ' FCFA';
        }

        // Mettre à jour le stock
        if (variationStock !== undefined) {
            currentStock = variationStock;
            updateStockInfo(variationStock);
        }

        // Mettre à jour la quantité max
        const quantityInput = document.getElementById('quantity');
        if (quantityInput) {
            quantityInput.max = currentStock;
            if (parseInt(quantityInput.value) > currentStock) {
                quantityInput.value = currentStock;
            }
        }
    }

    // ========================================
    // MISE À JOUR DES INFOS DE STOCK
    // ========================================
    function updateStockInfo(stock) {
        const stockInfo = document.getElementById('stock-info');
        if (!stockInfo) return;

        let html = '';
        if (stock > 10) {
            html = `
                <span class="stock-indicator stock-high"></span>
                <span>En stock (${stock} disponibles)</span>
            `;
        } else if (stock > 0) {
            html = `
                <span class="stock-indicator stock-medium"></span>
                <span>Plus que ${stock} en stock</span>
            `;
        } else {
            html = `
                <span class="stock-indicator stock-low"></span>
                <span>Rupture de stock</span>
            `;
        }
        stockInfo.innerHTML = html;
    }

    // ========================================
    // QUANTITÉ
    // ========================================
    function updateQuantity(change) {
        const input = document.getElementById('quantity');
        if (!input) return;

        let value = parseInt(input.value) + change;
        const min = 1;
        const max = currentStock;

        if (value < min) value = min;
        if (value > max) value = max;

        input.value = value;
    }

    // ========================================
    // AJOUTER AU PANIER
    // ========================================
    function addToCart() {
    const quantity = document.getElementById('quantity')?.value || 1;
    const productId = selectedVariationId || {{ $produit->id }};

    @auth
        const btn = document.querySelector('.add-to-cart');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ajout...';
        btn.disabled = true;

        fetch('/panier/ajouter/' + productId, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                quantite: parseInt(quantity),
                variation_id: selectedVariationId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('✅ Produit ajouté au panier', 'success');
                updateCartCount(data.count);
            } else {
                showNotification(data.message || '❌ Erreur lors de l\'ajout', 'danger');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showNotification('❌ Erreur lors de l\'ajout au panier', 'danger');
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    @else
        window.location.href = '{{ route("login") }}';
    @endauth
}

    // ========================================
    // WISHLIST
    // ========================================
    function toggleWishlist(productId) {
        if (!isAuthenticated) {
            window.location.href = '{{ route("login") }}';
            return;
        }

        const button = event.currentTarget;
        const isActive = button.classList.contains('active');
        const url = isActive
            ? '/compte/favoris/supprimer/' + productId
            : '/compte/favoris/ajouter/' + productId;

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                button.classList.toggle('active');
                showNotification(
                    isActive ? 'Retiré des favoris' : 'Ajouté aux favoris',
                    'success'
                );
            } else {
                showNotification(data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showNotification('Erreur lors de l\'opération', 'danger');
        });
    }

    // ========================================
    // NOTIFICATION
    // ========================================
    function showNotification(message, type) {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} position-fixed top-0 end-0 m-3`;
        toast.style.zIndex = '9999';
        toast.style.minWidth = '250px';
        toast.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
        toast.style.borderRadius = '10px';
        toast.style.animation = 'fadeIn 0.3s';
        toast.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
                ${message}
            </div>
        `;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'fadeOut 0.3s';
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
        const badge = document.querySelector('.cart-badge');
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'flex' : 'none';
        }
    }


    // Gestion du modal
const avisBtn = document.getElementById('openAvisModalBtn');
const modal = new bootstrap.Modal(document.getElementById('avisModal'));

if (avisBtn) {
    avisBtn.addEventListener('click', function(e) {
        e.preventDefault();
        // Vérifier si l'utilisateur peut donner un avis
        fetch('{{ route("produit.can-review", $produit->id) }}')
            .then(response => response.json())
            .then(data => {
                if (data.can_review) {
                    modal.show();
                } else {
                    alert(data.message || 'Vous ne pouvez pas donner d\'avis sur ce produit.');
                }
            });
    });
}

// Gestion des étoiles
const ratingStars = document.querySelectorAll('.rating-input i');
const noteInput = document.getElementById('note');
ratingStars.forEach(star => {
    star.addEventListener('click', function() {
        const value = this.dataset.value;
        noteInput.value = value;
        ratingStars.forEach((s, i) => {
            if (i < value) {
                s.classList.remove('far');
                s.classList.add('fas');
            } else {
                s.classList.remove('fas');
                s.classList.add('far');
            }
        });
    });
});

// Soumission AJAX
const avisForm = document.getElementById('avisForm');
avisForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const submitBtn = document.getElementById('submitAvisBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Envoi...';

    fetch('{{ route("client.avis.store", $produit->id) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            note: noteInput.value,
            titre: document.querySelector('input[name="titre"]').value,
            commentaire: document.querySelector('textarea[name="commentaire"]').value
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            modal.hide();
            alert('Merci ! Votre avis sera visible après modération.');
            location.reload(); // pour voir l'avis après approbation (facultatif)
        } else {
            alert(data.message || 'Une erreur est survenue.');
        }
    })
    .catch(error => {
        console.error(error);
        alert('Erreur lors de l\'envoi');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Envoyer';
    });
});

    // ========================================
    // INITIALISATION DU SLIDER
    // ========================================
    new Swiper('.similar-swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.similar-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.similar-next',
            prevEl: '.similar-prev',
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
            1024: {
                slidesPerView: 4,
                spaceBetween: 30,
            },
        },
    });

    // Styles pour les animations
    const style = document.createElement('style');
    style.innerHTML = `
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeOut {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(-20px); }
        }
    `;
    document.head.appendChild(style);
</script>
@endpush
