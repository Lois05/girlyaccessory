@extends('admin.layouts.admin')

@section('title', 'Modifier la page')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Modifier la page : {{ $page->titre }}</h3>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">
                <em class="icon ni ni-arrow-left"></em> Retour
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner">
            <form action="{{ route('admin.pages.update', $page->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Titre de la page <span class="text-danger">*</span></label>
                            <input type="text" name="titre" class="form-control @error('titre') is-invalid @enderror" value="{{ old('titre', $page->titre) }}" required>
                            @error('titre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label">Slug</label>
                            <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $page->slug) }}">
                            <small class="form-text text-muted">Laissez vide pour génération automatique</small>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">Contenu <span class="text-danger">*</span></label>
                            <textarea name="contenu" id="contenu" class="form-control @error('contenu') is-invalid @enderror" rows="15" required>{{ old('contenu', $page->contenu) }}</textarea>
                            @error('contenu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="est_active" name="est_active" value="1" {{ old('est_active', $page->est_active) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="est_active">Page active (publiée)</label>
                            </div>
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

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#contenu'))
        .catch(error => {
            console.error(error);
        });
</script>
@endpush
@endsection
