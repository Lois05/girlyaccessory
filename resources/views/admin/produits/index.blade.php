@extends('admin.layouts.admin')

@section('title', 'Gestion des produits')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
    .product-image-container {
        width: 60px;
        height: 60px;
        overflow: hidden;
        border-radius: 8px;
        border: 1px solid #e5e9f2;
        background-color: #f8f9fc;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.2s;
    }
    .product-image:hover {
        transform: scale(2);
        z-index: 1000;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .product-image-placeholder {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #8392a5;
        border: 1px dashed #d3d9e6;
    }
    .badge-stock, .badge-status {
        padding: 6px 12px;
        font-size: 0.85rem;
        border-radius: 30px;
        font-weight: 500;
    }
    .badge-stock.bg-success, .badge-status.bg-success {
        background-color: #e3fcef !important;
        color: #0b4b31 !important;
    }
    .badge-stock.bg-warning, .badge-status.bg-warning {
        background-color: #fff3d8 !important;
        color: #7a5d00 !important;
    }
    .badge-stock.bg-danger, .badge-status.bg-danger {
        background-color: #ffe0e3 !important;
        color: #a12b3a !important;
    }
    .badge-status.bg-secondary {
        background-color: #e9ecf0 !important;
        color: #4a5b73 !important;
    }
    .dropdown-action-menu {
        min-width: 180px;
        padding: 8px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        border-radius: 12px;
    }
    .dropdown-action-menu .dropdown-item {
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 4px;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .dropdown-action-menu .dropdown-item i {
        font-size: 1.1rem;
        width: 20px;
    }
    .dropdown-action-menu .dropdown-item:hover {
        background-color: #f0f5ff;
    }
    .dropdown-action-menu .dropdown-divider {
        margin: 8px 0;
    }
    .dropdown-action-menu .text-danger:hover {
        background-color: #ffe0e3;
        color: #dc3545 !important;
    }
    .table > :not(caption) > * > * {
        vertical-align: middle;
    }
</style>
@endpush

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">
                <em class="icon ni ni-box me-2"></em>Catalogue produits
            </h3>
            <div class="nk-block-des text-soft">
                <p>Vous avez <strong class="text-primary">{{ $produits->count() }}</strong> produits dans votre catalogue</p>
            </div>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.produits.create') }}" class="btn btn-primary">
                <em class="icon ni ni-plus-circle"></em><span>Nouveau produit</span>
            </a>
        </div>
    </div>
</div>

<!-- Statistiques -->
<div class="nk-block">
    <div class="row g-gs">
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card" style="background: linear-gradient(145deg, #667eea 0%, #5a67d8 100%);">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <span class="badge bg-white p-3 rounded-circle">
                                <em class="icon ni ni-box fs-3" style="color: #667eea;"></em>
                            </span>
                        </div>
                        <div>
                            <span class="text-white opacity-75">Total produits</span>
                            <h4 class="text-white mb-0">{{ $produits->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card" style="background: linear-gradient(145deg, #48bb78 0%, #38a169 100%);">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <span class="badge bg-white p-3 rounded-circle">
                                <em class="icon ni ni-check-circle fs-3" style="color: #48bb78;"></em>
                            </span>
                        </div>
                        <div>
                            <span class="text-white opacity-75">En stock</span>
                            <h4 class="text-white mb-0">{{ \App\Models\Produit::where('stock', '>', 0)->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card" style="background: linear-gradient(145deg, #ed8936 0%, #dd6b20 100%);">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <span class="badge bg-white p-3 rounded-circle">
                                <em class="icon ni ni-alert-circle fs-3" style="color: #ed8936;"></em>
                            </span>
                        </div>
                        <div>
                            <span class="text-white opacity-75">Stock faible</span>
                            <h4 class="text-white mb-0">{{ \App\Models\Produit::where('stock', '>', 0)->where('stock', '<', 5)->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card" style="background: linear-gradient(145deg, #f56565 0%, #e53e3e 100%);">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <span class="badge bg-white p-3 rounded-circle">
                                <em class="icon ni ni-cross-circle fs-3" style="color: #f56565;"></em>
                            </span>
                        </div>
                        <div>
                            <span class="text-white opacity-75">En rupture</span>
                            <h4 class="text-white mb-0">{{ \App\Models\Produit::where('stock', 0)->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Liste des produits -->
<div class="nk-block mt-4">
    <div class="card card-bordered">
        <div class="card-inner p-0">
            <div class="table-responsive">
                <table class="datatable table table-hover" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">ID</th>
                            <th style="width: 8%">Image</th>
                            <th style="width: 22%">Produit</th>
                            <th style="width: 12%">Catégorie</th>
                            <th style="width: 10%">Prix</th>
                            <th style="width: 10%">Stock</th>
                            <th style="width: 8%">Statut</th>
                            <th style="width: 10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produits as $produit)
                        <tr>
                            <td><span class="badge bg-light text-dark p-2">#{{ $produit->id }}</span></td>
                           <td>
    @if($produit->image_url)
        <div class="product-image-container">
            <img src="{{ $produit->image_url }}"
                 alt="{{ $produit->nom }}"
                 class="product-image"
                 loading="lazy"
                 onerror="this.onerror=null; this.closest('td').innerHTML='<div class=\'product-image-placeholder\'><em class=\'icon ni ni-image\'></em></div>';">
        </div>
    @else
        <div class="product-image-placeholder">
            <em class="icon ni ni-image"></em>
        </div>
    @endif
</td>
                            <td>
                                <div>
                                    <span class="fw-bold">{{ $produit->nom }}</span>
                                    <br><small class="text-muted">{{ $produit->sku }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info bg-opacity-10 text-info p-2">
                                    <em class="icon ni ni-layers me-1"></em>
                                    {{ $produit->categorie->nom ?? 'Non catégorisé' }}
                                </span>
                            </td>
                            <td>
                                <div>
                                    <span class="fw-bold text-primary">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                                    @if($produit->prix_comparaison)
                                        <br><small class="text-muted"><del>{{ number_format($produit->prix_comparaison, 0, ',', ' ') }} FCFA</del></small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($produit->stock > 10)
                                    <span class="badge badge-stock bg-success">
                                        <em class="icon ni ni-check-circle me-1"></em>{{ $produit->stock }} en stock
                                    </span>
                                @elseif($produit->stock > 0)
                                    <span class="badge badge-stock bg-warning">
                                        <em class="icon ni ni-alert-circle me-1"></em>{{ $produit->stock }} en stock
                                    </span>
                                @else
                                    <span class="badge badge-stock bg-danger">
                                        <em class="icon ni ni-cross-circle me-1"></em>Rupture
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($produit->est_active)
                                    <span class="badge badge-status bg-success">
                                        <em class="icon ni ni-check-circle me-1"></em>Actif
                                    </span>
                                @else
                                    <span class="badge badge-status bg-secondary">
                                        <em class="icon ni ni-cross-circle me-1"></em>Inactif
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <em class="icon ni ni-more-h"></em> Actions
                                    </button>
                                    <ul class="dropdown-menu dropdown-action-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.produits.edit', $produit->id) }}">
                                                <em class="icon ni ni-edit"></em> Modifier
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalView{{ $produit->id }}">
                                                <em class="icon ni ni-eye"></em> Aperçu
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('admin.produits.destroy', $produit->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ? Cette action est irréversible.')">
                                                    <em class="icon ni ni-trash"></em> Supprimer
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal d'aperçu -->
                        <div class="modal fade" id="modalView{{ $produit->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">{{ $produit->nom }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                @if($produit->image && Storage::disk('public')->exists($produit->image))
                                                    <img src="{{ asset('storage/'.$produit->image) }}" class="img-fluid rounded" alt="">
                                                @else
                                                    <div class="bg-light p-5 text-center rounded">
                                                        <em class="icon ni ni-image fs-1"></em>
                                                        <p class="mt-2">Aucune image</p>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="col-md-8">
                                                <p><strong>SKU:</strong> {{ $produit->sku }}</p>
                                                <p><strong>Prix:</strong> {{ number_format($produit->prix, 0, ',', ' ') }} FCFA</p>
                                                @if($produit->prix_comparaison)
                                                    <p><strong>Prix barré:</strong> <del>{{ number_format($produit->prix_comparaison, 0, ',', ' ') }} FCFA</del></p>
                                                @endif
                                                <p><strong>Stock:</strong> {{ $produit->stock }}</p>
                                                <p><strong>Catégorie:</strong> {{ $produit->categorie->nom ?? 'Non catégorisé' }}</p>
                                                <p><strong>Statut:</strong> {{ $produit->est_active ? 'Actif' : 'Inactif' }}</p>
                                                <hr>
                                                <p><strong>Description:</strong></p>
                                                <p>{{ $produit->description }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <em class="icon ni ni-box" style="font-size: 48px; opacity: 0.3;"></em>
                                <h5 class="mt-3">Aucun produit trouvé</h5>
                                <p>Commencez par ajouter votre premier produit</p>
                                <a href="{{ route('admin.produits.create') }}" class="btn btn-primary mt-2">
                                    <em class="icon ni ni-plus-circle"></em> Ajouter un produit
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection


