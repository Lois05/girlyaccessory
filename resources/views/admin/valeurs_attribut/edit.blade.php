@extends('admin.layouts.admin')

@section('title', 'Modifier la valeur')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Modifier la valeur</h3>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.valeurs-attribut.index', $attribut->id) }}" class="btn btn-outline-secondary">
                <em class="icon ni ni-arrow-left"></em> Retour
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner">
            <form action="{{ route('admin.valeurs-attribut.update', [$attribut->id, $valeur->id]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Valeur <span class="text-danger">*</span></label>
                            <input type="text" name="valeur" class="form-control @error('valeur') is-invalid @enderror" value="{{ old('valeur', $valeur->valeur) }}" required>
                            @error('valeur')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @if($attribut->type === 'couleur')
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Code couleur (hexadécimal)</label>
                            <input type="color" name="code_couleur" class="form-control form-control-color @error('code_couleur') is-invalid @enderror" value="{{ old('code_couleur', $valeur->code_couleur ?? '#000000') }}">
                            @error('code_couleur')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    @endif

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Ordre d'affichage</label>
                            <input type="number" name="ordre" class="form-control @error('ordre') is-invalid @enderror" value="{{ old('ordre', $valeur->ordre) }}">
                            @error('ordre')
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
