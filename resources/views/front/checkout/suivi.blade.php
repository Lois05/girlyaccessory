@extends('front.layouts.front')

@section('title', 'Suivi commande - Girly\'s Accessory')

@push('styles')
<style>
    .tracking-header {
        background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);
        border-radius: 30px;
        padding: 40px;
        text-align: center;
        margin-bottom: 40px;
    }
    
    .tracking-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--rose);
    }
    
    .status-timeline {
        display: flex;
        justify-content: space-between;
        margin: 60px 0;
        position: relative;
    }
    
    .status-timeline::before {
        content: '';
        position: absolute;
        top: 25px;
        left: 0;
        right: 0;
        height: 2px;
        background: #ffe9e9;
        z-index: 1;
    }
    
    .status-step {
        position: relative;
        z-index: 2;
        text-align: center;
        flex: 1;
    }
    
    .status-icon {
        width: 50px;
        height: 50px;
        background: white;
        border: 2px solid #ffe9e9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        transition: all 0.3s;
    }
    
    .status-step.completed .status-icon {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-color: transparent;
        color: white;
    }
    
    .status-step.active .status-icon {
        border-color: var(--rose);
        color: var(--rose);
        animation: pulse 2s infinite;
    }
    
    .status-label {
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .status-date {
        font-size: 0.8rem;
        color: #999;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="tracking-header" data-aos="fade-down">
        <h1 class="display-5 fw-bold mb-3">Suivi de commande</h1>
        <div class="tracking-number">{{ $commande->numero_commande }}</div>
    </div>
    
    <!-- Timeline statut -->
    @php
        $etapes = [
            'en_attente' => 'Commande reçue',
            'en_cours' => 'En préparation',
            'expédiée' => 'Expédiée',
            'livrée' => 'Livrée'
        ];
        $currentIndex = array_search($commande->statut, array_keys($etapes));
    @endphp
    
    <div class="status-timeline" data-aos="fade-up">
        @foreach($etapes as $key => $label)
            @php
                $index = array_search($key, array_keys($etapes));
                $completed = $index <= $currentIndex;
                $active = $index == $currentIndex;
            @endphp
            <div class="status-step {{ $completed ? 'completed' : '' }} {{ $active ? 'active' : '' }}">
                <div class="status-icon">
                    @switch($key)
                        @case('en_attente') <i class="fas fa-check-circle"></i> @break
                        @case('en_cours') <i class="fas fa-spinner"></i> @break
                        @case('expédiée') <i class="fas fa-truck"></i> @break
                        @case('livrée') <i class="fas fa-home"></i> @break
                    @endswitch
                </div>
                <div class="status-label">{{ $label }}</div>
                <div class="status-date">
                    @if($completed)
                        @if($key == 'en_attente')
                            {{ $commande->created_at->format('d/m/Y H:i') }}
                        @else
                            {{ $commande->updated_at->format('d/m/Y H:i') }}
                        @endif
                    @endif
                </div>
            </div>
        @endforeach
    </div>
    
    <div class="row g-4">
        <!-- Détails commande -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                <h4 class="mb-4">Détails de la commande</h4>
                
                @foreach($commande->articles as $article)
                <div class="d-flex align-items-center py-3 border-bottom">
                    @if($article->variation && $article->variation->produit && $article->variation->produit->image)
                        <img src="{{ asset('storage/'.$article->variation->produit->image) }}" 
                             alt="" style="width: 60px; height: 60px; border-radius: 10px; object-fit: cover; margin-right: 15px;">
                    @endif
                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ $article->variation->produit->nom ?? 'Produit' }}</h6>
                        <small class="text-muted">Quantité: {{ $article->quantite }}</small>
                    </div>
                    <div class="fw-bold">
                        {{ number_format($article->total_ligne, 0, ',', ' ') }} FCFA
                    </div>
                </div>
                @endforeach
                
                <div class="mt-4 pt-4 border-top">
                    <div class="d-flex justify-content-between">
                        <span class="h5">Total</span>
                        <span class="h5" style="color: var(--rose);">{{ number_format($commande->total, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Informations -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
                <h5 class="mb-3">Statut du paiement</h5>
                <p class="mb-0">
                    <span class="badge bg-{{ $commande->statut_paiement == 'payé' ? 'success' : 'warning' }} p-2">
                        {{ $commande->statut_paiement }}
                    </span>
                </p>
            </div>
            
            <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                <h5 class="mb-3">Besoin d'aide ?</h5>
                <p class="text-muted small mb-3">
                    Contactez notre service client pour toute question
                </p>
                <a href="{{ route('contact') }}" class="btn btn-outline-primary w-100 rounded-pill"
                   style="border-color: var(--rose); color: var(--rose);">
                    <i class="fas fa-headset me-2"></i>Nous contacter
                </a>
            </div>
        </div>
    </div>
</div>
@endsection