@extends('front.layouts.front')

@section('title', 'Recherche : ' . $query . ' - Girly\'s Accessory')

@push('styles')
<style>
    /* Hero section de recherche */
    .search-hero {
        background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);
        border-radius: 50px;
        padding: 60px 40px;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
        text-align: center;
    }

    .search-hero::before {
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

    .search-hero-content {
        position: relative;
        z-index: 2;
    }

    .search-hero h1 {
        font-size: 3.5rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 15px;
    }

    .search-hero h1 span {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .search-stats {
        display: inline-block;
        background: white;
        padding: 10px 30px;
        border-radius: 50px;
        font-size: 1.1rem;
        box-shadow: 0 10px 30px rgba(255,107,157,0.1);
        margin-top: 20px;
    }

    .search-stats strong {
        color: var(--rose);
        font-size: 1.3rem;
    }

    /* Filtres rapides */
    .quick-filters {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 30px;
    }

    .filter-chip {
        padding: 8px 20px;
        background: white;
        border: 2px solid #ffe9e9;
        border-radius: 50px;
        color: #666;
        transition: all 0.3s;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .filter-chip:hover {
        border-color: var(--rose);
        color: var(--rose);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(255,107,157,0.1);
    }

    .filter-chip.active {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-color: transparent;
        color: white;
    }

    .filter-chip i {
        font-size: 0.9rem;
    }

    /* Suggestions de catégories */
    .category-suggestions {
        margin: 40px 0;
    }

    .category-suggestion-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        border: 1px solid #ffe9e9;
        transition: all 0.3s;
        height: 100%;
        cursor: pointer;
        text-decoration: none;
        color: var(--dark);
        display: block;
    }

    .category-suggestion-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(255,107,157,0.15);
        border-color: transparent;
    }

    .category-suggestion-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        margin-bottom: 15px;
    }

    .category-suggestion-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .category-suggestion-count {
        color: #999;
        font-size: 0.9rem;
    }

    /* Grille produits améliorée */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        margin-bottom: 40px;
    }

    .product-card {
        background: white;
        border-radius: 25px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid #ffe9e9;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(255,107,157,0.2);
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
        display: flex;
        flex-direction: column;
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
        margin-top: auto;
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
        display: inline-block;
    }

    .stock-high { background: #48bb78; }
    .stock-medium { background: #f6ad55; }
    .stock-low { background: #f56565; }

    /* Pagination */
    .pagination {
        gap: 5px;
        justify-content: center;
        margin-top: 50px;
    }

    .page-link {
        border: none;
        color: var(--dark);
        padding: 10px 15px;
        border-radius: 15px;
        font-weight: 500;
        transition: all 0.3s;
        background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .page-link:hover {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(255,107,157,0.3);
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
    }

    /* État vide amélioré */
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

    /* Responsive */
    @media (max-width: 1200px) {
        .products-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .products-grid {
            grid-template-columns: 1fr;
        }

        .search-hero h1 {
            font-size: 2.5rem;
        }

        .search-hero {
            padding: 40px 20px;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero section de recherche -->
<section class="search-hero" data-aos="fade-down">
    <div class="search-hero-content">
        <h1>
            Recherche <span>{{ $query }}</span>
        </h1>
        <div class="search-stats">
            @if($produits->total() > 0)
                <strong>{{ $produits->total() }}</strong> résultat(s) trouvé(s)
            @else
                Aucun résultat trouvé
            @endif
        </div>
    </div>
</section>

<div class="container py-4">
    @if($produits->total() > 0)
        <!-- Filtres rapides -->
        <div class="quick-filters" data-aos="fade-up">
            <a href="{{ route('recherche') }}?q={{ $query }}&sort=relevance" 
               class="filter-chip {{ request('sort') == 'relevance' || !request('sort') ? 'active' : '' }}">
                <i class="fas fa-star"></i> Pertinence
            </a>
            <a href="{{ route('recherche') }}?q={{ $query }}&sort=price_asc" 
               class="filter-chip {{ request('sort') == 'price_asc' ? 'active' : '' }}">
                <i class="fas fa-arrow-up"></i> Prix croissant
            </a>
            <a href="{{ route('recherche') }}?q={{ $query }}&sort=price_desc" 
               class="filter-chip {{ request('sort') == 'price_desc' ? 'active' : '' }}">
                <i class="fas fa-arrow-down"></i> Prix décroissant
            </a>
            <a href="{{ route('recherche') }}?q={{ $query }}&sort=newest" 
               class="filter-chip {{ request('sort') == 'newest' ? 'active' : '' }}">
                <i class="fas fa-clock"></i> Plus récents
            </a>
        </div>

        <!-- Catégories trouvées (si des catégories correspondent) -->
        @if(isset($categoriesTrouvees) && $categoriesTrouvees->count() > 0)
        <div class="category-suggestions" data-aos="fade-up">
            <h3 class="h5 mb-3">Catégories correspondantes</h3>
            <div class="row g-3">
                @foreach($categoriesTrouvees as $categorie)
                <div class="col-lg-3 col-md-4 col-6">
                    <a href="{{ route('categorie.show', $categorie->slug) }}" class="category-suggestion-card">
                        <div class="category-suggestion-icon">
                            <i class="fas fa-folder"></i>
                        </div>
                        <h4 class="category-suggestion-title">{{ $categorie->nom }}</h4>
                        <p class="category-suggestion-count">{{ $categorie->produits_count }} produits</p>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Résultats -->
        <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
            <p class="text-muted">
                Affichage <strong>{{ $produits->firstItem() ?? 0 }}</strong> 
                à <strong>{{ $produits->lastItem() ?? 0 }}</strong> 
                sur <strong>{{ $produits->total() }}</strong> résultats
            </p>
            <select class="sort-select" onchange="window.location.href = this.value" style="border: 2px solid #ffe9e9; border-radius: 30px; padding: 10px 20px;">
                <option value="{{ route('recherche') }}?q={{ $query }}&sort=relevance" 
                        {{ request('sort') == 'relevance' || !request('sort') ? 'selected' : '' }}>
                    Trier par : Pertinence
                </option>
                <option value="{{ route('recherche') }}?q={{ $query }}&sort=price_asc" 
                        {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                    Trier par : Prix croissant
                </option>
                <option value="{{ route('recherche') }}?q={{ $query }}&sort=price_desc" 
                        {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                    Trier par : Prix décroissant
                </option>
                <option value="{{ route('recherche') }}?q={{ $query }}&sort=newest" 
                        {{ request('sort') == 'newest' ? 'selected' : '' }}>
                    Trier par : Nouveautés
                </option>
            </select>
        </div>

        <!-- Grille produits -->
        <div class="products-grid" data-aos="fade-up" data-aos-delay="100">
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
                        <img src="{{ asset('storage/'.$produit->image) }}" 
                             alt="{{ $produit->nom }}" 
                             class="product-image">
                    @else
                        <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=400" 
                             alt="{{ $produit->nom }}" 
                             class="product-image">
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
                    
                    <!-- Note (simulée pour l'exemple) -->
                    <div class="product-rating">
                        <div class="stars">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= 4.5)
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
                            <span>En stock ({{ $produit->stock }})</span>
                        @elseif($produit->stock > 0)
                            <span class="stock-indicator stock-medium"></span>
                            <span>Plus que {{ $produit->stock }} en stock</span>
                        @else
                            <span class="stock-indicator stock-low"></span>
                            <span>Rupture de stock</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="pagination-wrapper">
            {{ $produits->appends(['q' => $query, 'sort' => request('sort')])->links() }}
        </div>

    @else
        <!-- État vide amélioré -->
        <div class="empty-state" data-aos="zoom-in">
            <i class="fas fa-search"></i>
            <h3>Aucun résultat pour "{{ $query }}"</h3>
            <p class="text-muted mb-4">Essayez avec d'autres mots-clés ou explorez nos catégories</p>
            
            <!-- Suggestions de recherche -->
            <div class="row justify-content-center mb-4">
                <div class="col-lg-6">
                    <h4 class="h6 mb-3">Suggestions :</h4>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <a href="{{ route('recherche') }}?q=robe" class="badge bg-light text-dark p-2">robe</a>
                        <a href="{{ route('recherche') }}?q=sac" class="badge bg-light text-dark p-2">sac</a>
                        <a href="{{ route('recherche') }}?q=chaussures" class="badge bg-light text-dark p-2">chaussures</a>
                        <a href="{{ route('recherche') }}?q=bijoux" class="badge bg-light text-dark p-2">bijoux</a>
                        <a href="{{ route('recherche') }}?q=maquillage" class="badge bg-light text-dark p-2">maquillage</a>
                    </div>
                </div>
            </div>
            
            <a href="{{ route('boutique') }}" class="btn btn-primary btn-lg px-5 py-3"
               style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 50px;">
                Voir tous nos produits
            </a>
        </div>

        <!-- Suggestions (produits aléatoires) -->
        @if(isset($suggestions) && $suggestions->count() > 0)
        <section class="py-5">
            <h2 class="text-center mb-4">Vous pourriez aimer</h2>
            <div class="products-grid">
                @foreach($suggestions as $produit)
                <div class="product-card">
                    <div class="product-image-wrapper">
                        @if($produit->image)
                            <img src="{{ asset('storage/'.$produit->image) }}" alt="{{ $produit->nom }}" class="product-image">
                        @else
                            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=400" alt="Produit" class="product-image">
                        @endif
                        <div class="product-overlay">
                            <a href="{{ route('produit.show', $produit->slug) }}" class="product-action">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">{{ $produit->categorie->nom ?? 'Accessoire' }}</div>
                        <h3 class="product-name">{{ Str::limit($produit->nom, 30) }}</h3>
                        <div class="product-price">
                            <span class="current-price">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif
    @endif
</div>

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
                showNotification('Produit ajouté au panier', 'success');
                updateCartCount(data.count);
            });
        @else
            window.location.href = '{{ route("login") }}';
        @endauth
    }

    function addToWishlist(productId) {
        @auth
            fetch('/compte/favoris/ajouter/' + productId, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                showNotification('Ajouté aux favoris', 'success');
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
        toast.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
                ${message}
            </div>
        `;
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