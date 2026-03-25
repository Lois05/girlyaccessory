@extends('front.layouts.client')

@section('title', 'Tableau de bord - Girly\'s Accessory')

@push('styles')
<style>
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        transition: all 0.3s;
        border: 1px solid #ffe9e9;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 15px;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 5px;
    }

    .stat-label {
        color: #666;
        font-size: 0.9rem;
    }

    .order-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        border: 1px solid #ffe9e9;
        transition: all 0.3s;
    }

    .order-card:hover {
        box-shadow: 0 10px 30px rgba(255,107,157,0.1);
    }

    .order-status {
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .status-en-attente { background: #fff3d8; color: #7a5d00; }
    .status-en-cours { background: #e1f0fa; color: #1a5c8c; }
    .status-expediee { background: #d1e7ff; color: #0b5e9e; }
    .status-livree { background: #e3fcef; color: #0b4b31; }
</style>
@endpush

@section('client-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 mb-0">Bonjour, {{ $user->prenom }} !</h2>
    <span class="text-muted">{{ now()->format('d F Y') }}</span>
</div>

<!-- Statistiques -->
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="stat-card" data-aos="fade-up">
            <div class="stat-icon" style="background: linear-gradient(135deg, #fff5f5, #ffe9e9); color: var(--rose);">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <div class="stat-number">{{ $totalCommandes }}</div>
            <div class="stat-label">Commandes totales</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
            <div class="stat-icon" style="background: linear-gradient(135deg, #f0e5ff, #e5d5ff); color: var(--mauve);">
                <i class="fas fa-coins"></i>
            </div>
            <div class="stat-number">{{ number_format($totalDepense, 0, ',', ' ') }} FCFA</div>
            <div class="stat-label">Dépenses totales</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
            <div class="stat-icon" style="background: linear-gradient(135deg, #ffe9e9, #ffd9d9); color: var(--gold-rose);">
                <i class="fas fa-heart"></i>
            </div>
            <div class="stat-number">{{ $totalFavoris }}</div>
            <div class="stat-label">Favoris</div>
        </div>
    </div>
</div>

<!-- Dernières commandes -->
<div class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Dernières commandes</h3>
        <a href="{{ route('client.commandes.index') }}" class="text-decoration-none" style="color: var(--rose);">
            Voir toutes <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>

    @if($user->commandes->count() > 0)
        <div class="row g-4">
            @foreach($user->commandes as $commande)
            <div class="col-md-4">
                <div class="order-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="fw-bold">#{{ $commande->numero_commande }}</span>
                            <div class="text-muted small">{{ $commande->created_at->format('d/m/Y') }}</div>
                        </div>
                        @php
                            $statusClass = match($commande->statut) {
                                'en_attente' => 'status-en-attente',
                                'en_cours' => 'status-en-cours',
                                'expédiée' => 'status-expediee',
                                'livrée' => 'status-livree',
                                default => 'bg-secondary text-white'
                            };
                        @endphp
                        <span class="order-status {{ $statusClass }}">{{ $commande->statut }}</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold" style="color: var(--rose);">{{ number_format($commande->total, 0, ',', ' ') }} FCFA</span>
                        <a href="{{ route('client.commandes.show', $commande->id) }}"
                           class="btn btn-sm btn-outline-primary rounded-pill px-3"
                           style="border-color: var(--rose); color: var(--rose);">
                            Détails
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5 bg-light rounded-4">
            <i class="fas fa-box-open fa-3x mb-3" style="color: var(--rose); opacity: 0.5;"></i>
            <h5>Aucune commande pour le moment</h5>
            <p class="text-muted mb-3">Découvrez nos produits et passez votre première commande</p>
            <a href="{{ route('boutique') }}" class="btn btn-primary px-4"
               style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 50px;">
                Découvrir la boutique
            </a>
        </div>
    @endif
</div>

<!-- Favoris et Avis -->
<div class="row g-4">
    <!-- Favoris -->
    <div class="col-md-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Mes favoris</h4>
            <a href="{{ route('client.favoris.index') }}" class="text-decoration-none small" style="color: var(--rose);">
                Voir tout
            </a>
        </div>

        @if($user->favoris->count() > 0)
            <div class="list-group">
                @foreach($user->favoris->take(3) as $favori)
                <a href="{{ route('produit.show', $favori->produit->slug) }}"
                   class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3"
                   style="border: 1px solid #ffe9e9; border-radius: 10px; margin-bottom: 10px;">
                    @if($favori->produit->image)
                        <img src="{{ asset('storage/'.$favori->produit->image) }}"
                             alt="{{ $favori->produit->nom }}"
                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 10px;">
                    @else
                        <div style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 10px;"></div>
                    @endif
                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ $favori->produit->nom }}</h6>
                        <small class="text-muted">{{ number_format($favori->produit->prix, 0, ',', ' ') }} FCFA</small>
                    </div>
                </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-4 bg-light rounded-4">
                <p class="text-muted mb-0">Aucun favori</p>
            </div>
        @endif
    </div>

    <!-- Derniers avis -->
    <div class="col-md-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Mes derniers avis</h4>
            <a href="{{ route('client.avis.index') }}" class="text-decoration-none small" style="color: var(--rose);">
                Voir tout
            </a>
        </div>

        @if($user->avis->count() > 0)
            <div class="list-group">
                @foreach($user->avis->take(3) as $avi)
                <div class="list-group-item py-3" style="border: 1px solid #ffe9e9; border-radius: 10px; margin-bottom: 10px;">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="mb-1">{{ $avi->produit->nom }}</h6>
                        <div class="text-warning small">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $avi->note)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                    </div>
                    <p class="text-muted small mb-1">{{ Str::limit($avi->commentaire, 80) }}</p>
                    <small class="text-muted">{{ $avi->created_at->format('d/m/Y') }}</small>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-4 bg-light rounded-4">
                <p class="text-muted mb-0">Aucun avis pour le moment</p>
            </div>
        @endif
    </div>

    <!-- Messagerie -->
<div class="mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Mes messages</h4>
        <a href="{{ route('client.messages.index') }}" class="text-decoration-none small" style="color: var(--rose);">
            Voir tous les messages
        </a>
    </div>
    
    @php
        use App\Models\Conversation;
        $conversation = Conversation::where('client_id', auth()->id())->first();
        $nonLus = $conversation ? $conversation->messagesNonLus(auth()->id()) : 0;
        $dernierMessage = $conversation ? $conversation->dernierMessage : null;
    @endphp
    
    @if($conversation)
        <div class="card border-0 shadow-sm p-3" style="border-radius: 15px;">
            <div class="d-flex align-items-center gap-3">
                <div class="user-avatar" style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--rose), var(--mauve)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="fas fa-headset"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1">Support Girly's</h6>
                    @if($dernierMessage)
                        <p class="text-muted small mb-0">{{ Str::limit($dernierMessage->contenu, 50) }}</p>
                        <small class="text-muted">{{ $dernierMessage->created_at->diffForHumans() }}</small>
                    @else
                        <p class="text-muted small mb-0">Aucun message</p>
                    @endif
                </div>
                @if($nonLus > 0)
                    <span class="badge bg-danger rounded-pill">{{ $nonLus }}</span>
                @endif
                <a href="{{ route('client.messages.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3"
                   style="border-color: var(--rose); color: var(--rose);">
                    Voir
                </a>
            </div>
        </div>
    @else
        <div class="text-center py-4 bg-light rounded-4">
            <p class="text-muted mb-2">Vous n'avez pas encore de conversation</p>
            <a href="{{ route('contact') }}" class="btn btn-primary btn-sm px-4"
               style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 50px;">
                Contacter le support
            </a>
        </div>
    @endif
</div>
</div>
@endsection
