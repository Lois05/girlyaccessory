@extends('admin.layouts.admin')

@section('title', 'Détails de la catégorie')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Détails de la catégorie</h3>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary me-2">
                <em class="icon ni ni-arrow-left"></em> Retour
            </a>
            <a href="{{ route('admin.categories.edit', $categorie->id) }}" class="btn btn-warning">
                <em class="icon ni ni-edit"></em> Modifier
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner">
            <h4>{{ $categorie->nom }}</h4>

            <table class="table table-bordered mt-4">
                <tr>
                    <th style="width: 30%">ID</th>
                    <td>{{ $categorie->id }}</td>
                </tr>
                <tr>
                    <th>Nom</th>
                    <td>{{ $categorie->nom }}</td>
                </tr>
                <tr>
                    <th>Slug</th>
                    <td><code>{{ $categorie->slug }}</code></td>
                </tr>
                <tr>
                    <th>Catégorie parente</th>
                    <td>
                        @if($categorie->parent)
                            <span class="badge bg-info bg-opacity-10 text-info p-2">{{ $categorie->parent->nom }}</span>
                        @else
                            <span class="badge bg-secondary p-2">Catégorie parent</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Ordre d'affichage</th>
                    <td>{{ $categorie->ordre }}</td>
                </tr>
                <tr>
                    <th>Statut</th>
                    <td>
                        @if($categorie->est_active)
                            <span class="badge bg-success p-2">Active</span>
                        @else
                            <span class="badge bg-secondary p-2">Inactive</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Nombre de produits</th>
                    <td>
                        <span class="badge bg-primary p-2">{{ $categorie->produits->count() }}</span>
                    </td>
                </tr>
                <tr>
                    <th>Date création</th>
                    <td>{{ $categorie->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Dernière modification</th>
                    <td>{{ $categorie->updated_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>

            @if($categorie->description)
                <hr>
                <h5>Description</h5>
                <div class="p-3 bg-light rounded">
                    {{ $categorie->description }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
