@extends('admin.layouts.admin')

@section('title', 'Gestion des attributs')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">
                <em class="icon ni ni-cc-alt me-2"></em>Attributs
            </h3>
            <div class="nk-block-des text-soft">
                <p>Gérez les attributs (taille, couleur, matière...)</p>
            </div>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.attributs.create') }}" class="btn btn-primary">
                <em class="icon ni ni-plus"></em> Nouvel attribut
            </a>
        </div>
    </div>
</div>

<div class="card card-bordered">
    <div class="card-inner">
        <table class="table table-bordered" id="attributs-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Type</th>
                    <th>Valeurs</th>
                    <th>Date création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attributs as $attribut)
                <tr>
                    <td>{{ $attribut->id }}</td>
                    <td>{{ $attribut->nom }}</td>
                    <td>
                        @if($attribut->type == 'select')
                            <span class="badge bg-primary">Liste déroulante</span>
                        @elseif($attribut->type == 'radio')
                            <span class="badge bg-info">Bouton radio</span>
                        @elseif($attribut->type == 'color')
                            <span class="badge bg-success">Couleur</span>
                        @else
                            <span class="badge bg-secondary">{{ $attribut->type }}</span>
                        @endif
                    </td>
                    <td>
                        @if($attribut->valeurs->count() > 0)
                            @foreach($attribut->valeurs as $valeur)
                                <span class="badge bg-light text-dark me-1 mb-1">
                                    {{ $valeur->valeur }}
                                    @if($valeur->couleur)
                                        <span style="display: inline-block; width: 15px; height: 15px; background-color: {{ $valeur->couleur }}; border-radius: 3px; margin-left: 5px;"></span>
                                    @endif
                                </span>
                            @endforeach
                        @else
                            <span class="text-muted">Aucune valeur</span>
                        @endif
                    </td>
                    <td>{{ $attribut->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.attributs.edit', $attribut) }}" class="btn btn-sm btn-warning">
                            <em class="icon ni ni-edit"></em>
                        </a>
                        <a href="{{ route('admin.valeurs-attribut.index', $attribut) }}" class="btn btn-sm btn-info">
                            <em class="icon ni ni-list"></em> Valeurs
                        </a>
                        <form action="{{ route('admin.attributs.destroy', $attribut) }}" method="POST" style="display: inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet attribut ?')">
                                <em class="icon ni ni-trash"></em>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <em class="icon ni ni-cc-alt fs-3 text-muted"></em>
                        <p class="mt-2">Aucun attribut trouvé</p>
                        <a href="{{ route('admin.attributs.create') }}" class="btn btn-primary mt-2">
                            <em class="icon ni ni-plus"></em> Créer le premier attribut
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
