@extends('admin.layouts.admin')

@section('title', 'Détails de l\'attribut')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Détails de l'attribut</h3>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.attributs.index') }}" class="btn btn-outline-secondary me-2">
                <em class="icon ni ni-arrow-left"></em> Retour
            </a>
            <a href="{{ route('admin.attributs.edit', $attribut->id) }}" class="btn btn-warning">
                <em class="icon ni ni-edit"></em> Modifier
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner">
            <h4>{{ $attribut->nom }}</h4>

            <table class="table table-bordered mt-4">
                <tr>
                    <th style="width: 30%">ID</th>
                    <td>{{ $attribut->id }}</td>
                </tr>
                <tr>
                    <th>Nom</th>
                    <td>{{ $attribut->nom }}</td>
                </tr>
                <tr>
                    <th>Type</th>
                    <td>
                        <span class="badge bg-info p-2">{{ $attribut->type }}</span>
                    </td>
                </tr>
                <tr>
                    <th>Nombre de valeurs</th>
                    <td>
                        <a href="{{ route('admin.valeurs-attribut.index', $attribut->id) }}" class="btn btn-sm btn-primary">
                            Voir les {{ $attribut->valeurs->count() }} valeurs
                        </a>
                    </td>
                </tr>
                <tr>
                    <th>Date création</th>
                    <td>{{ $attribut->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Dernière modification</th>
                    <td>{{ $attribut->updated_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
