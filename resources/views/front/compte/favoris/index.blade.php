@extends('front.layouts.client')

@section('title', 'Mes favoris - Girly\'s Accessory')

@push('styles')
<style>
    /* ========================================
       VARIABLES ET ANIMATIONS
    ======================================== */
    :root {
        --transition-smooth: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    @keyframes heartBeat {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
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

    /* ========================================
       EN-TÊTE
    ======================================== */
    .page-header {
        background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);
        border-radius: 40px;
        padding: 40px;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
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

    .page-header-content {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark);
    }

    .page-title span {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .favorite-count-badge {
        background: white;
        padding: 10px 25px;
        border-radius: 50px;
        font-size: 1rem;
        box-shadow: 0 10px 20px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }

    .favorite-count-badge i {
        color: #ff6b6b;
        margin-right: 8px;
    }

    .favorite-count-badge strong {
        color: var(--rose);
        font-size: 1.3rem;
        margin: 0 5px;
    }

    /* ========================================
       GRILLE DES FAVORIS
    ======================================== */
    .favorites-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        margin-bottom: 40px;
    }

    .favorite-card {
        background: white;
        border-radius: 30px;
        overflow: hidden;
        transition: var(--transition-smooth);
        box-shadow: 0 10px 30px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
        position: relative;
        animation: fadeInUp 0.5s ease-out forwards;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .favorite-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 60px rgba(255,107,157,0.2);
        border-color: transparent;
    }

    /* Image */
    .favorite-image-wrapper {
        position: relative;
        overflow: hidden;
        padding-top: 100%;
        background: #f8f9fa;
    }

    .favorite-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s;
    }

    .favorite-card:hover .favorite-image {
        transform: scale(1.1);
    }

    /* Badge favori */
    .favorite-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(255,255,255,0.9);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ff6b6b;
        font-size: 1.2rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        backdrop-filter: blur(5px);
        z-index: 2;
        cursor: pointer;
        transition: all 0.3s;
    }

    .favorite-badge:hover {
        transform: scale(1.1);
        background: #ff6b6b;
        color: white;
        animation: heartBeat 0.5s;
    }

    /* Catégorie */
    .favorite-category {
        position: absolute;
        top: 15px;
        left: 15px;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        padding: 5px 15px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        z-index: 2;
        box-shadow: 0 5px 10px rgba(255,107,157,0.3);
    }

    /* Overlay actions */
    .favorite-overlay {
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

    .favorite-card:hover .favorite-overlay {
        transform: translateY(0);
    }

    .favorite-action {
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

    .favorite-action:hover {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        transform: scale(1.1);
    }

    .favorite-action.remove:hover {
        background: #ff6b6b;
    }

    /* Informations */
    .favorite-info {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .favorite-category-text {
        color: var(--rose);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .favorite-name {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 10px;
        line-height: 1.4;
        color: var(--dark);
        text-decoration: none;
        transition: color 0.3s;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .favorite-name:hover {
        color: var(--rose);
    }

    .favorite-price {
        display: flex;
        align-items: baseline;
        gap: 8px;
        margin-top: auto;
    }

    .current-price {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--rose);
    }

    .old-price {
        font-size: 0.9rem;
        color: #999;
        text-decoration: line-through;
    }

    /* Stock */
    .favorite-stock {
        margin-top: 10px;
        font-size: 0.8rem;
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

    /* ========================================
       PAGINATION
    ======================================== */
    .pagination-wrapper {
        margin-top: 40px;
        background: white;
        border-radius: 30px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 10px;
        border-radius: 12px;
        background: white;
        border: 2px solid #ffe9e9;
        color: var(--dark);
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s;
    }

    .page-link:hover {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-color: transparent;
        color: white;
        transform: translateY(-2px);
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-color: transparent;
        color: white;
    }

    /* ========================================
       ÉTAT VIDE
    ======================================== */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 40px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }

    .empty-state i {
        font-size: 5rem;
        color: #ff6b6b;
        opacity: 0.3;
        margin-bottom: 20px;
        animation: heartBeat 2s infinite;
    }

    .empty-state h3 {
        font-size: 2rem;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #666;
        margin-bottom: 30px;
    }

    /* ========================================
       RESPONSIVE
    ======================================== */
    @media (max-width: 1200px) {
        .favorites-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .favorites-grid {
            grid-template-columns: 1fr;
        }
        
        .page-header-content {
            flex-direction: column;
            text-align: center;
        }
        
        .page-title {
            font-size: 1.8rem;
        }
    }

    /* Animation de float */
    @keyframes float {
        0% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(-5%, -5%) rotate(120deg); }
        66% { transform: translate(5%, 5%) rotate(240deg); }
        100% { transform: translate(0, 0) rotate(360deg); }
    }
</style>
@endpush

@section('client-content')
<!-- En-tête -->
<div class="page-header" data-aos="fade-down">
    <div class="page-header-content">
        <h1 class="page-title">
            Mes <span>favoris</span>
        </h1>
        <div class="favorite-count-badge">
            <i class="fas fa-heart"></i>
            <strong>{{ $favoris->total() }}</strong> article(s)
        </div>
    </div>
</div>

@if($favoris->count() > 0)
    <div class="favorites-grid">
        @foreach($favoris as $favori)
        <div class="favorite-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
            <!-- Badge catégorie -->
            <span class="favorite-category">{{ $favori->produit->categorie->nom ?? 'Accessoire' }}</span>
            
            <!-- Image -->
            <div class="favorite-image-wrapper">
                @if($favori->produit->image)
                    <img src="{{ asset('storage/'.$favori->produit->image) }}" 
                         alt="{{ $favori->produit->nom }}" 
                         class="favorite-image">
                @else
                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=400" 
                         alt="{{ $favori->produit->nom }}" 
                         class="favorite-image">
                @endif
                
                <!-- Bouton supprimer -->
                <form action="{{ route('client.favoris.supprimer', $favori->produit) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="favorite-badge" title="Retirer des favoris">
                        <i class="fas fa-heart"></i>
                    </button>
                </form>
                
                <!-- Overlay actions -->
                <div class="favorite-overlay">
                    <button class="favorite-action" onclick="addToCart({{ $favori->produit->id }})" title="Ajouter au panier">
                        <i class="fas fa-shopping-bag"></i>
                    </button>
                    <a href="{{ route('produit.show', $favori->produit->slug) }}" class="favorite-action" title="Voir détails">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            </div>
            
            <!-- Informations -->
            <div class="favorite-info">
                <div class="favorite-category-text">{{ $favori->produit->categorie->nom ?? 'Accessoire' }}</div>
                <a href="{{ route('produit.show', $favori->produit->slug) }}" class="favorite-name">
                    {{ $favori->produit->nom }}
                </a>
                
                <!-- Prix -->
                <div class="favorite-price">
                    <span class="current-price">{{ number_format($favori->produit->prix, 0, ',', ' ') }} FCFA</span>
                    @if($favori->produit->prix_comparaison)
                        <span class="old-price">{{ number_format($favori->produit->prix_comparaison, 0, ',', ' ') }} FCFA</span>
                    @endif
                </div>
                
                <!-- Stock -->
                <div class="favorite-stock">
                    @if($favori->produit->stock > 10)
                        <span class="stock-indicator stock-high"></span>
                        <span>En stock</span>
                    @elseif($favori->produit->stock > 0)
                        <span class="stock-indicator stock-medium"></span>
                        <span>Plus que {{ $favori->produit->stock }}</span>
                    @else
                        <span class="stock-indicator stock-low"></span>
                        <span>Rupture</span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    @if($favoris->hasPages())
    <div class="pagination-wrapper">
        {{ $favoris->links() }}
    </div>
    @endif
@else
    <!-- État vide -->
    <div class="empty-state">
        <i class="fas fa-heart"></i>
        <h3>Aucun favori</h3>
        <p class="text-muted">Découvrez nos produits et ajoutez-les à vos favoris</p>
        <a href="{{ route('boutique') }}" class="btn btn-primary btn-lg px-5"
           style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 50px;">
            <i class="fas fa-shopping-bag me-2"></i>
            Découvrir la boutique
        </a>
    </div>
@endif

@push('scripts')
<script>
    function addToCart(productId) {
        @auth
            fetch('/panier/ajouter/' + productId, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ quantite: 1 })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Produit ajouté au panier', 'success');
                    updateCartCount(data.count);
                }
            });
        @else
            window.location.href = '{{ route("login") }}';
        @endauth
    }

    function showNotification(message, type) {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} position-fixed top-0 end-0 m-3`;
        toast.style.zIndex = '9999';
        toast.style.minWidth = '250px';
        toast.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
        toast.style.borderRadius = '10px';
        toast.style.padding = '15px 20px';
        toast.innerHTML = message;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }

    function updateCartCount(count) {
        const badge = document.querySelector('.cart-badge');
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'flex' : 'none';
        }
    }
</script>
@endpush
@endsection