@extends('admin.layouts.admin')

@section('title', 'Valeurs de l\'attribut : ' . $attribut->nom)

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Valeurs de l'attribut : {{ $attribut->nom }}</h3>
            <div class="nk-block-des text-soft">
                <p>Gérez les valeurs pour cet attribut</p>
            </div>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.valeurs-attribut.create', $attribut->id) }}" class="btn btn-primary">
                <em class="icon ni ni-plus"></em><span>Nouvelle valeur</span>
            </a>
            <a href="{{ route('admin.attributs.index') }}" class="btn btn-secondary">
                <em class="icon ni ni-arrow-left"></em><span>Retour</span>
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card">
        <div class="card-inner">
            <table class="datatable table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Valeur</th>
                        @if($attribut->type === 'couleur')
                        <th>Aperçu</th>
                        @endif
                        <th>Ordre</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($valeurs as $valeur)
                    <tr>
                        <td>{{ $valeur->id }}</td>
                        <td>{{ $valeur->valeur }}</td>
                        @if($attribut->type === 'couleur')
                        <td>
                            <span style="display:inline-block; width:30px; height:30px; background-color:{{ $valeur->code_couleur }}; border-radius:4px;"></span>
                            {{ $valeur->code_couleur }}
                        </td>
                        @endif
                        <td>{{ $valeur->ordre }}</td>
                        <td>
                            <a href="{{ route('admin.valeurs-attribut.edit', [$attribut->id, $valeur->id]) }}" class="btn btn-sm btn-warning">
                                <em class="icon ni ni-edit"></em>
                            </a>
                            <form action="{{ route('admin.valeurs-attribut.destroy', [$attribut->id, $valeur->id]) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette valeur ?')">
                                    <em class="icon ni ni-trash"></em>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Aucune valeur trouvée pour cet attribut</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
