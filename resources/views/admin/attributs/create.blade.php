@extends('admin.layouts.admin')

@section('title', 'Ajouter un attribut')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Ajouter un attribut</h3>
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
            <form action="{{ route('admin.attributs.store') }}" method="POST">
                @csrf

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Nom de l'attribut <span class="text-danger">*</span></label>
                            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" required>
                            <small class="form-text text-muted">Ex: Taille, Couleur, Matière...</small>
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
                                <option value="texte" {{ old('type') == 'texte' ? 'selected' : '' }}>Texte</option>
                                <option value="nombre" {{ old('type') == 'nombre' ? 'selected' : '' }}>Nombre</option>
                                <option value="selection" {{ old('type') == 'selection' ? 'selected' : '' }}>Sélection</option>
                                <option value="couleur" {{ old('type') == 'couleur' ? 'selected' : '' }}>Couleur</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            <em class="icon ni ni-save"></em> Enregistrer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
