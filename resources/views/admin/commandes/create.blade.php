@extends('admin.layouts.admin')

@section('title', 'Nouvelle commande')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Nouvelle commande</h3>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.commandes.index') }}" class="btn btn-outline-secondary">
                <em class="icon ni ni-arrow-left"></em> Retour
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner">
<form action="{{ route('admin.produits.store') }}" method="POST" enctype="multipart/form-data"> </form>
                @csrf

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Client <span class="text-danger">*</span></label>
                            <select name="utilisateur_id" class="form-control @error('utilisateur_id') is-invalid @enderror" required>
                                <option value="">Sélectionner un client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('utilisateur_id') == $client->id ? 'selected' : '' }}>
                                        {{ $client->prenom }} {{ $client->nom }} ({{ $client->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('utilisateur_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Numéro de commande</label>
                            <input type="text" name="numero_commande" class="form-control @error('numero_commande') is-invalid @enderror" value="{{ old('numero_commande', 'CMD-'.date('Ymd').'-'.rand(1000,9999)) }}">
                            <small class="form-text text-muted">Laissez vide pour génération automatique</small>
                            @error('numero_commande')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Adresse de livraison</label>
                            <select name="adresse_livraison_id" class="form-control @error('adresse_livraison_id') is-invalid @enderror">
                                <option value="">Sélectionner une adresse</option>
                                @if(old('utilisateur_id') && isset($adresses) && $adresses)
                                    @foreach($adresses as $adresse)
                                        @if($adresse)
                                            <option value="{{ $adresse->id }}" {{ old('adresse_livraison_id') == $adresse->id ? 'selected' : '' }}>
                                                {{ $adresse->adresse_ligne1 }}, {{ $adresse->ville }}
                                            </option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                            @error('adresse_livraison_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Adresse de facturation</label>
                            <select name="adresse_facturation_id" class="form-control @error('adresse_facturation_id') is-invalid @enderror">
                                <option value="">Même que livraison</option>
                            </select>
                            @error('adresse_facturation_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <hr>
                        <h5>Articles de la commande</h5>
                        <div id="articles-container">
                            <div class="row article-item mb-3">
                                <div class="col-md-5">
                                    <select name="articles[0][produit_id]" class="form-control produit-select" required>
                                        <option value="">Sélectionner un produit</option>
                                        @foreach($produits as $produit)
                                            <option value="{{ $produit->id }}" data-prix="{{ $produit->prix }}">
                                                {{ $produit->nom }} - {{ number_format($produit->prix, 0, ',', ' ') }} FCFA
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="number" name="articles[0][quantite]" class="form-control quantite-input" placeholder="Quantité" min="1" value="1" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="number" name="articles[0][prix_unitaire]" class="form-control prix-input" placeholder="Prix unitaire" step="0.01" readonly>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger btn-sm remove-article" style="display: none;">
                                        <em class="icon ni ni-trash"></em>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="add-article" class="btn btn-sm btn-primary mt-2">
                            <em class="icon ni ni-plus"></em> Ajouter un article
                        </button>
                    </div>

                    <div class="col-12">
                        <hr>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Sous-total</label>
                                    <input type="number" name="sous_total" id="sous-total" class="form-control" readonly value="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Frais de livraison</label>
                                    <input type="number" name="frais_livraison" id="frais-livraison" class="form-control @error('frais_livraison') is-invalid @enderror" value="{{ old('frais_livraison', 2500) }}">
                                    @error('frais_livraison')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Taxe (TVA)</label>
                                    <input type="number" name="taxe" id="taxe" class="form-control @error('taxe') is-invalid @enderror" value="{{ old('taxe', 0) }}">
                                    @error('taxe')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-4 offset-md-8">
                                <div class="form-group">
                                    <label class="form-label fw-bold">Total</label>
                                    <input type="number" name="total" id="total" class="form-control form-control-lg fw-bold text-primary" readonly value="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Statut de la commande</label>
                            <select name="statut" class="form-control">
                                <option value="en_attente" {{ old('statut', 'en_attente') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="en_cours" {{ old('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="expédiée" {{ old('statut') == 'expédiée' ? 'selected' : '' }}>Expédiée</option>
                                <option value="livrée" {{ old('statut') == 'livrée' ? 'selected' : '' }}>Livrée</option>
                                <option value="annulée" {{ old('statut') == 'annulée' ? 'selected' : '' }}>Annulée</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Statut du paiement</label>
                            <select name="statut_paiement" class="form-control">
                                <option value="en_attente" {{ old('statut_paiement', 'en_attente') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="payé" {{ old('statut_paiement') == 'payé' ? 'selected' : '' }}>Payé</option>
                                <option value="échoué" {{ old('statut_paiement') == 'échoué' ? 'selected' : '' }}>Échoué</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            <em class="icon ni ni-save"></em> Créer la commande
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
let articleIndex = 1;

document.getElementById('add-article').addEventListener('click', function() {
    const container = document.getElementById('articles-container');
    const newArticle = document.querySelector('.article-item').cloneNode(true);

    newArticle.querySelectorAll('select, input').forEach(input => {
        input.name = input.name.replace('[0]', `[${articleIndex}]`);
        input.value = '';
    });
    newArticle.querySelector('.quantite-input').value = '1';
    newArticle.querySelector('.remove-article').style.display = 'inline-block';

    container.appendChild(newArticle);
    articleIndex++;

    attachArticleEvents(newArticle);
});

function attachArticleEvents(article) {
    article.querySelector('.produit-select').addEventListener('change', function() {
        const prix = this.options[this.selectedIndex]?.dataset.prix || 0;
        article.querySelector('.prix-input').value = prix;
        calculerTotal();
    });

    article.querySelector('.quantite-input').addEventListener('input', calculerTotal);
    article.querySelector('.remove-article').addEventListener('click', function() {
        article.remove();
        calculerTotal();
    });
}

function calculerTotal() {
    let sousTotal = 0;
    document.querySelectorAll('.article-item').forEach(article => {
        const prix = parseFloat(article.querySelector('.prix-input').value) || 0;
        const quantite = parseInt(article.querySelector('.quantite-input').value) || 0;
        sousTotal += prix * quantite;
    });

    document.getElementById('sous-total').value = sousTotal.toFixed(0);

    const frais = parseFloat(document.getElementById('frais-livraison').value) || 0;
    const taxe = parseFloat(document.getElementById('taxe').value) || 0;
    const total = sousTotal + frais + taxe;

    document.getElementById('total').value = total.toFixed(0);
}

document.querySelectorAll('.article-item').forEach(attachArticleEvents);
document.getElementById('frais-livraison').addEventListener('input', calculerTotal);
document.getElementById('taxe').addEventListener('input', calculerTotal);
</script>
@endpush
@endsection
