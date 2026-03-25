@extends('admin.layouts.admin')

@section('title', $page->titre)

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">{{ $page->titre }}</h3>
            <div class="nk-block-des text-soft">
                <p>Slug: <code>{{ $page->slug }}</code></p>
            </div>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary me-2">
                <em class="icon ni ni-arrow-left"></em> Retour
            </a>
            <a href="{{ route('admin.pages.edit', $page->id) }}" class="btn btn-warning me-2">
                <em class="icon ni ni-edit"></em> Modifier
            </a>
            <a href="#" class="btn btn-primary" target="_blank">
                <em class="icon ni ni-eye"></em> Voir sur le site
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner">
            <div class="row mb-4">
                <div class="col-md-6">
                    <p><strong>ID:</strong> {{ $page->id }}</p>
                    <p><strong>Titre:</strong> {{ $page->titre }}</p>
                    <p><strong>Slug:</strong> <code>{{ $page->slug }}</code></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Statut:</strong>
                        @if($page->est_active)
                            <span class="badge bg-success">Publiée</span>
                        @else
                            <span class="badge bg-warning">Brouillon</span>
                        @endif
                    </p>
                    <p><strong>Date création:</strong> {{ $page->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Dernière modification:</strong> {{ $page->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <hr>

            <h5>Contenu</h5>
            <div class="p-4 bg-light rounded">
                {!! $page->contenu !!}
            </div>
        </div>
    </div>
</div>
@endsection
