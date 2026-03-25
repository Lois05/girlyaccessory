@extends('admin.layouts.admin')

@section('title', 'Détails de la valeur')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Détails de la valeur</h3>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.valeurs-attribut.index', $attribut->id) }}" class="btn btn-outline-secondary me-2">
                <em class="icon ni ni-arrow-left"></em> Retour
            </a>
            <a href="{{ route('admin.valeurs-attribut.edit', [$attribut->id, $valeur->id]) }}" class="btn btn-warning">
                <em class="icon ni ni-edit"></em> Modifier
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner">
            <h4>Valeur pour l'attribut : {{ $attribut->nom }}</h4>

            <table class="table table-bordered mt-4">
                <tr>
                    <th style="width: 30%">ID</th>
                    <td>{{ $valeur->id }}</td>
                </tr>
                <tr>
                    <th>Attribut</th>
                    <td>{{ $attribut->nom }} ({{ $attribut->type }})</td>
                </tr>
                <tr>
                    <th>Valeur</th>
                    <td>{{ $valeur->valeur }}</td>
                </tr>
                @if($attribut->type === 'couleur')
                <tr>
                    <th>Code couleur</th>
                    <td>
                        <span style="display:inline-block; width:30px; height:30px; background-color:{{ $valeur->code_couleur }}; border-radius:4px; vertical-align:middle;"></span>
                        {{ $valeur->code_couleur }}
                    </td>
                </tr>
                @endif
                <tr>
                    <th>Ordre</th>
                    <td>{{ $valeur->ordre }}</td>
                </tr>
                <tr>
                    <th>Date création</th>
                    <td>{{ $valeur->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
