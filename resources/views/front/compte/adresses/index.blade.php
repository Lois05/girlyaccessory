@extends('front.layouts.client')

@section('title', 'Mes adresses - Girly\'s Accessory')

@push('styles')
<style>
    .address-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        border: 1px solid #ffe9e9;
        transition: all 0.3s;
        height: 100%;
        position: relative;
    }
    
    .address-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
    }
    
    .address-card.default {
        border: 2px solid var(--rose);
    }
    
    .default-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: var(--rose);
        color: white;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .address-type {
        display: inline-block;
        padding: 5px 15px;
        background: #f0f5ff;
        color: var(--mauve);
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 500;
        margin-bottom: 15px;
    }
    
    .address-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
        border-top: 1px solid #ffe9e9;
        padding-top: 20px;
    }
    
    .address-action {
        flex: 1;
        text-align: center;
        padding: 8px;
        border-radius: 10px;
        transition: all 0.3s;
        text-decoration: none;
        color: #666;
    }
    
    .address-action:hover {
        background: #f8f9fa;
        color: var(--rose);
    }
    
    .address-action i {
        margin-right: 5px;
    }
</style>
@endpush

@section('client-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 mb-0">Mes adresses</h2>
    <a href="{{ route('client.adresses.create') }}" class="btn btn-primary rounded-pill px-4"
       style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none;">
        <i class="fas fa-plus me-2"></i>Ajouter une adresse
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($adresses->count() > 0)
    <div class="row g-4">
        @foreach($adresses as $adresse)
        <div class="col-md-6">
            <div class="address-card {{ $adresse->est_defaut ? 'default' : '' }}">
                @if($adresse->est_defaut)
                    <span class="default-badge">Par défaut</span>
                @endif
                
                <span class="address-type">
                    <i class="fas fa-{{ $adresse->type == 'livraison' ? 'truck' : 'file-invoice' }} me-2"></i>
                    {{ $adresse->type == 'livraison' ? 'Livraison' : 'Facturation' }}
                </span>
                
                <h5 class="mb-1">{{ $adresse->prenom }} {{ $adresse->nom }}</h5>
                <p class="text-muted small mb-2">
                    <i class="fas fa-phone me-1"></i>{{ $adresse->telephone }}
                </p>
                
                <p class="mb-1">{{ $adresse->adresse_ligne1 }}</p>
                @if($adresse->adresse_ligne2)
                    <p class="mb-1">{{ $adresse->adresse_ligne2 }}</p>
                @endif
                <p class="mb-1">{{ $adresse->code_postal }} {{ $adresse->ville }}</p>
                <p class="mb-0">{{ $adresse->pays }}</p>
                
                <div class="address-actions">
                    @if(!$adresse->est_defaut)
                        <form action="{{ route('client.adresses.default', $adresse) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="address-action" title="Définir par défaut">
                                <i class="fas fa-check-circle"></i> Par défaut
                            </button>
                        </form>
                    @endif
                    
                    <a href="{{ route('client.adresses.edit', $adresse) }}" class="address-action">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    
                    <form action="{{ route('client.adresses.destroy', $adresse) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="address-action text-danger" 
                                onclick="return confirm('Supprimer cette adresse ?')">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    <div class="text-center py-5 bg-light rounded-4">
        <i class="fas fa-map-marker-alt fa-4x mb-3" style="color: var(--rose); opacity: 0.5;"></i>
        <h4>Aucune adresse enregistrée</h4>
        <p class="text-muted mb-4">Ajoutez votre première adresse de livraison</p>
        <a href="{{ route('client.adresses.create') }}" class="btn btn-primary btn-lg px-5"
           style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 50px;">
            Ajouter une adresse
        </a>
    </div>
@endif
@endsection