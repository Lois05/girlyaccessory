@extends('front.layouts.front')

@section('title', 'Mon panier - Girly\'s Accessory')

@push('styles')
<style>
    /* ========================================
       VARIABLES ET ANIMATIONS
    ======================================== */
    :root {
        --rose: #ff6b9d;
        --mauve: #c06c9d;
        --dark: #2d1e2f;
        --transition-smooth: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        --shadow-sm: 0 5px 15px rgba(255,107,157,0.1);
        --shadow-md: 0 10px 25px rgba(255,107,157,0.15);
        --shadow-lg: 0 20px 40px rgba(255,107,157,0.2);
        --gradient-primary: linear-gradient(135deg, #ff6b9d, #c06c9d);
        --gradient-light: linear-gradient(135deg, #fff5f5, #ffe9e9);
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ========================================
       EN-TÊTE
    ======================================== */
    .cart-header-section {
        background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);
        border-radius: 60px;
        padding: 60px;
        margin-bottom: 50px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(255,107,157,0.15);
    }

    .cart-header-section::before {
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

    .cart-header-content {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 30px;
    }

    .cart-header-left {
        flex: 1;
    }

    .cart-header-left h1 {
        font-size: 3.5rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 10px;
        line-height: 1.2;
    }

    .cart-header-left h1 span {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .cart-header-left p {
        font-size: 1.2rem;
        color: #666;
    }

    .cart-stats {
        display: flex;
        gap: 20px;
        background: white;
        padding: 20px 30px;
        border-radius: 60px;
        box-shadow: 0 10px 30px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fff5f5, #ffe9e9);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--rose);
        font-size: 1.3rem;
    }

    .stat-info {
        display: flex;
        flex-direction: column;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        line-height: 1;
    }

    .stat-label {
        font-size: 0.8rem;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* ========================================
       TABLEAU DU PANIER
    ======================================== */
    .cart-table-wrapper {
        background: white;
        border-radius: 40px;
        padding: 30px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
        margin-bottom: 40px;
        animation: slideIn 0.6s ease-out;
    }

    .cart-item {
        display: flex;
        align-items: center;
        padding: 30px;
        border-bottom: 2px solid #ffe9e9;
        transition: var(--transition-smooth);
        background: white;
        border-radius: 30px;
        margin-bottom: 15px;
        box-shadow: 0 5px 15px rgba(255,107,157,0.05);
    }

    .cart-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(255,107,157,0.15);
        border-color: transparent;
    }

    .cart-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }

    /* Image produit */
    .item-image-wrapper {
        width: 120px;
        height: 120px;
        border-radius: 25px;
        overflow: hidden;
        margin-right: 25px;
        position: relative;
        border: 3px solid white;
        box-shadow: 0 10px 20px rgba(255,107,157,0.2);
        flex-shrink: 0;
    }

    .item-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .cart-item:hover .item-image {
        transform: scale(1.1);
    }

    .item-badge {
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(255,255,255,0.9);
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--rose);
        font-size: 0.8rem;
        backdrop-filter: blur(5px);
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    /* Détails produit */
    .item-details {
        flex: 2;
    }

    .item-category {
        color: var(--rose);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .item-name {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .item-name a {
        color: var(--dark);
        text-decoration: none;
        transition: color 0.3s;
    }

    .item-name a:hover {
        color: var(--rose);
    }

    .item-sku {
        color: #999;
        font-size: 0.8rem;
        margin-bottom: 10px;
    }

    .item-variations {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .variation-tag {
        background: #f8f9fa;
        color: #666;
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 0.8rem;
        border: 1px solid #ffe9e9;
    }

    /* Prix et quantité */
    .item-price-info {
        flex: 1;
        min-width: 150px;
    }

    .price-label {
        color: #999;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 3px;
    }

    .price-value {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--rose);
    }

    .quantity-wrapper {
        flex: 1;
        min-width: 150px;
    }

    .quantity-label {
        color: #999;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f8f9fa;
        padding: 5px;
        border-radius: 40px;
        border: 1px solid #ffe9e9;
    }

    .quantity-btn {
        width: 35px;
        height: 35px;
        border: none;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        color: var(--dark);
        box-shadow: 0 3px 8px rgba(0,0,0,0.05);
    }

    .quantity-btn:hover {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        transform: scale(1.1);
    }

    .quantity-input {
        width: 50px;
        text-align: center;
        border: none;
        background: transparent;
        font-weight: 600;
        color: var(--dark);
    }

    /* Total et suppression */
    .item-total-wrapper {
        flex: 1;
        min-width: 150px;
        text-align: right;
    }

    .total-label {
        color: #999;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 3px;
    }

    .total-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--dark);
    }

    .remove-item {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: white;
        border: 2px solid #ffe9e9;
        color: #999;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        margin-left: 15px;
        flex-shrink: 0;
    }

    .remove-item:hover {
        background: #ffe0e3;
        color: #dc3545;
        border-color: #dc3545;
        transform: rotate(90deg);
    }

    /* Actions du panier */
    .cart-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .clear-cart-btn {
        background: white;
        border: 2px solid #ffe9e9;
        color: #999;
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .clear-cart-btn:hover {
        background: #ffe0e3;
        color: #dc3545;
        border-color: #dc3545;
        transform: translateY(-3px);
    }

    .update-cart-btn {
        background: #f8f9fa;
        border: 2px solid #ffe9e9;
        color: #666;
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .update-cart-btn:hover {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        border-color: transparent;
        transform: translateY(-3px);
    }

    /* ========================================
       RÉCAPITULATIF AMÉLIORÉ
    ======================================== */
    .summary-card {
        background: white;
        border-radius: 40px;
        padding: 30px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
        position: sticky;
        top: 100px;
        transition: var(--transition-smooth);
    }

    .summary-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 60px rgba(255,107,157,0.15);
    }

    .summary-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 2px solid #ffe9e9;
    }

    .summary-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fff5f5, #ffe9e9);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--rose);
        font-size: 1.5rem;
    }

    .summary-header h3 {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
        color: var(--dark);
    }

    .summary-details {
        margin-bottom: 25px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px dashed #ffe9e9;
        flex-wrap: wrap;
        gap: 8px;
    }

    .summary-row:last-child {
        border-bottom: none;
    }

    .summary-label {
        color: #666;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        white-space: nowrap;
    }

    .summary-value {
        font-weight: 600;
        color: var(--dark);
        text-align: right;
        word-break: break-word;
        max-width: 55%;
        font-size: 1rem;
    }

    .summary-divider {
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--rose), var(--mauve), transparent);
        margin: 15px 0;
    }

    .summary-row.total {
        margin-top: 10px;
        padding-top: 15px;
        border-top: 2px solid #ffe9e9;
        border-bottom: none;
    }

    .total-label {
        font-weight: 700;
        color: var(--dark);
        font-size: 1.1rem;
        display: flex;
        align-items: center;
    }

    .total-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--rose);
        text-align: right;
        word-break: break-word;
        max-width: 60%;
        line-height: 1.2;
    }

    /* Code promo */
    .promo-section {
        background: #f8f9fa;
        border-radius: 30px;
        padding: 15px;
        margin-bottom: 25px;
        border: 1px solid #ffe9e9;
    }

    .promo-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        padding: 5px;
        color: #666;
        transition: color 0.3s;
    }

    .promo-header:hover {
        color: var(--rose);
    }

    .promo-toggle {
        transition: transform 0.3s;
    }

    .promo-toggle.rotated {
        transform: rotate(180deg);
    }

    .promo-content {
        margin-top: 15px;
        animation: slideDown 0.3s ease;
    }

    .promo-input-group {
        display: flex;
        gap: 10px;
    }

    .promo-input {
        flex: 1;
        padding: 12px 15px;
        border: 2px solid #ffe9e9;
        border-radius: 30px;
        font-size: 0.9rem;
        transition: all 0.3s;
    }

    .promo-input:focus {
        border-color: var(--rose);
        outline: none;
        box-shadow: 0 0 0 3px rgba(255,107,157,0.1);
    }

    .promo-btn {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        border: none;
        border-radius: 30px;
        padding: 12px 25px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        white-space: nowrap;
    }

    .promo-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(255,107,157,0.3);
    }

    /* Boutons d'action */
    .summary-actions {
        margin-bottom: 25px;
    }

    .checkout-btn {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        border: none;
        border-radius: 60px;
        padding: 16px;
        font-size: 1.1rem;
        font-weight: 700;
        width: 100%;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        position: relative;
        overflow: hidden;
        text-decoration: none;
    }

    .checkout-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s;
    }

    .checkout-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(255,107,157,0.4);
    }

    .checkout-btn:hover::before {
        left: 100%;
    }

    .continue-link {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: var(--rose);
        text-decoration: none;
        font-weight: 600;
        padding: 12px;
        border-radius: 60px;
        border: 2px solid var(--rose);
        transition: all 0.3s;
        width: 100%;
    }

    .continue-link:hover {
        background: var(--rose);
        color: white;
        transform: translateY(-3px);
    }

    /* Paiements sécurisés */
    .secure-payment {
        text-align: center;
        padding-top: 15px;
        border-top: 1px solid #ffe9e9;
    }

    .secure-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: #666;
        margin-bottom: 15px;
    }

    .secure-badge i {
        color: var(--rose);
        font-size: 1.2rem;
    }

    .payment-methods {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .payment-methods i {
        font-size: 2rem;
        transition: transform 0.3s;
        cursor: default;
    }

    .payment-methods i:hover {
        transform: translateY(-3px);
    }

    /* ========================================
       ÉTAT VIDE
    ======================================== */
    .empty-cart {
        text-align: center;
        padding: 100px 20px;
        background: white;
        border-radius: 60px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }

    .empty-cart-icon {
        font-size: 6rem;
        color: var(--rose);
        opacity: 0.3;
        margin-bottom: 30px;
        animation: float 3s infinite;
    }

    .empty-cart h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: var(--dark);
    }

    .empty-cart p {
        color: #666;
        font-size: 1.1rem;
        margin-bottom: 40px;
    }

    .empty-cart-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        padding: 18px 50px;
        border-radius: 60px;
        font-size: 1.2rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s;
    }

    .empty-cart-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(255,107,157,0.3);
    }

    /* ========================================
       RESPONSIVE
    ======================================== */
    @media (max-width: 1200px) {
        .cart-item {
            flex-wrap: wrap;
        }
    }

    @media (max-width: 992px) {
        .cart-header-left h1 {
            font-size: 2.5rem;
        }

        .cart-stats {
            flex-direction: column;
            width: 100%;
        }

        .item-image-wrapper {
            width: 100px;
            height: 100px;
        }

        .item-price-info,
        .quantity-wrapper,
        .item-total-wrapper {
            flex: auto;
            width: calc(50% - 30px);
        }
    }

    @media (max-width: 768px) {
        .cart-header-section {
            padding: 40px 30px;
        }

        .cart-header-left h1 {
            font-size: 2rem;
        }

        .cart-stats {
            padding: 15px;
        }

        .cart-item {
            flex-direction: column;
            align-items: flex-start;
            padding: 20px;
        }

        .item-image-wrapper {
            width: 100%;
            height: 200px;
            margin-right: 0;
            margin-bottom: 15px;
        }

        .item-details {
            width: 100%;
        }

        .item-price-info,
        .quantity-wrapper,
        .item-total-wrapper {
            width: 100%;
            text-align: left;
        }

        .quantity-controls {
            width: fit-content;
        }

        .remove-item {
            align-self: flex-end;
        }

        .cart-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .clear-cart-btn,
        .update-cart-btn {
            justify-content: center;
        }

        .promo-input-group {
            flex-direction: column;
        }

        .promo-btn {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .summary-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }

        .summary-value,
        .total-value {
            max-width: 100%;
            text-align: left;
        }

        .total-value {
            font-size: 1.3rem;
        }
    }
</style>
@endpush


@section('content')
<div class="container py-4">
    <!-- En-tête -->
    <div class="cart-header-section" data-aos="fade-down">
        <div class="cart-header-content">
            <div class="cart-header-left">
                <h1>Mon <span>panier</span></h1>
                <p>Les articles que vous avez sélectionnés</p>
            </div>
            <div class="cart-stats">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-number">{{ $count ?? 0 }}</span>
                        <span class="stat-label">Articles</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-number">{{ count($items ?? []) }}</span>
                        <span class="stat-label">Produits</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ CORRECTION ICI : utiliser $count au lieu de $panier['count'] --}}
    @if(($count ?? 0) > 0)
    <div class="row g-4">
        <!-- Liste des articles -->
        <div class="col-lg-8">
            <div class="cart-table-wrapper" data-aos="fade-right">
                @foreach($items as $itemId => $item)
                <div class="cart-item">
                    <!-- Image -->
                    <div class="item-image-wrapper">
                        @if(!empty($item['produit']->image))
                            <img src="{{ asset('storage/'.$item['produit']->image) }}"
                                 alt="{{ $item['produit']->nom }}"
                                 class="item-image">
                        @else
                            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=200"
                                 alt="Produit"
                                 class="item-image">
                        @endif
                        <span class="item-badge">
                            <i class="fas fa-check"></i>
                        </span>
                    </div>

                    <!-- Détails -->
                    <div class="item-details">
                        <div class="item-category">{{ $item['produit']->categorie->nom ?? 'Accessoire' }}</div>
                        <h4 class="item-name">
                            <a href="{{ route('produit.show', $item['produit']->slug ?? '') }}">
                                {{ $item['produit']->nom ?? 'Produit' }}
                            </a>
                        </h4>
                        <div class="item-sku">SKU: {{ $item['produit']->sku ?? '' }}</div>

                        @if(!empty($item['variation']) && $item['variation']->valeursAttribut->count() > 0)
                        <div class="item-variations">
                            @foreach($item['variation']->valeursAttribut as $valeur)
                                <span class="variation-tag">{{ $valeur->valeur }}</span>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    <!-- Prix unitaire -->
                    <div class="item-price-info">
                        <div class="price-label">Prix unitaire</div>
                        <div class="price-value">{{ number_format($item['prix_unitaire'] ?? 0, 0, ',', ' ') }} FCFA</div>
                    </div>

                    <!-- Quantité -->
                    <div class="quantity-wrapper">
                        <div class="quantity-label">Quantité</div>
                        <div class="quantity-controls">
                            <button type="button" class="quantity-btn" onclick="updateQuantity('{{ $itemId }}', -1)">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="text" class="quantity-input" id="qty-{{ $itemId }}"
                                   value="{{ $item['quantite'] ?? 1 }}" readonly>
                            <button type="button" class="quantity-btn" onclick="updateQuantity('{{ $itemId }}', 1)">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="item-total-wrapper">
                        <div class="total-label">Total</div>
                        <div class="total-value">
                            {{ number_format(($item['prix_unitaire'] ?? 0) * ($item['quantite'] ?? 1), 0, ',', ' ') }} FCFA
                        </div>
                    </div>

                    <!-- Supprimer -->
                    <form action="{{ route('panier.supprimer', $itemId) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="remove-item" title="Supprimer" onclick="return confirm('Supprimer cet article ?')">
                            <i class="fas fa-times"></i>
                        </button>
                    </form>
                </div>
                @endforeach

                <!-- Actions du panier -->
                <div class="cart-actions">
                    <form action="{{ route('panier.vider') }}" method="POST" style="display: inline;"
                          onsubmit="return confirm('⚠️ Êtes-vous sûr de vouloir vider votre panier ? Cette action est irréversible.')">
                        @csrf
                        <button type="submit" class="clear-cart-btn">
                            <i class="fas fa-trash-alt"></i>
                            Vider le panier
                        </button>
                    </form>

                    <a href="{{ route('boutique') }}" class="update-cart-btn">
                        <i class="fas fa-sync-alt"></i>
                        Continuer mes achats
                    </a>
                </div>
            </div>
        </div>

        <!-- Récapitulatif -->
        <div class="col-lg-4">
            <div class="summary-card" data-aos="fade-left">
                <div class="summary-header">
                    <div class="summary-icon">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <h3>Récapitulatif</h3>
                </div>

                <!-- Détails de la commande -->
               <div class="summary-details">
    <div class="summary-row">
        <span class="summary-label">Sous-total</span>
        <span class="summary-value">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
    </div>
    <div class="summary-row">
        <span class="summary-label">Livraison</span>
        <span class="summary-value">À calculer</span>
    </div>
    <!-- Supprimer la taxe -->
    <div class="summary-divider"></div>
    <div class="summary-row total">
        <span class="total-label">TOTAL</span>
        <span class="total-value">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
    </div>
</div>

                <!-- Code promo -->
                <div class="promo-section">
                    <!-- ... garde ton code promo ... -->
                </div>

              <div class="summary-actions">
    @auth
        <a href="{{ route('checkout.livraison') }}" class="checkout-btn">
            <i class="fas fa-lock me-2"></i>
            Passer la commande ({{ number_format($total ?? 0, 0, ',', ' ') }} FCFA)
        </a>
    @else
        <a href="{{ route('checkout.connexion') }}" class="checkout-btn">
            <i class="fas fa-sign-in-alt me-2"></i>
            Se connecter pour commander
        </a>
    @endauth

    <a href="{{ route('boutique') }}" class="continue-link">
        <i class="fas fa-arrow-left me-2"></i>
        Continuer mes achats
    </a>
</div>

                <!-- Paiements sécurisés -->
                <div class="secure-payment">
                    <!-- ... garde ton code ... -->
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Panier vide amélioré -->
<div class="empty-cart text-center py-5" data-aos="zoom-in">
    <div class="empty-cart-icon mb-4">
        <i class="fas fa-shopping-bag fa-4x" style="color: var(--rose); opacity: 0.5;"></i>
    </div>
    <h2 class="mb-3">Votre panier est vide</h2>
    <p class="text-muted mb-4">Ça ne vous ressemble pas ! Découvrez nos dernières pépites.</p>

    <!-- Suggestions de produits populaires (optionnel) -->
    @php
        $produitsSugg = \App\Models\Produit::where('est_active', true)
            ->inRandomOrder()
            ->limit(4)
            ->get();
    @endphp

    @if($produitsSugg->count() > 0)
        <h5 class="mb-3">Suggestions rien que pour vous</h5>
        <div class="row g-3 justify-content-center mb-4">
            @foreach($produitsSugg as $p)
            <div class="col-6 col-md-3">
                <a href="{{ route('produit.show', $p->slug) }}" class="text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-2 text-center">
                            @if($p->image)
                                <img src="{{ asset('storage/'.$p->image) }}" class="img-fluid rounded mb-2" style="max-height: 100px; object-fit: cover;">
                            @else
                                <i class="fas fa-image fa-3x text-muted"></i>
                            @endif
                            <h6 class="mt-2 mb-1 text-truncate">{{ $p->nom }}</h6>
                            <span class="text-rose fw-bold">{{ number_format($p->prix, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-center gap-3">
        <a href="{{ route('boutique') }}" class="btn btn-primary px-5 py-3 rounded-pill"
           style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none;">
            <i class="fas fa-store me-2"></i>Découvrir la boutique
        </a>
        <a href="{{ route('accueil') }}" class="btn btn-outline-secondary px-5 py-3 rounded-pill"
           style="border-color: var(--rose); color: var(--rose);">
            <i class="fas fa-home me-2"></i>Retour à l'accueil
        </a>
    </div>
</div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function togglePromo() {
        const content = document.getElementById('promoContent');
        const toggle = document.getElementById('promoToggle');

        if (content.style.display === 'none' || !content.style.display) {
            content.style.display = 'block';
            toggle.classList.add('rotated');
        } else {
            content.style.display = 'none';
            toggle.classList.remove('rotated');
        }
    }

    function updateQuantity(itemId, change) {
        const input = document.getElementById(`qty-${itemId}`);
        let newValue = parseInt(input.value) + change;

        if (newValue < 1) {
            if (confirm('Supprimer cet article du panier ?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/panier/supprimer/${itemId}`;

                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';

                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';

                form.appendChild(csrf);
                form.appendChild(method);
                document.body.appendChild(form);
                form.submit();
            }
            return;
        }

        fetch(`/panier/modifier/${itemId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ quantite: newValue })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            }
        });
    }
</script>
@endpush
