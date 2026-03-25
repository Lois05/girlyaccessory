@extends('admin.layouts.admin')

@php
use App\Models\Commande;
use App\Models\Avis;
use App\Models\User;
@endphp

@section('title', 'Tableau de bord')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.css">
<style>
    .stat-card {
        transition: transform 0.3s, box-shadow 0.3s;
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .progress-bar-animated {
        animation: progress-bar-stripes 1s linear infinite;
    }
    .trend-up {
        background: rgba(255,255,255,0.2);
        padding: 3px 8px;
        border-radius: 20px;
        font-size: 12px;
    }
    .activity-timeline {
        position: relative;
        padding-left: 30px;
    }
    .activity-timeline::before {
        content: '';
        position: absolute;
        left: 10px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, #667eea, #764ba2);
        border-radius: 2px;
    }
    .activity-item {
        position: relative;
        margin-bottom: 20px;
    }
    .activity-item::before {
        content: '';
        position: absolute;
        left: -24px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #667eea;
        border: 2px solid white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        color: white;
        padding: 25px;
    }
    .quick-action {
        background: rgba(255,255,255,0.1);
        border-radius: 10px;
        padding: 15px;
        transition: background 0.3s;
    }
    .quick-action:hover {
        background: rgba(255,255,255,0.2);
    }
    .pulse-animation {
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.5; }
        100% { opacity: 1; }
    }
</style>
@endpush

@section('content')
<!-- En-tête avec message de bienvenue -->
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">
                <em class="icon ni ni-home me-2"></em>Tableau de bord
            </h3>
            <div class="nk-block-des text-soft">
               <p>{{ now()->format('l d F Y') }} - Bienvenue, {{ auth()->user()->prenom ?? auth()->user()->nom ?? 'Admin' }} !</p>
            </div>
        </div>
        <div class="nk-block-head-content">
            <div class="toggle-wrap nk-block-tools-toggle">
                <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu">
                    <em class="icon ni ni-more-v"></em>
                </a>
                <div class="toggle-expand-content" data-content="pageMenu">
                    <ul class="nk-block-tools g-3">
                        <li>
                            <a href="#" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalRapport">
                                <em class="icon ni ni-download"></em><span>Exporter rapport</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="btn btn-primary" onclick="window.location.reload()">
                                <em class="icon ni ni-refresh"></em><span>Actualiser</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cartes de bienvenue et actions rapides -->
<div class="nk-block">
    <div class="row g-gs">
        <div class="col-lg-8">
            <div class="welcome-card d-flex align-items-center">
                <div class="flex-shrink-0 me-4">
                    <div class="user-avatar xl" style="background: rgba(255,255,255,0.2); color: white;">
                        <em class="icon ni ni-user-alt" style="font-size: 40px;"></em>
                    </div>
                </div>
                <div class="flex-grow-1">
                    <h4 class="text-white mb-2">Bon retour parmi nous, {{ auth()->user()->prenom ?? auth()->user()->nom ?? 'Admin' }} !</h4>
                    <p class="text-white opacity-75 mb-3">Voici ce qui s'est passé depuis votre dernière visite</p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="quick-action">
                                <small class="opacity-75">Nouvelles commandes</small>
                                <h5 class="text-white mb-0">{{ Commande::whereDate('created_at', today())->count() }}</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="quick-action">
                                <small class="opacity-75">Nouveaux avis</small>
                                <h5 class="text-white mb-0">{{ Avis::whereDate('created_at', today())->count() }}</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="quick-action">
                                <small class="opacity-75">Nouveaux clients</small>
                                <h5 class="text-white mb-0">{{ User::whereDate('created_at', today())->where('est_admin', false)->count() }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-bordered stat-card h-100">
                <div class="card-inner">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0 me-3">
                            <div class="stat-icon bg-info bg-opacity-10">
                                <em class="icon ni ni-target text-info fs-3"></em>
                            </div>
                        </div>
                        <div>
                            <h6 class="title">Objectif mensuel</h6>
                            <span class="sub-text">{{ number_format($objectifMensuel, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Progression</span>
                            <span class="fw-bold">{{ $pourcentageAtteint }}%</span>
                        </div>
                        <div class="progress rounded-pill" style="height: 10px;">
                            <div class="progress-bar bg-success progress-bar-animated"
                                 role="progressbar"
                                 style="width: {{ $pourcentageAtteint }}%"
                                 aria-valuenow="{{ $pourcentageAtteint }}"
                                 aria-valuemin="0"
                                 aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <small class="text-muted">Atteint</small>
                            <small class="text-muted">{{ number_format($atteintMensuel, 0, ',', ' ') }} FCFA</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques principales -->
<div class="nk-block mt-4">
    <div class="row g-gs">
        <div class="col-xxl-3 col-md-6">
            <div class="card stat-card h-100" style="background: linear-gradient(145deg, #667eea, #5a67d8);">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="stat-icon bg-white bg-opacity-25">
                                <em class="icon ni ni-cart text-white fs-3"></em>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <span class="text-white opacity-75">Commandes totales</span>
                            <h3 class="text-white mb-0">{{ number_format($totalCommandes, 0, ',', ' ') }}</h3>
                        </div>
                    </div>
                    <div class="mt-3 text-white">
                        <span class="trend-up"><em class="icon ni ni-arrow-long-up"></em> +{{ $evolutionCommandes }}%</span>
                        <span class="opacity-75 ms-2">vs mois dernier</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-md-6">
            <div class="card stat-card h-100" style="background: linear-gradient(145deg, #48bb78, #38a169);">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="stat-icon bg-white bg-opacity-25">
                                <em class="icon ni ni-coin text-white fs-3"></em>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <span class="text-white opacity-75">Chiffre d'affaires</span>
                            <h3 class="text-white mb-0">{{ number_format($chiffreAffaires/1000, 1, ',', ' ') }}K FCFA</h3>
                        </div>
                    </div>
                    <div class="mt-3 text-white">
                        <span class="trend-up"><em class="icon ni ni-arrow-long-up"></em> +{{ $evolutionCA }}%</span>
                        <span class="opacity-75 ms-2">ce mois</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-md-6">
            <div class="card stat-card h-100" style="background: linear-gradient(145deg, #f6ad55, #ed8936);">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="stat-icon bg-white bg-opacity-25">
                                <em class="icon ni ni-users text-white fs-3"></em>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <span class="text-white opacity-75">Clients</span>
                            <h3 class="text-white mb-0">{{ number_format($totalClients, 0, ',', ' ') }}</h3>
                        </div>
                    </div>
                    <div class="mt-3 text-white">
                        <span class="trend-up"><em class="icon ni ni-arrow-long-up"></em> +{{ $evolutionClients }}%</span>
                        <span class="opacity-75 ms-2">nouveaux ce mois</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-md-6">
            <div class="card stat-card h-100" style="background: linear-gradient(145deg, #fc8181, #f56565);">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="stat-icon bg-white bg-opacity-25">
                                <em class="icon ni ni-star text-white fs-3"></em>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <span class="text-white opacity-75">Note moyenne</span>
                            <h3 class="text-white mb-0">{{ number_format($noteMoyenne, 1) }}/5</h3>
                        </div>
                    </div>
                    <div class="mt-3 text-white">
                        <span class="trend-up"><em class="icon ni ni-star-fill"></em> {{ $avisEnAttente }} avis en attente</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques visiteurs -->
<div class="row g-gs mt-4">
    <div class="col-xxl-3 col-md-6">
        <div class="card stat-card h-100" style="background: linear-gradient(145deg, #4299e1, #3182ce);">
            <div class="card-inner">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="stat-icon bg-white bg-opacity-25">
                            <em class="icon ni ni-eye text-white fs-3"></em>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <span class="text-white opacity-75">Visiteurs aujourd'hui</span>
                        <h3 class="text-white mb-0">{{ number_format($visiteursAujourdhui) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xxl-3 col-md-6">
        <div class="card stat-card h-100" style="background: linear-gradient(145deg, #ed64a6, #d53f8c);">
            <div class="card-inner">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="stat-icon bg-white bg-opacity-25">
                            <em class="icon ni ni-calendar text-white fs-3"></em>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <span class="text-white opacity-75">Visiteurs cette semaine</span>
                        <h3 class="text-white mb-0">{{ number_format($visiteursSemaine) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xxl-3 col-md-6">
        <div class="card stat-card h-100" style="background: linear-gradient(145deg, #9f7aea, #805ad5);">
            <div class="card-inner">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="stat-icon bg-white bg-opacity-25">
                            <em class="icon ni ni-calendar-alt text-white fs-3"></em>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <span class="text-white opacity-75">Visiteurs ce mois</span>
                        <h3 class="text-white mb-0">{{ number_format($visiteursMois) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xxl-3 col-md-6">
        <div class="card stat-card h-100" style="background: linear-gradient(145deg, #f6ad55, #dd6b20);">
            <div class="card-inner">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="stat-icon bg-white bg-opacity-25">
                            <em class="icon ni ni-chart text-white fs-3"></em>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <span class="text-white opacity-75">Taux conversion</span>
                        <h3 class="text-white mb-0">{{ $tauxConversion }}%</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Graphiques et analyses -->
<div class="nk-block mt-4">
    <div class="row g-gs">
        <!-- Graphique des commandes -->
        <div class="col-xxl-6 col-lg-6">
            <div class="card card-bordered stat-card">
                <div class="card-inner">
                    <div class="card-title-group">
                        <div class="card-title">
                            <h6 class="title">Évolution des commandes</h6>
                        </div>
                        <div class="card-tools">
                            <ul class="card-tools-nav">
                                <li class="active"><a href="#" onclick="changeChartPeriod('commandes', 'month')">6 mois</a></li>
                                <li><a href="#" onclick="changeChartPeriod('commandes', 'year')">1 an</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="mt-4" style="height: 250px;">
                        <canvas id="commandesChart" style="width:100%; height:100%;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphique du CA -->
        <div class="col-xxl-6 col-lg-6">
            <div class="card card-bordered stat-card">
                <div class="card-inner">
                    <div class="card-title-group">
                        <div class="card-title">
                            <h6 class="title">Chiffre d'affaires (en milliers FCFA)</h6>
                        </div>
                        <div class="card-tools">
                            <ul class="card-tools-nav">
                                <li class="active"><a href="#" onclick="changeChartPeriod('ca', 'month')">6 mois</a></li>
                                <li><a href="#" onclick="changeChartPeriod('ca', 'year')">1 an</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="mt-4" style="height: 250px;">
                        <canvas id="caChart" style="width:100%; height:100%;"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Graphique des visiteurs -->
<div class="nk-block mt-4">
    <div class="row g-gs">
        <div class="col-xxl-6 col-lg-6">
            <div class="card card-bordered stat-card">
                <div class="card-inner">
                    <div class="card-title-group">
                        <div class="card-title">
                            <h6 class="title">Visiteurs (7 derniers jours)</h6>
                        </div>
                    </div>
                    <div class="mt-4" style="height: 250px;">
                        <canvas id="visiteursChart" style="width:100%; height:100%;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pages les plus visitées -->
        <div class="col-xxl-6 col-lg-6">
            <div class="card card-bordered stat-card">
                <div class="card-inner">
                    <div class="card-title-group">
                        <div class="card-title">
                            <h6 class="title">Pages les plus visitées aujourd'hui</h6>
                        </div>
                    </div>
                    <div class="mt-4">
                        <ul class="list-group">
                            @foreach($pagesPopulaires as $page)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $page->page }}
                                <span class="badge bg-primary rounded-pill">{{ $page->total }} vues</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stock et produits -->
<div class="nk-block mt-4">
    <div class="row g-gs">
        <!-- État des stocks -->
        <div class="col-xxl-4 col-lg-4">
            <div class="card card-bordered stat-card h-100">
                <div class="card-inner">
                    <h6 class="title">État des stocks</h6>
                    <div class="mt-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>En rupture</span>
                            <span class="fw-bold text-danger">{{ $produitsRupture }}</span>
                        </div>
                        <div class="progress rounded-pill mb-3" style="height: 8px;">
                            <div class="progress-bar bg-danger" role="progressbar"
                                 style="width: {{ $totalProduits > 0 ? ($produitsRupture/$totalProduits)*100 : 0 }}%"></div>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Stock faible (< 5)</span>
                            <span class="fw-bold text-warning">{{ $produitsFaibleStock }}</span>
                        </div>
                        <div class="progress rounded-pill mb-3" style="height: 8px;">
                            <div class="progress-bar bg-warning" role="progressbar"
                                 style="width: {{ $totalProduits > 0 ? ($produitsFaibleStock/$totalProduits)*100 : 0 }}%"></div>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Bien stockés</span>
                            <span class="fw-bold text-success">{{ $produitsBienStockes }}</span>
                        </div>
                        <div class="progress rounded-pill" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar"
                                 style="width: {{ $totalProduits > 0 ? ($produitsBienStockes/$totalProduits)*100 : 0 }}%"></div>
                        </div>
                    </div>

                    @if($produitsFaibleStock > 0)
                    <div class="mt-3">
                        <a href="{{ route('admin.produits.index') }}?stock=faible" class="btn btn-warning btn-sm">
                            <em class="icon ni ni-alert"></em> Voir les produits en stock faible
                        </a>
                    </div>
                    @endif

                    <hr class="my-4">

                    <h6 class="title mb-3">Top produits vendus</h6>
                    @foreach($topProduits as $index => $produit)
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0 me-3">
                            <div class="user-avatar sm bg-{{ ['primary', 'success', 'warning', 'info', 'danger'][$index] }} bg-opacity-10">
                                <span class="fw-bold">{{ $index + 1 }}</span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <span>{{ Str::limit($produit->nom, 20) }}</span>
                                <span class="fw-bold">{{ $produit->total_vendus }} vendus</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Dernières activités en direct -->
        <div class="col-xxl-4 col-lg-4">
            <div class="card card-bordered stat-card h-100">
                <div class="card-inner">
                    <h6 class="title d-flex align-items-center">
                        Activité en direct
                        <span class="badge bg-success ms-2 pulse-animation">LIVE</span>
                    </h6>
                    <div id="live-activity-feed" class="activity-timeline mt-4" style="max-height: 400px; overflow-y: auto;">
                        @foreach($logsRecents as $log)
                        <div class="activity-item">
                            <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                            <p class="mb-1">
                                <strong>
                                    @switch($log->type)
                                        @case('commande') 🛒 @break
                                        @case('inscription') 👤 @break
                                        @case('paiement') 💰 @break
                                        @case('avis') ⭐ @break
                                        @case('stock') 📦 @break
                                        @default 🔔
                                    @endswitch
                                    {{ $log->message }}
                                </strong>
                            </p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Derniers avis -->
        <div class="col-xxl-4 col-lg-4">
            <div class="card card-bordered stat-card h-100">
                <div class="card-inner">
                    <h6 class="title">Derniers avis</h6>
                    <div class="mt-4">
                        @forelse($derniersAvis as $avi)
                        <div class="d-flex align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-shrink-0 me-3">
                                <div class="user-avatar sm bg-info">
                                    <span>{{ substr($avi->utilisateur->prenom ?? 'C', 0, 1) }}</span>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold">{{ $avi->utilisateur->prenom }} {{ $avi->utilisateur->nom }}</span>
                                    <div>
                                        @for($i = 1; $i <= 5; $i++)
                                            <em class="icon ni ni-star{{ $i <= $avi->note ? '-fill' : '' }} text-warning" style="font-size: 12px;"></em>
                                        @endfor
                                    </div>
                                </div>
                                <p class="mb-0 small">{{ Str::limit($avi->commentaire, 50) }}</p>
                                <small class="text-muted">{{ $avi->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        @empty
                        <p class="text-muted">Aucun avis récent</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dernières commandes avec actions rapides -->
<div class="nk-block mt-4">
    <div class="row g-gs">
        <div class="col-xxl-12">
            <div class="card card-bordered stat-card">
                <div class="card-inner">
                    <div class="card-title-group">
                        <div class="card-title">
                            <h6 class="title">Dernières commandes</h6>
                        </div>
                        <div class="card-tools">
                            <a href="{{ route('admin.commandes.index') }}" class="link">Voir toutes</a>
                        </div>
                    </div>
                    <div class="mt-4">
                        <table class="table table-ulogs">
                            <thead class="table-light">
                                <tr>
                                    <th>N° commande</th>
                                    <th>Client</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="commandes-recentes">
                                @foreach($commandesRecentes as $commande)
                                <tr data-commande-id="{{ $commande->id }}">
                                    <td>#{{ $commande->numero_commande }}</td>
                                    <td>{{ $commande->utilisateur->prenom }} {{ $commande->utilisateur->nom }}</td>
                                    <td>{{ number_format($commande->total, 0, ',', ' ') }} FCFA</td>
                                    <td>
                                        <select class="form-select form-select-sm statut-select" data-commande-id="{{ $commande->id }}" onchange="updateStatut(this)">
                                            <option value="en_attente" {{ $commande->statut == 'en_attente' ? 'selected' : '' }}>⏳ En attente</option>
                                            <option value="en_cours" {{ $commande->statut == 'en_cours' ? 'selected' : '' }}>⚙️ En cours</option>
                                            <option value="expédiée" {{ $commande->statut == 'expédiée' ? 'selected' : '' }}>📦 Expédiée</option>
                                            <option value="livrée" {{ $commande->statut == 'livrée' ? 'selected' : '' }}>✅ Livrée</option>
                                            <option value="annulée" {{ $commande->statut == 'annulée' ? 'selected' : '' }}>❌ Annulée</option>
                                        </select>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.commandes.show', $commande->id) }}" class="btn btn-sm btn-info">
                                            <em class="icon ni ni-eye"></em>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Clients actifs et taux de conversion -->
<div class="nk-block mt-4">
    <div class="row g-gs">
        <div class="col-xxl-6">
            <div class="card card-bordered stat-card">
                <div class="card-inner">
                    <div class="card-title-group">
                        <div class="card-title">
                            <h6 class="title">Clients les plus actifs</h6>
                        </div>
                        <div class="card-tools">
                            <a href="{{ route('admin.clients.index') }}" class="link">Voir tous</a>
                        </div>
                    </div>
                    <div class="mt-4">
                        <table class="table table-ulogs">
                            <thead class="table-light">
                                <tr>
                                    <th>Client</th>
                                    <th>Commandes</th>
                                    <th>Total dépensé</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($clientsActifs as $client)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar xs me-2 bg-primary">
                                                <span>{{ substr($client->prenom ?? 'C', 0, 1) }}{{ substr($client->nom ?? 'L', 0, 1) }}</span>
                                            </div>
                                            <span>{{ $client->prenom }} {{ $client->nom }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $client->commandes_count }}</td>
                                    <td>{{ number_format($client->commandes->sum('total'), 0, ',', ' ') }} FCFA</td>
                                    <td>
                                        <a href="{{ route('admin.clients.show', $client->id) }}" class="btn btn-sm btn-info">
                                            <em class="icon ni ni-eye"></em>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-6">
            <div class="card card-bordered stat-card">
                <div class="card-inner">
                    <div class="card-title-group">
                        <div class="card-title">
                            <h6 class="title">Taux de conversion</h6>
                        </div>
                    </div>
                    <div class="row mt-4 align-items-center">
                        <div class="col-md-6">
                            <div class="text-center">
                                <div class="position-relative d-inline-block">
                                    <canvas id="conversionChart" width="150" height="150"></canvas>
                                    <div class="position-absolute top-50 start-50 translate-middle">
                                        <h3 class="mb-0">{{ $tauxConversion }}%</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Visiteurs aujourd'hui</span>
                                <span class="fw-bold">{{ number_format($visiteursAujourdhui, 0, ',', ' ') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Conversions</span>
                                <span class="fw-bold">{{ $conversions }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Panier moyen</span>
                                <span class="fw-bold">{{ number_format($panierMoyen, 0, ',', ' ') }} FCFA</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span>Taux de conversion</span>
                                <span class="fw-bold text-success">{{ $tauxConversion }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour exporter rapport -->
<div class="modal fade" id="modalRapport" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Exporter un rapport</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Période</label>
                        <select class="form-control">
                            <option>Aujourd'hui</option>
                            <option>Cette semaine</option>
                            <option>Ce mois</option>
                            <option>Ce trimestre</option>
                            <option>Cette année</option>
                            <option>Personnalisée</option>
                        </select>
                    </div>
                    <div class="form-group mt-3">
                        <label class="form-label">Type de rapport</label>
                        <select class="form-control">
                            <option>Commandes</option>
                            <option>Chiffre d'affaires</option>
                            <option>Produits</option>
                            <option>Clients</option>
                            <option>Complet</option>
                        </select>
                    </div>
                    <div class="form-group mt-3">
                        <label class="form-label">Format</label>
                        <div class="d-flex gap-3">
                            <div class="custom-control custom-radio">
                                <input type="radio" id="pdf" name="format" class="custom-control-input" checked>
                                <label class="custom-control-label" for="pdf">PDF</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="excel" name="format" class="custom-control-input">
                                <label class="custom-control-label" for="excel">Excel</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="csv" name="format" class="custom-control-input">
                                <label class="custom-control-label" for="csv">CSV</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary">Exporter</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Graphique des commandes
    const ctx1 = document.getElementById('commandesChart').getContext('2d');
    window.commandesChart = new Chart(ctx1, {
        type: 'line',
        data: {
            labels: {!! json_encode($commandesParMois['labels']) !!},
            datasets: [{
                label: 'Nombre de commandes',
                data: {!! json_encode($commandesParMois['data']) !!},
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                borderWidth: 3,
                pointBackgroundColor: '#667eea',
                pointBorderColor: 'white',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e2b4f',
                    titleColor: 'white',
                    bodyColor: 'rgba(255,255,255,0.8)',
                    borderColor: '#667eea',
                    borderWidth: 1
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: { maxTicksLimit: 5 }
                },
                x: {
                    grid: { display: false },
                    ticks: { maxTicksLimit: 6, maxRotation: 45, minRotation: 45 }
                }
            }
        }
    });

    // Graphique du CA
    const ctx2 = document.getElementById('caChart').getContext('2d');
    window.caChart = new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: {!! json_encode($commandesParMois['labels']) !!},
            datasets: [{
                label: 'CA (milliers FCFA)',
                data: {!! json_encode($caParMois) !!},
                backgroundColor: 'rgba(72, 187, 120, 0.8)',
                borderRadius: 6,
                barPercentage: 0.6,
                categoryPercentage: 0.8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.raw + ' K FCFA';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: {
                        maxTicksLimit: 5,
                        callback: function(value) {
                            return value + 'K';
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { maxTicksLimit: 6, maxRotation: 45, minRotation: 45 }
                }
            }
        }
    });

    // Graphique des visiteurs
    const ctx4 = document.getElementById('visiteursChart').getContext('2d');
    new Chart(ctx4, {
        type: 'line',
        data: {
            labels: {!! json_encode($visiteursParJour->pluck('date')) !!},
            datasets: [{
                label: 'Visiteurs uniques',
                data: {!! json_encode($visiteursParJour->pluck('count')) !!},
                borderColor: '#9f7aea',
                backgroundColor: 'rgba(159, 122, 234, 0.1)',
                borderWidth: 3,
                pointBackgroundColor: '#9f7aea',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });

    // Graphique du taux de conversion
    const ctx3 = document.getElementById('conversionChart').getContext('2d');
    new Chart(ctx3, {
        type: 'doughnut',
        data: {
            labels: ['Conversions', 'Non convertis'],
            datasets: [{
                data: [{{ $tauxConversion }}, {{ 100 - $tauxConversion }}],
                backgroundColor: ['#48bb78', '#f0f2f5'],
                borderWidth: 0,
                cutout: '70%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: { enabled: false }
            }
        }
    });
});

function changeChartPeriod(chartType, period) {
    // Simulation de changement de période
    alert('Changement de période pour ' + chartType + ' : ' + period);
    // À implémenter avec des appels AJAX pour mettre à jour les graphiques
}

function updateStatut(select) {
    const commandeId = select.dataset.commandeId;
    const nouveauStatut = select.value;

    fetch(`/admin/commandes/${commandeId}/statut`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ statut: nouveauStatut })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Notification de succès (optionnelle)
            alert('Statut mis à jour !');
        } else {
            alert('Erreur lors de la mise à jour');
        }
    });
}
</script>
@endpush
