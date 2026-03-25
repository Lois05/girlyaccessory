@extends('admin.layouts.admin')

@section('title', 'Modifier l\'attribut')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Modifier l'attribut : {{ $attribut->nom }}</h3>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.attributs.index') }}" class="btn btn-outline-secondary">
                <em class="icon ni ni-arrow-left"></em> Retour
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner">
            <form action="{{ route('admin.attributs.update', $attribut->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Nom de l'attribut <span class="text-danger">*</span></label>
                            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom', $attribut->nom) }}" required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Type d'attribut <span class="text-danger">*</span></label>
                            <select name="type" class="form-control @error('type') is-invalid @enderror" required>
                                <option value="">Sélectionner un type</option>
                                <option value="texte" {{ old('type', $attribut->type) == 'texte' ? 'selected' : '' }}>Texte</option>
                                <option value="nombre" {{ old('type', $attribut->type) == 'nombre' ? 'selected' : '' }}>Nombre</option>
                                <option value="selection" {{ old('type', $attribut->type) == 'selection' ? 'selected' : '' }}>Sélection</option>
                                <option value="couleur" {{ old('type', $attribut->type) == 'couleur' ? 'selected' : '' }}>Couleur</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            <em class="icon ni ni-save"></em> Mettre à jour
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
