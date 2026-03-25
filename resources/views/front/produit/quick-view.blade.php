<div class="row">
    <div class="col-md-6">
        <div class="quick-view-image">
            @if($produit->image)
                <img src="{{ asset('storage/'.$produit->image) }}" alt="{{ $produit->nom }}" class="img-fluid rounded-4">
            @else
                <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=400" alt="Produit" class="img-fluid rounded-4">
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <h3 class="mb-3">{{ $produit->nom }}</h3>
        
        <div class="mb-3">
            <span class="badge bg-primary">{{ $produit->categorie->nom ?? 'Accessoire' }}</span>
            @if($produit->stock > 0)
                <span class="badge bg-success">En stock</span>
            @else
                <span class="badge bg-danger">Rupture</span>
            @endif
        </div>
        
        <div class="mb-3">
            <span class="h3" style="color: var(--rose);">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
            @if($produit->prix_comparaison)
                <small class="text-muted text-decoration-line-through ms-2">{{ number_format($produit->prix_comparaison, 0, ',', ' ') }} FCFA</small>
            @endif
        </div>
        
        <p class="text-muted mb-4">{{ Str::limit($produit->description, 150) }}</p>
        
        <div class="d-flex gap-2">
            <a href="{{ route('produit.show', $produit->slug) }}" class="btn btn-primary flex-grow-1" style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none;">
                Voir détails
            </a>
            <button class="btn btn-outline-primary" onclick="addToCartFromQuickView({{ $produit->id }})">
                <i class="fas fa-shopping-bag"></i>
            </button>
        </div>
    </div>
</div>

<script>
function addToCartFromQuickView(productId) {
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
                // Fermer le modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('quickViewModal'));
                modal.hide();
                
                // Afficher notification
                showNotification('Produit ajouté au panier', 'success');
                
                // Mettre à jour compteur
                if (typeof updateCartCount === 'function') {
                    updateCartCount(data.count);
                }
            }
        });
    @else
        window.location.href = '{{ route("login") }}';
    @endauth
}
</script>