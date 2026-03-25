<div class="row g-4">
    @forelse($produits as $produit)
    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
        <div class="product-card">
            @if($produit->prix_comparaison && $produit->prix_comparaison > $produit->prix)
                <div class="product-badge soldes">-{{ round((1 - $produit->prix/$produit->prix_comparaison)*100) }}%</div>
            @endif
            <div class="product-image-wrapper">
                @if($produit->image)
                    <img src="{{ asset('storage/'.$produit->image) }}" alt="{{ $produit->nom }}" class="product-image">
                @else
                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=300" alt="Produit" class="product-image">
                @endif
                
                <div class="product-overlay">
                    <button class="product-action" title="Ajouter au panier">
                        <i class="fas fa-shopping-bag"></i>
                    </button>
                    <button class="product-action" title="Ajouter aux favoris">
                        <i class="fas fa-heart"></i>
                    </button>
                    <a href="{{ route('produit.show', $produit->slug) }}" class="product-action" title="Voir détails">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            </div>
            
            <div class="product-info">
                <div class="product-category">{{ $produit->categorie->nom ?? 'Accessoire' }}</div>
                <h3 class="product-name">{{ Str::limit($produit->nom, 30) }}</h3>
                <div class="product-price">
                    <span class="current-price">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                    @if($produit->prix_comparaison && $produit->prix_comparaison > $produit->prix)
                        <span class="old-price">{{ number_format($produit->prix_comparaison, 0, ',', ' ') }} FCFA</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <i class="fas fa-box-open fa-4x mb-3" style="color: var(--rose); opacity: 0.5;"></i>
        <h3>Aucun produit trouvé</h3>
        <p class="text-muted">Essayez de modifier vos filtres</p>
    </div>
    @endforelse
</div>