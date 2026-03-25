@extends('admin.layouts.admin')

@section('title', 'Détails du produit : ' . $produit->nom)

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">
                <em class="icon ni ni-eye me-2"></em>{{ $produit->nom }}
            </h3>
            <div class="nk-block-des">
                <p>Détails et variations du produit</p>
            </div>
        </div>
        <div class="nk-block-head-content">
            <div class="btn-group">
                <a href="{{ route('admin.produits.edit', $produit) }}" class="btn btn-warning">
                    <em class="icon ni ni-edit"></em> Modifier
                </a>
                <a href="{{ route('admin.produits.index') }}" class="btn btn-outline-secondary">
                    <em class="icon ni ni-arrow-left"></em> Retour
                </a>
            </div>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="row g-4">
        {{-- Informations principales --}}
        <div class="col-lg-4">
            <div class="card card-bordered">
                <div class="card-inner">
                    <h5 class="card-title">Image principale</h5>
                    @if($produit->image)
                        <img src="{{ asset('storage/'.$produit->image) }}" alt="{{ $produit->nom }}" class="img-fluid rounded">
                    @else
                        <div class="bg-light p-5 text-center rounded">
                            <em class="icon ni ni-image" style="font-size: 3rem;"></em>
                            <p>Aucune image</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-bordered">
                <div class="card-inner">
                    <h5 class="card-title">Informations générales</h5>

                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 200px;">ID</th>
                            <td>{{ $produit->id }}</td>
                        </tr>
                        <tr>
                            <th>Nom</th>
                            <td>{{ $produit->nom }}</td>
                        </tr>
                        <tr>
                            <th>SKU</th>
                            <td><span class="badge bg-info">{{ $produit->sku }}</span></td>
                        </tr>
                        <tr>
                            <th>Slug</th>
                            <td>{{ $produit->slug }}</td>
                        </tr>
                        <tr>
                            <th>Catégorie</th>
                            <td>
                                <span class="badge bg-primary">{{ $produit->categorie->nom }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Description</th>
                            <td>{{ $produit->description }}</td>
                        </tr>
                        <tr>
                            <th>Prix</th>
                            <td class="fw-bold text-success">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</td>
                        </tr>
                        @if($produit->prix_comparaison)
                        <tr>
                            <th>Prix de comparaison</th>
                            <td class="text-muted"><del>{{ number_format($produit->prix_comparaison, 0, ',', ' ') }} FCFA</del></td>
                        </tr>
                        @endif
                        <tr>
                            <th>Stock</th>
                            <td>
                                @if($produit->stock > 10)
                                    <span class="badge bg-success">{{ $produit->stock }}</span>
                                @elseif($produit->stock > 0)
                                    <span class="badge bg-warning">{{ $produit->stock }}</span>
                                @else
                                    <span class="badge bg-danger">Rupture</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Statut</th>
                            <td>
                                @if($produit->est_active)
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-secondary">Inactif</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Date création</th>
                            <td>{{ $produit->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Dernière modif</th>
                            <td>{{ $produit->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Variations --}}
        <div class="col-12">
            <div class="card card-bordered">
                <div class="card-inner">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="card-title mb-0">Variations du produit</h5>
                        <span class="badge bg-info">{{ $produit->variations->count() }} variation(s)</span>
                    </div>

                    @if($produit->variations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>SKU</th>
                                        <th>Attributs</th>
                                        <th>Image</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($produit->variations as $variation)
                                        <tr>
                                            <td>{{ $variation->id }}</td>
                                            <td><span class="badge bg-secondary">{{ $variation->sku }}</span></td>
                                            <td>
                                                @if($variation->valeursAttribut->count() > 0)
                                                    @foreach($variation->valeursAttribut as $valeur)
                                                        <span class="badge bg-info">{{ $valeur->attribut->nom }}: {{ $valeur->valeur }}</span>
                                                    @endforeach
                                                @else
                                                    <span class="text-muted">Aucun attribut</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($variation->image)
                                                    <img src="{{ asset('storage/'.$variation->image) }}" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.produits.edit', $produit) }}" class="btn btn-sm btn-warning">
                                                    <em class="icon ni ni-edit"></em>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <em class="icon ni ni-alert-circle"></em>
                            Ce produit n'a pas encore de variations. <a href="{{ route('admin.produits.edit', $produit) }}">Ajoutez-en maintenant</a>.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
