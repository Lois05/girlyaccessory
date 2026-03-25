@extends('admin.layouts.admin')

@section('title', 'Détails du client')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Détails du client</h3>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary me-2">
                <em class="icon ni ni-arrow-left"></em> Retour
            </a>
            <a href="{{ route('admin.clients.edit', $client->id) }}" class="btn btn-warning me-2">
                <em class="icon ni ni-edit"></em> Modifier
            </a>
           <a href="{{ route('admin.clients.email.form', $client->id) }}" class="btn btn-primary">
    <em class="icon ni ni-mail"></em> Envoyer un email
</a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="row g-gs">
        <div class="col-lg-4">
            <div class="card card-bordered">
                <div class="card-inner text-center">
                    <div class="user-avatar xxl mb-3" style="background-color: #667eea; color: white;">
                        <span style="font-size: 2rem;">{{ substr($client->prenom ?? 'C', 0, 1) }}{{ substr($client->nom ?? 'L', 0, 1) }}</span>
                    </div>
                    <h4>{{ $client->prenom }} {{ $client->nom }}</h4>
                    <p class="text-muted">{{ $client->email }}</p>
                    <p><span class="badge bg-success">Client</span></p>
                </div>
            </div>

            <div class="card card-bordered mt-4">
                <div class="card-inner">
                    <h5 class="title">Informations</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th>ID</th>
                            <td>#{{ $client->id }}</td>
                        </tr>
                        <tr>
                            <th>Téléphone</th>
                            <td>{{ $client->telephone ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Sexe</th>
                            <td>{{ $client->sexe ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Inscription</th>
                            <td>{{ $client->created_at->format('d/m/Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-bordered">
                <div class="card-inner">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#commandes">Commandes</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#adresses">Adresses</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#avis">Avis</a>
                        </li>
                    </ul>

                    <div class="tab-content mt-4">
                        <div class="tab-pane active" id="commandes">
                            <h5 class="title">Commandes du client</h5>
                            @if($client->commandes->count() > 0)
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>N° commande</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($client->commandes as $commande)
                                        <tr>
                                            <td>#{{ $commande->numero_commande ?? 'CMD-'.$commande->id }}</td>
                                            <td>{{ $commande->created_at->format('d/m/Y') }}</td>
                                            <td>{{ number_format($commande->total, 0, ',', ' ') }} FCFA</td>
                                            <td>
                                                <span class="badge bg-{{ $commande->statut == 'livrée' ? 'success' : 'warning' }}">
                                                    {{ $commande->statut }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.commandes.show', $commande->id) }}" class="btn btn-sm btn-info">
                                                    <em class="icon ni ni-eye"></em>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <p class="text-muted">Aucune commande pour ce client</p>
                            @endif
                        </div>

                        <div class="tab-pane" id="adresses">
                            <h5 class="title">Adresses du client</h5>
                            @if($client->adresses->count() > 0)
                                <div class="row">
                                    @foreach($client->adresses as $adresse)
                                    <div class="col-md-6">
                                        <div class="card card-bordered">
                                            <div class="card-inner">
                                                <h6 class="title">{{ $adresse->type == 'livraison' ? 'Adresse de livraison' : 'Adresse de facturation' }}</h6>
                                                <p>{{ $adresse->prenom }} {{ $adresse->nom }}</p>
                                                <p>{{ $adresse->adresse_ligne1 }}</p>
                                                @if($adresse->adresse_ligne2)<p>{{ $adresse->adresse_ligne2 }}</p>@endif
                                                <p>{{ $adresse->code_postal }} {{ $adresse->ville }}</p>
                                                <p>{{ $adresse->pays }}</p>
                                                <p><strong>Tél:</strong> {{ $adresse->telephone }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">Aucune adresse enregistrée</p>
                            @endif
                        </div>

                        <div class="tab-pane" id="avis">
                            <h5 class="title">Avis du client</h5>
                            @if($client->avis->count() > 0)
                                @foreach($client->avis as $avi)
                                <div class="card card-bordered mb-3">
                                    <div class="card-inner">
                                        <div class="d-flex justify-content-between">
                                            <h6 class="title">{{ $avi->produit->nom }}</h6>
                                            <div class="rating-stars">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <em class="icon ni ni-star{{ $i <= $avi->note ? '-fill' : '' }}" style="color: {{ $i <= $avi->note ? '#f5b342' : '#d1d5db' }};"></em>
                                                @endfor
                                            </div>
                                        </div>
                                        <p class="mt-2">{{ $avi->commentaire }}</p>
                                        <small class="text-muted">{{ $avi->created_at->format('d/m/Y') }}</small>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <p class="text-muted">Aucun avis de ce client</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
