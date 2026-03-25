@extends('front.layouts.front')

@section('title', 'Commande confirmée - Girly\'s Accessory')

@push('styles')
<style>
    :root {
        --rose: #ff6b9d;
        --mauve: #c06c9d;
        --dark: #2d1e2f;
        --soft-pink: #fff5f5;
        --soft-mauve: #f9e6f0;
        --shadow-sm: 0 5px 15px rgba(255,107,157,0.1);
        --shadow-md: 0 10px 25px rgba(255,107,157,0.15);
        --shadow-lg: 0 20px 40px rgba(255,107,157,0.2);
        --gradient-primary: linear-gradient(135deg, #ff6b9d, #c06c9d);
        --gradient-light: linear-gradient(135deg, #fff5f5, #ffe9e9);
    }

    /* ========================================
       ANIMATIONS
    ======================================== */
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes shine {
        0% { background-position: -100% 0; }
        100% { background-position: 200% 0; }
    }

    @keyframes confetti {
        0% { transform: translateY(-10vh) rotate(0deg); opacity: 1; }
        100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
    }

    /* ========================================
       CONFETTI DISCRET
    ======================================== */
    .confetti-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 9999;
        overflow: hidden;
    }

    .confetti {
        position: absolute;
        width: 8px;
        height: 8px;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        opacity: 0;
        animation: confetti 3s ease-out forwards;
        border-radius: 2px;
    }

    .confetti:nth-child(1) { left: 10%; animation-delay: 0s; background: #ff6b9d; }
    .confetti:nth-child(2) { left: 30%; animation-delay: 0.2s; background: #c06c9d; }
    .confetti:nth-child(3) { left: 50%; animation-delay: 0.4s; background: #ff9ecd; }
    .confetti:nth-child(4) { left: 70%; animation-delay: 0.6s; background: #ff6b9d; }
    .confetti:nth-child(5) { left: 90%; animation-delay: 0.8s; background: #c06c9d; }

    /* ========================================
       STRUCTURE PRINCIPALE
    ======================================== */
    body {
        background: linear-gradient(135deg, #fff9f9, #fff0f0);
        min-height: 100vh;
    }

    .confirmation-wrapper {
        min-height: calc(100vh - 200px);
        display: flex;
        align-items: center;
        padding: 40px 0;
    }

    /* ========================================
       EN-TÊTE DE CONFIRMATION
    ======================================== */
    .confirmation-header {
        background: linear-gradient(135deg, #fff5f5, #ffe9e9, #fff5f5);
        border-radius: 60px;
        padding: 50px 40px;
        text-align: center;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        animation: slideUp 0.8s ease-out;
        border: 1px solid rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(10px);
    }

    .confirmation-header::before {
        content: '✨';
        position: absolute;
        top: -30px;
        left: -30px;
        font-size: 150px;
        opacity: 0.1;
        transform: rotate(-15deg);
        color: var(--rose);
        animation: float 6s ease-in-out infinite;
    }

    .confirmation-header::after {
        content: '💕';
        position: absolute;
        bottom: -30px;
        right: -30px;
        font-size: 150px;
        opacity: 0.1;
        transform: rotate(15deg);
        color: var(--mauve);
        animation: float 8s ease-in-out infinite reverse;
    }

    .success-checkmark {
        width: 100px;
        height: 100px;
        margin: 0 auto 20px;
        position: relative;
        background: linear-gradient(135deg, #e8f5e8, #d4edda);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 15px 30px rgba(76, 175, 80, 0.2);
        animation: pulse 2s infinite;
    }

    .success-checkmark i {
        font-size: 3.5rem;
        color: #4caf50;
        filter: drop-shadow(0 5px 10px rgba(76, 175, 80, 0.3));
    }

    .confirmation-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 15px;
        position: relative;
        z-index: 2;
    }

    .confirmation-header h1 span {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }

    .confirmation-header .lead {
        font-size: 1.2rem;
        color: #666;
        margin-bottom: 20px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .order-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--rose);
        background: white;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 30px;
        border-radius: 60px;
        box-shadow: var(--shadow-md);
        border: 2px solid rgba(255,107,157,0.2);
        margin: 0 auto;
        backdrop-filter: blur(5px);
    }

    .email-notice {
        margin-top: 20px;
        padding: 10px 20px;
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(5px);
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: #666;
        font-size: 0.95rem;
        border: 1px solid rgba(255,107,157,0.2);
    }

    .email-notice i {
        color: var(--rose);
    }

    .email-notice strong {
        color: var(--dark);
    }

    /* ========================================
       CARTES D'INFORMATION
    ======================================== */
    .cards-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
    }

    .info-card {
        background: white;
        border-radius: 40px;
        padding: 30px;
        box-shadow: var(--shadow-md);
        border: 1px solid #ffe9e9;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        height: fit-content;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .card-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px dashed #ffe9e9;
    }

    .card-header i {
        width: 45px;
        height: 45px;
        background: var(--gradient-light);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--rose);
        font-size: 1.3rem;
        box-shadow: 0 8px 15px rgba(255,107,157,0.15);
    }

    .card-header h5 {
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
        color: var(--dark);
    }

    /* Liste des produits */
    .products-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
        max-height: 400px;
        overflow-y: auto;
        padding-right: 10px;
    }

    .products-list::-webkit-scrollbar {
        width: 6px;
    }

    .products-list::-webkit-scrollbar-track {
        background: #ffe9e9;
        border-radius: 10px;
    }

    .products-list::-webkit-scrollbar-thumb {
        background: var(--rose);
        border-radius: 10px;
    }

    .product-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 25px;
        transition: all 0.3s;
        border: 1px solid transparent;
    }

    .product-item:hover {
        background: white;
        border-color: #ffe9e9;
        transform: translateX(5px);
        box-shadow: var(--shadow-sm);
    }

    .product-image {
        width: 70px;
        height: 70px;
        border-radius: 20px;
        overflow: hidden;
        flex-shrink: 0;
        border: 3px solid white;
        box-shadow: 0 8px 15px rgba(255,107,157,0.2);
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-info {
        flex-grow: 1;
    }

    .product-info h6 {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 5px;
        color: var(--dark);
    }

    .product-variations {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
        margin-bottom: 3px;
    }

    .variation-badge {
        background: white;
        color: #666;
        padding: 2px 10px;
        border-radius: 30px;
        font-size: 0.7rem;
        border: 1px solid #ffe9e9;
    }

    .product-meta {
        display: flex;
        gap: 15px;
        font-size: 0.8rem;
        color: #999;
    }

    .product-price {
        font-weight: 700;
        color: var(--rose);
        font-size: 1.1rem;
        min-width: 100px;
        text-align: right;
    }

    /* Totaux */
    .totals-section {
        margin-top: 25px;
        padding-top: 25px;
        border-top: 2px solid #ffe9e9;
        background: linear-gradient(135deg, #fff5f5, #ffe9e9);
        border-radius: 30px;
        padding: 25px;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        color: #666;
    }

    .grand-total {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--rose);
        padding-top: 15px;
        margin-top: 10px;
        border-top: 2px solid rgba(255,107,157,0.3);
    }

    .grand-total span:first-child {
        color: var(--dark);
    }

    /* Adresse */
    .address-details {
        background: linear-gradient(135deg, #f8f9fa, #ffffff);
        border-radius: 25px;
        padding: 20px;
    }

    .address-line {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        color: #666;
        border-bottom: 1px dashed #ffe9e9;
    }

    .address-line:last-child {
        border-bottom: none;
    }

    .address-line i {
        width: 20px;
        color: var(--rose);
        font-size: 1rem;
    }

    /* Paiement */
    .payment-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 15px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .payment-badge.whatsapp {
        background: #25D36620;
        color: #25D366;
        border: 1px solid #25D366;
    }

    .payment-badge.orange {
        background: #ff6b9d20;
        color: #ff6b9d;
        border: 1px solid #ff6b9d;
    }

    .status-badge {
        padding: 5px 12px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .status-badge.paid {
        background: #4caf5020;
        color: #4caf50;
        border: 1px solid #4caf50;
    }

    .status-badge.pending {
        background: #ffc10720;
        color: #ffc107;
        border: 1px solid #ffc107;
    }

    /* ========================================
       BOUTONS D'ACTION
    ======================================== */
    .actions-section {
        display: flex;
        gap: 20px;
        justify-content: center;
        margin-top: 40px;
        margin-bottom: 20px;
    }

    .action-btn {
        padding: 15px 35px;
        border-radius: 60px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.4s;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }

    .action-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255,255,255,0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .action-btn:hover::before {
        width: 300px;
        height: 300px;
    }

    .action-btn-primary {
        background: var(--gradient-primary);
        color: white;
        box-shadow: 0 15px 30px rgba(255,107,157,0.3);
    }

    .action-btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 40px rgba(255,107,157,0.4);
    }

    .action-btn-outline {
        background: white;
        color: var(--rose);
        border: 2px solid var(--rose);
        box-shadow: 0 10px 20px rgba(255,107,157,0.1);
    }

    .action-btn-outline:hover {
        background: var(--gradient-primary);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(255,107,157,0.3);
        border-color: transparent;
    }

    /* ========================================
       RESPONSIVE DESIGN
    ======================================== */
    @media (max-width: 992px) {
        .cards-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .confirmation-header h1 {
            font-size: 2rem;
        }

        .confirmation-header {
            padding: 40px 25px;
        }
    }

    @media (max-width: 768px) {
        .confirmation-wrapper {
            padding: 20px 0;
        }

        .confirmation-header h1 {
            font-size: 1.8rem;
        }

        .order-number {
            font-size: 1.2rem;
            padding: 10px 20px;
        }

        .product-item {
            flex-wrap: wrap;
        }

        .product-image {
            width: 60px;
            height: 60px;
        }

        .product-price {
            width: 100%;
            text-align: left;
            margin-left: 85px;
        }

        .actions-section {
            flex-direction: column;
            gap: 15px;
        }

        .action-btn {
            width: 100%;
            justify-content: center;
        }

        .email-notice {
            flex-direction: column;
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        .confirmation-header h1 {
            font-size: 1.5rem;
        }

        .confirmation-header .lead {
            font-size: 1rem;
        }

        .order-number {
            font-size: 1rem;
            padding: 8px 15px;
        }

        .info-card {
            padding: 20px;
        }

        .card-header i {
            width: 35px;
            height: 35px;
            font-size: 1rem;
        }

        .card-header h5 {
            font-size: 1.1rem;
        }

        .product-meta {
            flex-direction: column;
            gap: 5px;
        }
    }

    /* Animation d'entrée */
    [data-aos] {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }

    [data-aos].aos-animate {
        opacity: 1;
        transform: translateY(0);
    }
</style>
@endpush

@section('content')
<!-- Confetti animation (discret) -->
<div class="confetti-container">
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
</div>

<div class="confirmation-wrapper">
    <div class="container">
        <!-- Message de confirmation -->
        <div class="confirmation-header" data-aos="fade-down">
            <div class="success-checkmark">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Merci pour votre <span>commande</span> !</h1>
            <p class="lead">Votre commande a bien été enregistrée et sera traitée dans les plus brefs délais</p>
            <div class="order-number">
                <i class="fas fa-hashtag"></i>
                {{ $commande->numero_commande }}
            </div>
            <div class="email-notice">
                <i class="fas fa-envelope"></i>
                <span>Un email de confirmation a été envoyé à <strong>{{ auth()->user()->email }}</strong></span>
            </div>
        </div>

        <!-- Cartes d'information -->
        <div class="cards-grid">
            <!-- Détails de la commande -->
            <div class="info-card" data-aos="fade-right">
                <div class="card-header">
                    <i class="fas fa-shopping-bag"></i>
                    <h5>Détails de votre commande</h5>
                </div>

                <div class="products-list">
                    @forelse($commande->articles as $article)
                    <div class="product-item">
                        <div class="product-image">
                            @if($article->variation && $article->variation->produit && $article->variation->produit->image)
                                <img src="{{ asset('storage/'.$article->variation->produit->image) }}" alt="">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center h-100">
                                    <i class="fas fa-gem" style="color: var(--rose); opacity: 0.5;"></i>
                                </div>
                            @endif
                        </div>

                        <div class="product-info">
                            <h6>{{ $article->variation->produit->nom ?? 'Produit' }}</h6>
                            @if($article->variation && $article->variation->valeursAttribut->count() > 0)
                                <div class="product-variations">
                                    @foreach($article->variation->valeursAttribut as $valeur)
                                        <span class="variation-badge">{{ $valeur->valeur }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <div class="product-meta">
                                <span>Quantité: {{ $article->quantite }}</span>
                                @if($article->variation && $article->variation->sku)
                                    <span>SKU: {{ $article->variation->sku }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="product-price">
                            {{ number_format($article->total_ligne, 0, ',', ' ') }} FCFA
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center py-4">Aucun article dans cette commande</p>
                    @endforelse
                </div>

                <div class="totals-section">
                    <div class="total-row">
                        <span>Sous-total</span>
                        <span>{{ number_format($commande->sous_total, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="total-row">
                        <span>Frais de livraison</span>
                        <span>{{ number_format($commande->frais_livraison, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="total-row grand-total">
                        <span>TOTAL</span>
                        <span>{{ number_format($commande->total, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>
            </div>

            <!-- Informations complémentaires -->
            <div class="d-flex flex-column gap-4">
                <!-- Adresse de livraison -->
                <div class="info-card" data-aos="fade-left">
                    <div class="card-header">
                        <i class="fas fa-map-marker-alt"></i>
                        <h5>Livraison</h5>
                    </div>

                    @if($commande->adresseLivraison)
                    <div class="address-details">
                        <div class="address-line">
                            <i class="fas fa-user"></i>
                            <span><strong>{{ $commande->adresseLivraison->prenom }} {{ $commande->adresseLivraison->nom }}</strong></span>
                        </div>
                        <div class="address-line">
                            <i class="fas fa-home"></i>
                            <span>{{ $commande->adresseLivraison->adresse_ligne1 }}</span>
                        </div>
                        @if($commande->adresseLivraison->adresse_ligne2)
                        <div class="address-line">
                            <i class="fas fa-location-dot"></i>
                            <span>{{ $commande->adresseLivraison->adresse_ligne2 }}</span>
                        </div>
                        @endif
                        <div class="address-line">
                            <i class="fas fa-map-pin"></i>
                            <span>{{ $commande->adresseLivraison->code_postal }} {{ $commande->adresseLivraison->ville }}</span>
                        </div>
                        <div class="address-line">
                            <i class="fas fa-globe"></i>
                            <span>{{ $commande->adresseLivraison->pays }}</span>
                        </div>
                        <div class="address-line">
                            <i class="fas fa-phone"></i>
                            <span>{{ $commande->adresseLivraison->telephone }}</span>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Paiement -->
                <div class="info-card" data-aos="fade-left" data-aos-delay="100">
                    <div class="card-header">
                        <i class="fas fa-credit-card"></i>
                        <h5>Paiement</h5>
                    </div>

                    @if($commande->paiements->count() > 0)
                    @php $paiement = $commande->paiements->first(); @endphp
                    <div class="address-details">
                        <div class="address-line">
                            <i class="fab fa-whatsapp" style="color: #25D366;"></i>
                            <span>Mode de paiement :</span>
                            <span class="payment-badge whatsapp ms-auto">{{ $paiement->methode }}</span>
                        </div>
                        <div class="address-line">
                            <i class="fas fa-clock"></i>
                            <span>Statut :</span>
                            <span class="status-badge {{ $commande->statut_paiement == 'payé' ? 'paid' : 'pending' }} ms-auto">
                                {{ ucfirst($commande->statut_paiement) }}
                            </span>
                        </div>
                        <div class="address-line">
                            <i class="fas fa-calendar"></i>
                            <span>Date :</span>
                            <span class="ms-auto">{{ $commande->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Suivi -->
                <div class="info-card" data-aos="fade-left" data-aos-delay="200">
                    <div class="card-header">
                        <i class="fas fa-truck"></i>
                        <h5>Suivi</h5>
                    </div>

                    <div class="text-center py-3">
                        <p class="text-muted small mb-3">
                            <i class="fas fa-info-circle me-2" style="color: var(--rose);"></i>
                            Suivez l'évolution de votre commande dans votre espace client
                        </p>
                        <a href="{{ route('client.commandes.show', $commande->id) }}"
                           class="btn btn-outline-primary w-100 rounded-pill py-3"
                           style="border-color: var(--rose); color: var(--rose); transition: all 0.3s;">
                            <i class="fas fa-truck me-2"></i>Suivre ma commande
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="actions-section" data-aos="fade-up">
            <a href="{{ route('accueil') }}" class="action-btn action-btn-outline">
                <i class="fas fa-home"></i>
                Retour à l'accueil
            </a>
            <a href="{{ route('boutique') }}" class="action-btn action-btn-primary">
                <i class="fas fa-shopping-bag"></i>
                Continuer mes achats
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Animation AOS personnalisée
    document.addEventListener('DOMContentLoaded', function() {
        const animatedElements = document.querySelectorAll('[data-aos]');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('aos-animate');
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        animatedElements.forEach(element => observer.observe(element));
    });
</script>
@endpush
@endsection
