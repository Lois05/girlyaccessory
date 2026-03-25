@extends('admin.layouts.admin')

@section('title', 'Gestion des catégories')

@push('styles')
<style>
    .badge-status {
        padding: 6px 12px;
        font-size: 0.85rem;
        border-radius: 30px;
        font-weight: 500;
    }
    .badge-status.bg-success {
        background-color: #e3fcef !important;
        color: #0b4b31 !important;
    }
    .badge-status.bg-secondary {
        background-color: #e9ecf0 !important;
        color: #4a5b73 !important;
    }
    .badge-parent {
        padding: 4px 10px;
        font-size: 0.8rem;
        border-radius: 20px;
        background-color: #f0f5ff;
        color: #1a5c8c;
    }
    .badge-count {
        background-color: #667eea;
        color: white;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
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
    }
    .dropdown-action-menu .dropdown-item i {
        margin-right: 10px;
        font-size: 1.1rem;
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
</style>
@endpush

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Catégories</h3>
            <div class="nk-block-des text-soft">
                <p>Organisez vos produits avec des catégories et sous-catégories</p>
            </div>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                <em class="icon ni ni-plus-circle"></em><span>Nouvelle catégorie</span>
            </a>
        </div>
    </div>
</div>

<!-- Statistiques -->
<div class="nk-block">
    <div class="row g-gs">
        <div class="col-lg-4 col-sm-6">
            <div class="card" style="background: linear-gradient(145deg, #667eea 0%, #5a67d8 100%);">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <span class="badge bg-white p-3 rounded-circle">
                                <em class="icon ni ni-layers fs-3" style="color: #667eea;"></em>
                            </span>
                        </div>
                        <div>
                            <span class="text-white opacity-75">Total catégories</span>
                            <h4 class="text-white mb-0">{{ $categories->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6">
            <div class="card" style="background: linear-gradient(145deg, #48bb78 0%, #38a169 100%);">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <span class="badge bg-white p-3 rounded-circle">
                                <em class="icon ni ni-check-circle fs-3" style="color: #48bb78;"></em>
                            </span>
                        </div>
                        <div>
                            <span class="text-white opacity-75">Catégories actives</span>
                            <h4 class="text-white mb-0">{{ $categories->where('est_active', true)->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6">
            <div class="card" style="background: linear-gradient(145deg, #4299e1 0%, #3182ce 100%);">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <span class="badge bg-white p-3 rounded-circle">
                                <em class="icon ni ni-grid-sq fs-3" style="color: #4299e1;"></em>
                            </span>
                        </div>
                        <div>
                            <span class="text-white opacity-75">Sous-catégories</span>
                            <h4 class="text-white mb-0">{{ $categories->whereNotNull('categorie_parent_id')->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Liste des catégories -->
<div class="nk-block mt-4">
    <div class="card card-bordered">
        <div class="card-inner p-0">
            <div class="table-responsive">
                <table class="datatable table table-hover" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">ID</th>
                            <th style="width: 25%">Nom</th>
                            <th style="width: 15%">Slug</th>
                            <th style="width: 15%">Parent</th>
                            <th style="width: 10%">Produits</th>
                            <th style="width: 10%">Statut</th>
                            <th style="width: 10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $categorie)
                        <tr>
                            <td><span class="badge bg-light text-dark p-2">#{{ $categorie->id }}</span></td>
                            <td>
                                <div>
                                    <span class="fw-bold">{{ $categorie->nom }}</span>
                                    @if($categorie->description)
                                        <br><small class="text-muted">{{ Str::limit($categorie->description, 50) }}</small>
                                    @endif
                                </div>
                            </td>
                            <td><code>{{ $categorie->slug }}</code></td>
                            <td>
                                @if($categorie->parent)
                                    <span class="badge badge-parent">
                                        <em class="icon ni ni-arrow-right-circle me-1"></em>
                                        {{ $categorie->parent->nom }}
                                    </span>
                                @else
                                    <span class="badge badge-parent" style="background-color: #e9ecf0; color: #4a5b73;">
                                        <em class="icon ni ni-home me-1"></em>
                                        Catégorie parent
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-count">{{ $categorie->produits->count() }}</span>
                            </td>
                            <td>
                                @if($categorie->est_active)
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
                                            <a class="dropdown-item" href="{{ route('admin.categories.edit', $categorie->id) }}">
                                                <em class="icon ni ni-edit"></em> Modifier
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalView{{ $categorie->id }}">
                                                <em class="icon ni ni-eye"></em> Voir détails
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('admin.categories.destroy', $categorie->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Supprimer cette catégorie ? Les produits ne seront pas supprimés mais décatégorisés.')">
                                                    <em class="icon ni ni-trash"></em> Supprimer
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal de détails -->
                        <div class="modal fade" id="modalView{{ $categorie->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">{{ $categorie->nom }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>ID:</strong> {{ $categorie->id }}</p>
                                        <p><strong>Slug:</strong> {{ $categorie->slug }}</p>
                                        <p><strong>Parent:</strong> {{ $categorie->parent->nom ?? 'Aucune (catégorie parent)' }}</p>
                                        <p><strong>Produits dans cette catégorie:</strong> {{ $categorie->produits->count() }}</p>
                                        <p><strong>Statut:</strong> {{ $categorie->est_active ? 'Actif' : 'Inactif' }}</p>
                                        @if($categorie->description)
                                            <hr>
                                            <p><strong>Description:</strong></p>
                                            <p>{{ $categorie->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <em class="icon ni ni-layers" style="font-size: 48px; opacity: 0.3;"></em>
                                <h5 class="mt-3">Aucune catégorie trouvée</h5>
                                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mt-2">
                                    <em class="icon ni ni-plus-circle"></em> Créer une catégorie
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


