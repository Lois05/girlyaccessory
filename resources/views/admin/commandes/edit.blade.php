@extends('admin.layouts.admin')

@section('title', 'Modifier la commande')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Modifier la commande #{{ $commande->numero_commande ?? 'CMD-'.$commande->id }}</h3>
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
            <form action="{{ route('admin.commandes.update', $commande->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Client</label>
                            <input type="text" class="form-control" value="{{ $commande->utilisateur->prenom }} {{ $commande->utilisateur->nom }}" readonly>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Numéro de commande</label>
                            <input type="text" class="form-control" value="{{ $commande->numero_commande ?? 'CMD-'.$commande->id }}" readonly>
                        </div>
                    </div>

                    <div class="col-12">
                        <h5>Articles de la commande</h5>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Quantité</th>
                                    <th>Prix unitaire</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($commande->articles as $article)
                                <tr>
                                    <td>{{ $article->variation->produit->nom ?? 'Produit' }}</td>
                                    <td>{{ $article->quantite }}</td>
                                    <td>{{ number_format($article->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                                    <td>{{ number_format($article->total_ligne, 0, ',', ' ') }} FCFA</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Sous-total</th>
                                    <th>{{ number_format($commande->sous_total, 0, ',', ' ') }} FCFA</th>
                                </tr>
                                <tr>
                                    <th colspan="3" class="text-end">Frais de livraison</th>
                                    <th>
                                        <input type="number" name="frais_livraison" class="form-control form-control-sm" style="width: 150px" value="{{ $commande->frais_livraison }}">
                                    </th>
                                </tr>
                                <tr>
                                    <th colspan="3" class="text-end">Taxe</th>
                                    <th>
                                        <input type="number" name="taxe" class="form-control form-control-sm" style="width: 150px" value="{{ $commande->taxe }}">
                                    </th>
                                </tr>
                                <tr>
                                    <th colspan="3" class="text-end">Total</th>
                                    <th class="text-primary">{{ number_format($commande->total, 0, ',', ' ') }} FCFA</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Statut de la commande</label>
                            <select name="statut" class="form-control">
                                <option value="en_attente" {{ $commande->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="en_cours" {{ $commande->statut == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="expédiée" {{ $commande->statut == 'expédiée' ? 'selected' : '' }}>Expédiée</option>
                                <option value="livrée" {{ $commande->statut == 'livrée' ? 'selected' : '' }}>Livrée</option>
                                <option value="annulée" {{ $commande->statut == 'annulée' ? 'selected' : '' }}>Annulée</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Statut du paiement</label>
                            <select name="statut_paiement" class="form-control">
                                <option value="en_attente" {{ $commande->statut_paiement == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="payé" {{ $commande->statut_paiement == 'payé' ? 'selected' : '' }}>Payé</option>
                                <option value="échoué" {{ $commande->statut_paiement == 'échoué' ? 'selected' : '' }}>Échoué</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3">{{ $commande->notes }}</textarea>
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
