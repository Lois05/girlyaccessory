@extends('admin.layouts.admin')

@section('title', 'Modifier le produit : ' . $produit->nom)

@push('styles')
<style>
    .variation-item {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
        position: relative;
    }
    .remove-variation {
        position: absolute;
        top: 10px;
        right: 10px;
    }
    .variation-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    .variation-header h6 {
        margin: 0;
        color: #526484;
    }
    .current-image {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        margin-top: 10px;
    }
</style>
@endpush

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">
                <em class="icon ni ni-edit me-2"></em>Modifier : {{ $produit->nom }}
            </h3>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.produits.index') }}" class="btn btn-outline-secondary">
                <em class="icon ni ni-arrow-left"></em> Retour
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner">
            <form action="{{ route('admin.produits.update', $produit) }}" method="POST" enctype="multipart/form-data" id="produitForm">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Nom du produit <span class="text-danger">*</span></label>
                            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom', $produit->nom) }}" required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">SKU (produit) <span class="text-danger">*</span></label>
                            <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku', $produit->sku) }}" required>
                            <small class="form-text text-muted">Code unique du produit</small>
                            @error('sku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Slug</label>
                            <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $produit->slug) }}">
                            <small class="form-text text-muted">Laissez vide pour génération automatique</small>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Catégorie <span class="text-danger">*</span></label>
                            <select name="categorie_id" class="form-control @error('categorie_id') is-invalid @enderror" required>
                                <option value="">Sélectionner une catégorie</option>
                                @foreach($categories as $categorie)
                                    <option value="{{ $categorie->id }}" {{ old('categorie_id', $produit->categorie_id) == $categorie->id ? 'selected' : '' }}>
                                        {{ $categorie->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('categorie_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5" required>{{ old('description', $produit->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="form-group">
                            <label class="form-label">Prix <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="prix" class="form-control @error('prix') is-invalid @enderror" value="{{ old('prix', $produit->prix) }}" required>
                            @error('prix')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="form-group">
                            <label class="form-label">Prix de comparaison (optionnel)</label>
                            <input type="number" step="0.01" name="prix_comparaison" class="form-control @error('prix_comparaison') is-invalid @enderror" value="{{ old('prix_comparaison', $produit->prix_comparaison) }}">
                            <small class="form-text text-muted">Prix barré affiché</small>
                            @error('prix_comparaison')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="form-group">
                            <label class="form-label">Stock global <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $produit->stock) }}" required>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <div class="custom-control custom-switch mt-4">
                                <input type="checkbox" class="custom-control-input" id="est_active" name="est_active" value="1" {{ old('est_active', $produit->est_active) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="est_active">Produit actif</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Image principale</label>
                            @if($produit->image)
                                <div>
                                    <img src="{{ asset('storage/'.$produit->image) }}" alt="{{ $produit->nom }}" class="current-image">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                            <small class="form-text text-muted">Laissez vide pour conserver l'image actuelle</small>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- =========================================== --}}
                    {{-- SECTION VARIATIONS (sans stock) --}}
                    {{-- =========================================== --}}
                    <div class="col-12 mt-4">
                        <hr>
                        <h4>Variations du produit</h4>
                        <p class="text-muted">Gérez les différentes versions. Le SKU est généré automatiquement.</p>

                        <div id="variations-container">
                            @foreach($produit->variations as $index => $variation)
                            <div class="variation-item" id="variation-{{ $index }}">
                                <div class="variation-header">
                                    <h6>Variation #{{ $index + 1 }} (SKU: {{ $variation->sku }})</h6>
                                    <button type="button" class="btn btn-danger btn-sm remove-variation" data-id="{{ $index }}">
                                        <i class="icon ni ni-trash"></i> Supprimer
                                    </button>
                                </div>

                                <div class="row">
                                    <input type="hidden" name="variations[{{ $index }}][id]" value="{{ $variation->id }}">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Attributs</label>
                                            <select name="variations[{{ $index }}][attributs][]" class="form-control" multiple size="3">
                                                @foreach($attributs as $attribut)
                                                    <optgroup label="{{ $attribut->nom }}">
                                                        @foreach($attribut->valeurs as $valeur)
                                                            <option value="{{ $valeur->id }}"
                                                                {{ $variation->valeursAttribut->contains($valeur->id) ? 'selected' : '' }}>
                                                                {{ $attribut->nom }}: {{ $valeur->valeur }}
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted">Maintenez Ctrl pour sélectionner plusieurs</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Image variation (optionnel)</label>
                                            @if($variation->image)
                                                <small class="d-block text-muted">Image existante</small>
                                            @endif
                                            <input type="file" name="variations[{{ $index }}][image]" class="form-control" accept="image/*">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <button type="button" id="add-variation" class="btn btn-primary mt-2">
                            <i class="icon ni ni-plus"></i> Ajouter une variation
                        </button>
                    </div>

                    <div class="col-12">
                        <hr>
                        <h5>Images supplémentaires</h5>
                        <div class="form-group">
                            <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                            <small class="form-text text-muted">Vous pouvez sélectionner plusieurs images (optionnel)</small>
                        </div>
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            <em class="icon ni ni-save"></em> Mettre à jour
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let variationCount = {{ $produit->variations->count() }};

    document.getElementById('add-variation').addEventListener('click', function() {
        const container = document.getElementById('variations-container');
        const template = `
            <div class="variation-item" id="variation-${variationCount}">
                <div class="variation-header">
                    <h6>Nouvelle variation #${variationCount + 1}</h6>
                    <button type="button" class="btn btn-danger btn-sm remove-variation" data-id="${variationCount}">
                        <i class="icon ni ni-trash"></i> Supprimer
                    </button>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Attributs</label>
                            <select name="variations[${variationCount}][attributs][]" class="form-control" multiple size="3">
                                @foreach($attributs as $attribut)
                                    <optgroup label="{{ $attribut->nom }}">
                                        @foreach($attribut->valeurs as $valeur)
                                            <option value="{{ $valeur->id }}">{{ $attribut->nom }}: {{ $valeur->valeur }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Image variation (optionnel)</label>
                            <input type="file" name="variations[${variationCount}][image]" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', template);
        variationCount++;

        // Ajouter les événements de suppression
        attachRemoveEvents();
    });

    function attachRemoveEvents() {
        document.querySelectorAll('.remove-variation').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const element = document.getElementById(`variation-${id}`);
                if (element) {
                    element.remove();
                }
            });
        });
    }

    // Attacher les événements aux boutons existants
    attachRemoveEvents();
</script>
@endpush
