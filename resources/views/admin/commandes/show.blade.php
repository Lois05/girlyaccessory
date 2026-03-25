@extends('admin.layouts.admin')

@section('title', 'Détails de la commande')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Détails de la commande #{{ $commande->numero_commande ?? 'CMD-'.$commande->id }}</h3>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.commandes.index') }}" class="btn btn-outline-secondary me-2">
                <em class="icon ni ni-arrow-left"></em> Retour
            </a>
            <a href="{{ route('admin.commandes.edit', $commande->id) }}" class="btn btn-warning me-2">
                <em class="icon ni ni-edit"></em> Modifier
            </a>
            <a href="{{ route('admin.commandes.facture', $commande->id) }}" class="btn btn-primary" target="_blank">
                <em class="icon ni ni-file-pdf"></em> Facture
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="row g-gs">
        <div class="col-lg-4">
            <div class="card card-bordered">
                <div class="card-inner">
                    <h5 class="title">Informations client</h5>
                    <div class="mt-3">
                        <p><strong>Nom :</strong> {{ $commande->utilisateur->prenom }} {{ $commande->utilisateur->nom }}</p>
                        <p><strong>Email :</strong> {{ $commande->utilisateur->email }}</p>
                        <p><strong>Téléphone :</strong> {{ $commande->utilisateur->telephone ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="card card-bordered mt-4">
                <div class="card-inner">
                    <h5 class="title">Adresse de livraison</h5>
                    @if($commande->adresseLivraison)
                    <div class="mt-3">
                        <p>{{ $commande->adresseLivraison->prenom }} {{ $commande->adresseLivraison->nom }}</p>
                        <p>{{ $commande->adresseLivraison->adresse_ligne1 }}</p>
                        @if($commande->adresseLivraison->adresse_ligne2)
                            <p>{{ $commande->adresseLivraison->adresse_ligne2 }}</p>
                        @endif
                        <p>{{ $commande->adresseLivraison->code_postal }} {{ $commande->adresseLivraison->ville }}</p>
                        <p>{{ $commande->adresseLivraison->pays }}</p>
                        <p><strong>Tél :</strong> {{ $commande->adresseLivraison->telephone }}</p>
                    </div>
                    @else
                        <p class="text-muted">Aucune adresse enregistrée</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-bordered">
                <div class="card-inner">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <span class="sub-text">Numéro commande</span>
                            <h5 class="fw-bold">{{ $commande->numero_commande ?? 'CMD-'.$commande->id }}</h5>
                        </div>
                        <div class="col-md-4">
                            <span class="sub-text">Date</span>
                            <h5 class="fw-bold">{{ $commande->created_at->format('d/m/Y H:i') }}</h5>
                        </div>
                        <div class="col-md-4">
                            <span class="sub-text">Statut</span>
                            @php
                                $statusClass = match($commande->statut) {
                                    'livrée' => 'success',
                                    'expédiée' => 'info',
                                    'en_attente' => 'warning',
                                    'annulée' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp
                            <h5 class="fw-bold"><span class="badge bg-{{ $statusClass }} p-2">{{ $commande->statut }}</span></h5>
                        </div>
                    </div>

                    <hr>

                    <h5 class="title">Articles commandés</h5>
                   <table class="table table-bordered mt-3">
    <thead class="table-light">
        <tr>
            <th>Produit</th>
            <th>Variation</th>
            <th>Quantité</th>
            <th>Prix unitaire</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($commande->articles as $article)
        <tr>
            <td>{{ $article->variation->produit->nom ?? 'Produit' }}</td>
            <td>
                @if($article->variation && $article->variation->valeursAttribut->count() > 0)
                    @foreach($article->variation->valeursAttribut as $valeur)
                        <span class="badge bg-light">{{ $valeur->valeur }}</span>
                    @endforeach
                @else
                    -
                @endif
            </td>
            <td>{{ $article->quantite }}</td>
            <td>{{ number_format($article->prix_unitaire, 0, ',', ' ') }} FCFA</td>
            <td class="fw-bold">{{ number_format($article->total_ligne, 0, ',', ' ') }} FCFA</td>
        </tr>
        @endforeach
    </tbody>
</table>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="title">Paiement</h5>
                            @php
                                $paymentClass = match($commande->statut_paiement) {
                                    'payé' => 'success',
                                    'en_attente' => 'warning',
                                    'échoué' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp
                            <p><span class="badge bg-{{ $paymentClass }} p-2">{{ $commande->statut_paiement }}</span></p>
                            @if($commande->paiements->count() > 0)
                                @foreach($commande->paiements as $paiement)
                                    <p class="mb-1">{{ $paiement->methode }} - {{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</p>
                                    <small class="text-muted">Transaction: {{ $paiement->transaction_id }}</small>
                                @endforeach
                            @endif
                        </div>

                        @if($commande->notes)
                        <div class="col-md-6">
                            <h5 class="title">Notes</h5>
                            <p>{{ $commande->notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
