@extends('front.layouts.client')

@section('title', 'Mes commandes - Girly\'s Accessory')

@push('styles')
<style>
    /* ========================================
       VARIABLES ET ANIMATIONS
    ======================================== */
    :root {
        --transition-smooth: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    /* ========================================
       EN-TÊTE
    ======================================== */
    .page-header {
        background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);
        border-radius: 40px;
        padding: 40px;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(255,107,157,0.15);
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,107,157,0.1) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 20s infinite;
    }

    .page-header-content {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark);
        margin: 0;
    }

    .page-title span {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .order-count-badge {
        background: white;
        padding: 10px 25px;
        border-radius: 50px;
        font-size: 1rem;
        box-shadow: 0 10px 20px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }

    .order-count-badge strong {
        color: var(--rose);
        font-size: 1.3rem;
        margin-right: 5px;
    }

    /* ========================================
       CARTES DE COMMANDES
    ======================================== */
    .orders-grid {
        display: flex;
        flex-direction: column;
        gap: 25px;
        margin-bottom: 40px;
    }

    .order-card {
        background: white;
        border-radius: 30px;
        padding: 25px;
        border: 1px solid #ffe9e9;
        transition: var(--transition-smooth);
        box-shadow: 0 10px 30px rgba(255,107,157,0.05);
        position: relative;
        overflow: hidden;
        animation: slideIn 0.5s ease-out;
    }

    .order-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(255,107,157,0.15);
        border-color: transparent;
    }

    .order-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        opacity: 0;
        transition: opacity 0.3s;
    }

    .order-card:hover::before {
        opacity: 1;
    }

    /* En-tête de commande */
    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #ffe9e9;
        flex-wrap: wrap;
        gap: 15px;
    }

    .order-number {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .order-number h3 {
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
        color: var(--dark);
    }

    .order-number h3 span {
        color: var(--rose);
    }

    .order-date {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #999;
        font-size: 0.9rem;
        background: #f8f9fa;
        padding: 5px 15px;
        border-radius: 30px;
    }

    .order-date i {
        color: var(--rose);
    }

    /* Statut */
    .order-status {
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 5px 10px rgba(0,0,0,0.05);
    }

    .status-en_attente { 
        background: #fff3d8; 
        color: #7a5d00; 
    }
    .status-en_cours { 
        background: #e1f0fa; 
        color: #1a5c8c; 
    }
    .status-expédiée { 
        background: #d1e7ff; 
        color: #0b5e9e; 
    }
    .status-livrée { 
        background: #e3fcef; 
        color: #0b4b31; 
    }
    .status-annulée { 
        background: #ffe0e3; 
        color: #a12b3a; 
    }

    /* ========================================
       ARTICLES DE LA COMMANDE
    ======================================== */
    .order-items {
        margin: 20px 0;
        background: #f8f9fa;
        border-radius: 20px;
        padding: 15px;
    }

    .order-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: white;
        border-radius: 15px;
        margin-bottom: 10px;
        transition: var(--transition-smooth);
        border: 1px solid #ffe9e9;
    }

    .order-item:last-child {
        margin-bottom: 0;
    }

    .order-item:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(255,107,157,0.1);
        border-color: transparent;
    }

    .item-image {
        width: 70px;
        height: 70px;
        border-radius: 15px;
        overflow: hidden;
        border: 2px solid white;
        box-shadow: 0 5px 15px rgba(255,107,157,0.2);
        flex-shrink: 0;
    }

    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .item-details {
        flex: 2;
    }

    .item-name {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 5px;
    }

    .item-variation {
        font-size: 0.8rem;
        color: #999;
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    .variation-badge {
        background: #f0f5ff;
        color: var(--mauve);
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.7rem;
    }

    .item-pricing {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        min-width: 150px;
    }

    .item-price {
        font-weight: 600;
        color: var(--dark);
    }

    .item-price span {
        color: var(--rose);
        font-weight: 700;
    }

    .item-quantity {
        font-size: 0.9rem;
        color: #999;
    }

    .item-subtotal {
        font-weight: 700;
        color: var(--rose);
        font-size: 1.1rem;
    }

    /* Résumé */
    .order-summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 2px dashed #ffe9e9;
        flex-wrap: wrap;
        gap: 20px;
    }

    .summary-left {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .items-count {
        background: #f8f9fa;
        padding: 8px 15px;
        border-radius: 30px;
        color: #666;
    }

    .items-count i {
        color: var(--rose);
        margin-right: 5px;
    }

    .items-count strong {
        color: var(--rose);
        margin: 0 3px;
    }

    .summary-right {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .total-label {
        color: #999;
        font-size: 0.9rem;
    }

    .total-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--rose);
    }

    .order-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .action-btn {
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 2px solid transparent;
        cursor: pointer;
        font-size: 0.9rem;
    }

    .action-btn-primary {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        box-shadow: 0 5px 15px rgba(255,107,157,0.3);
    }

    .action-btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(255,107,157,0.4);
    }

    .action-btn-outline {
        background: white;
        color: var(--rose);
        border-color: var(--rose);
    }

    .action-btn-outline:hover {
        background: var(--rose);
        color: white;
        transform: translateY(-3px);
    }

    .action-btn-danger {
        background: white;
        color: #dc3545;
        border-color: #dc3545;
    }

    .action-btn-danger:hover {
        background: #dc3545;
        color: white;
        transform: translateY(-3px);
    }

    .action-btn-outline-danger {
        background: white;
        color: #dc3545;
        border-color: #dc3545;
    }

    .action-btn-outline-danger:hover {
        background: #dc3545;
        color: white;
        transform: translateY(-3px);
    }

    /* ========================================
       PAGINATION
    ======================================== */
    .pagination-wrapper {
        margin-top: 40px;
        background: white;
        border-radius: 30px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }

    .pagination-info {
        text-align: center;
        margin-bottom: 20px;
        color: #666;
        font-size: 0.95rem;
        padding-bottom: 15px;
        border-bottom: 2px solid #ffe9e9;
    }

    .pagination-info strong {
        color: var(--rose);
        font-size: 1.1rem;
        font-weight: 700;
        margin: 0 3px;
    }

    .pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 45px;
        height: 45px;
        padding: 0 12px;
        border-radius: 15px;
        background: white;
        border: 2px solid #ffe9e9;
        color: var(--dark);
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 1rem;
        box-shadow: 0 5px 10px rgba(255,107,157,0.05);
    }

    .page-link:hover {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-color: transparent;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(255,107,157,0.3);
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-color: transparent;
        color: white;
        font-weight: 600;
        box-shadow: 0 10px 20px rgba(255,107,157,0.3);
    }

    .page-item.disabled .page-link {
        background: #f8f9fa;
        border-color: #ffe9e9;
        color: #ccc;
        cursor: not-allowed;
        pointer-events: none;
        opacity: 0.7;
        box-shadow: none;
    }

    /* ========================================
       ÉTAT VIDE
    ======================================== */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 40px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }

    .empty-state i {
        font-size: 5rem;
        color: var(--rose);
        opacity: 0.3;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 2rem;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #666;
        margin-bottom: 30px;
    }

    .empty-state-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        padding: 15px 40px;
        border-radius: 50px;
        font-size: 1.1rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
    }

    .empty-state-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(255,107,157,0.3);
    }

    /* ========================================
       MODAL
    ======================================== */
    .modal-content {
        border-radius: 30px;
        border: none;
        overflow: hidden;
    }

    .modal-body {
        padding: 40px;
    }

    .modal-header {
        border: none;
        padding-bottom: 0;
    }

    /* ========================================
       NOTIFICATIONS
    ======================================== */
    .alert {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        animation: slideInRight 0.3s;
        border: none;
    }

    .alert-success {
        background: #e3fcef;
        color: #0b4b31;
        border-left: 4px solid #48bb78;
    }

    .alert-danger {
        background: #ffe0e3;
        color: #a12b3a;
        border-left: 4px solid #f56565;
    }

    .alert i {
        margin-right: 10px;
    }

    /* ========================================
       RESPONSIVE
    ======================================== */
    @media (max-width: 992px) {
        .order-summary {
            flex-direction: column;
            align-items: flex-start;
        }

        .summary-right {
            width: 100%;
            justify-content: space-between;
        }
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 30px 20px;
        }

        .page-title {
            font-size: 1.8rem;
        }

        .order-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .order-item {
            flex-direction: column;
            align-items: flex-start;
        }

        .item-image {
            width: 100%;
            height: 150px;
        }

        .item-pricing {
            align-items: flex-start;
            width: 100%;
            margin-left: 0;
        }

        .order-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .action-btn {
            flex: 1;
            justify-content: center;
        }

        .page-link {
            min-width: 38px;
            height: 38px;
            font-size: 0.9rem;
            padding: 0 8px;
        }
    }
</style>
@endpush

@section('client-content')
<!-- En-tête -->
<div class="page-header" data-aos="fade-down">
    <div class="page-header-content">
        <h1 class="page-title">
            Mes <span>commandes</span>
        </h1>
        <div class="order-count-badge">
            <strong>{{ $commandes->total() }}</strong> commande(s)
        </div>
    </div>
</div>

@if($commandes->count() > 0)
    <div class="orders-grid">
        @foreach($commandes as $commande)
        <div class="order-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
            <!-- En-tête de la commande -->
            <div class="order-header">
                <div class="order-number">
                    <h3>Commande <span>#{{ $commande->numero_commande }}</span></h3>
                    <div class="order-date">
                        <i class="far fa-calendar-alt"></i>
                        {{ $commande->created_at->format('d/m/Y') }}
                        <i class="far fa-clock ms-2"></i>
                        {{ $commande->created_at->format('H:i') }}
                    </div>
                </div>
                
                @php
                    $statusClass = match($commande->statut) {
                        'en_attente' => 'status-en_attente',
                        'en_cours' => 'status-en_cours',
                        'expédiée' => 'status-expédiée',
                        'livrée' => 'status-livrée',
                        'annulée' => 'status-annulée',
                        default => 'bg-secondary text-white'
                    };
                    
                    $statusIcon = match($commande->statut) {
                        'en_attente' => 'fa-clock',
                        'en_cours' => 'fa-spinner',
                        'expédiée' => 'fa-truck',
                        'livrée' => 'fa-check-circle',
                        'annulée' => 'fa-times-circle',
                        default => 'fa-circle'
                    };
                @endphp
                
                <span class="order-status {{ $statusClass }}">
                    <i class="fas {{ $statusIcon }}"></i>
                    {{ ucfirst($commande->statut) }}
                </span>
            </div>
            
            <!-- Liste des articles -->
            <div class="order-items">
                @forelse($commande->articles as $article)
                <div class="order-item">
                    <div class="item-image">
                        @if($article->variation && $article->variation->produit && $article->variation->produit->image)
                            <img src="{{ asset('storage/'.$article->variation->produit->image) }}" 
                                 alt="{{ $article->variation->produit->nom ?? 'Produit' }}">
                        @else
                            <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #f8f9fa, #e9ecef); display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-image" style="color: #ccc;"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="item-details">
                        <div class="item-name">
                            {{ $article->variation->produit->nom ?? 'Produit' }}
                            @if($article->variation && $article->variation->produit && $article->variation->produit->sku)
                                <small class="text-muted">({{ $article->variation->produit->sku }})</small>
                            @endif
                        </div>
                        
                        @if($article->variation && $article->variation->valeursAttribut && $article->variation->valeursAttribut->count() > 0)
                        <div class="item-variation">
                            @foreach($article->variation->valeursAttribut as $valeur)
                                <span class="variation-badge">{{ $valeur->valeur ?? 'N/A' }}</span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    
                    <div class="item-pricing">
                        <div class="item-price">
                            <span>{{ number_format($article->prix_unitaire ?? 0, 0, ',', ' ') }} FCFA</span> × {{ $article->quantite ?? 1 }}
                        </div>
                        <div class="item-subtotal">
                            {{ number_format(($article->prix_unitaire ?? 0) * ($article->quantite ?? 1), 0, ',', ' ') }} FCFA
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="fas fa-box-open fa-2x mb-2" style="color: #ccc;"></i>
                    <p class="text-muted">Aucun article dans cette commande</p>
                </div>
                @endforelse
            </div>
            
            <!-- Résumé et actions -->
            <div class="order-summary">
                <div class="summary-left">
                    <span class="items-count">
                        <i class="fas fa-box"></i>
                        <strong>{{ $commande->articles->count() ?? 0 }}</strong> article(s)
                    </span>
                </div>
                
                <div class="summary-right">
                    <div>
                        <span class="total-label">Total</span>
                        <div class="total-value">{{ number_format($commande->total ?? 0, 0, ',', ' ') }} FCFA</div>
                    </div>
                    
                    <div class="order-actions">
                        <a href="{{ route('client.commandes.show', $commande->id) }}" 
                           class="action-btn action-btn-primary">
                            <i class="fas fa-eye"></i>
                            Détails
                        </a>
                        
                        @if(in_array($commande->statut, ['en_attente', 'en_cours']))
                            <button type="button" class="action-btn action-btn-danger" 
                                    onclick="openCancelModal('{{ $commande->id }}', '{{ $commande->numero_commande }}')">
                                <i class="fas fa-times"></i>
                                Annuler
                            </button>
                        @endif
                        
                        <!-- Bouton supprimer pour toutes les commandes -->
                        <button type="button" class="action-btn action-btn-outline-danger" 
                                onclick="openDeleteModal('{{ $commande->id }}', '{{ $commande->numero_commande }}')">
                            <i class="fas fa-trash"></i>
                            Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($commandes->hasPages())
    <div class="pagination-wrapper">
        <div class="pagination-info">
            Affichage <strong>{{ $commandes->firstItem() }}</strong> à <strong>{{ $commandes->lastItem() }}</strong> 
            sur <strong>{{ $commandes->total() }}</strong> commandes
        </div>
        
        <ul class="pagination">
            @if ($commandes->onFirstPage())
                <li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-left"></i></span></li>
            @else
                <li class="page-item"><a class="page-link" href="{{ $commandes->previousPageUrl() }}"><i class="fas fa-chevron-left"></i></a></li>
            @endif

            @foreach ($commandes->getUrlRange(1, $commandes->lastPage()) as $page => $url)
                @if ($page == $commandes->currentPage())
                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endif
            @endforeach

            @if ($commandes->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $commandes->nextPageUrl() }}"><i class="fas fa-chevron-right"></i></a></li>
            @else
                <li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-right"></i></span></li>
            @endif
        </ul>
    </div>
    @endif
@else
    <!-- État vide -->
    <div class="empty-state">
        <i class="fas fa-box-open"></i>
        <h3>Aucune commande pour le moment</h3>
        <p class="text-muted">Découvrez nos produits et passez votre première commande</p>
        <a href="{{ route('boutique') }}" class="empty-state-btn">
            <i class="fas fa-store me-2"></i>
            Découvrir la boutique
        </a>
    </div>
@endif

<!-- Modal d'annulation -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-5">
                <div class="mb-4">
                    <div style="width: 80px; height: 80px; background: #ffe0e3; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="fas fa-exclamation-triangle fa-3x" style="color: #dc3545;"></i>
                    </div>
                </div>
                <h3 class="mb-3">Annuler la commande ?</h3>
                <p class="text-muted mb-4" id="cancelMessage">
                    Êtes-vous sûr de vouloir annuler cette commande ?
                </p>
                
                <form id="cancelForm" method="POST">
                    @csrf
                    <div class="d-flex gap-3">
                        <button type="button" class="btn btn-outline-secondary flex-grow-1 py-3" data-bs-dismiss="modal">
                            Non, conserver
                        </button>
                        <button type="submit" class="btn btn-danger flex-grow-1 py-3">
                            Oui, annuler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-5">
                <div class="mb-4">
                    <div style="width: 80px; height: 80px; background: #ffe0e3; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="fas fa-trash-alt fa-3x" style="color: #dc3545;"></i>
                    </div>
                </div>
                <h3 class="mb-3">Supprimer la commande ?</h3>
                <p class="text-muted mb-4" id="deleteMessage">
                    Cette action supprimera définitivement la commande de votre historique.
                </p>
                
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex gap-3">
                        <button type="button" class="btn btn-outline-secondary flex-grow-1 py-3" data-bs-dismiss="modal">
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-danger flex-grow-1 py-3">
                            Supprimer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Ouvrir le modal d'annulation
function openCancelModal(commandeId, numeroCommande) {
    document.getElementById('cancelMessage').innerHTML = `Êtes-vous sûr de vouloir annuler la commande <strong>#${numeroCommande}</strong> ?<br>Cette action est irréversible.`;
    document.getElementById('cancelForm').action = `/compte/commandes/${commandeId}/annuler`;
    new bootstrap.Modal(document.getElementById('cancelModal')).show();
}

// Ouvrir le modal de suppression
function openDeleteModal(commandeId, numeroCommande) {
    document.getElementById('deleteMessage').innerHTML = `Êtes-vous sûr de vouloir supprimer la commande <strong>#${numeroCommande}</strong> de votre historique ?<br>Cette action est irréversible.`;
    document.getElementById('deleteForm').action = `/compte/commandes/${commandeId}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// Afficher les notifications
@if(session('success'))
    showNotification('{{ session('success') }}', 'success');
@endif

@if(session('error'))
    showNotification('{{ session('error') }}', 'danger');
@endif

function showNotification(message, type) {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type}`;
    toast.innerHTML = `
        <div class="d-flex align-items-center gap-2">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} fa-lg"></i>
            <span>${message}</span>
        </div>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s';
        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
                window.location.reload();
            }
        }, 300);
    }, 2000);
}
</script>
@endpush