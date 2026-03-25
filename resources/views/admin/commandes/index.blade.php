@extends('admin.layouts.admin')

@section('title', 'Gestion des commandes')

@push('styles')
<style>
    .stat-card {
        background: white;
        border: 1px solid #e5e9f2;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .stat-icon.bg-primary-light { background-color: #e1f0fa; color: #1a5c8c; }
    .stat-icon.bg-success-light { background-color: #e3fcef; color: #0b4b31; }
    .stat-icon.bg-warning-light { background-color: #fff3d8; color: #7a5d00; }
    .stat-icon.bg-danger-light { background-color: #ffe0e3; color: #a12b3a; }

    .badge-status {
        padding: 6px 12px;
        font-size: 0.85rem;
        border-radius: 30px;
        font-weight: 500;
    }
    .badge-status.bg-success {
        background-color: #e3fcef !important;
        color: #0b4b31 !important;
    }
    .badge-status.bg-warning {
        background-color: #fff3d8 !important;
        color: #7a5d00 !important;
    }
    .badge-status.bg-danger {
        background-color: #ffe0e3 !important;
        color: #a12b3a !important;
    }
    .badge-status.bg-info {
        background-color: #e1f0fa !important;
        color: #1a5c8c !important;
    }
    .badge-status.bg-secondary {
        background-color: #e9ecf0 !important;
        color: #4a5b73 !important;
    }

    .action-buttons {
        display: flex;
        gap: 5px;
    }
    .btn-action {
        width: 36px;
        height: 36px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }
    .btn-info-custom {
        background-color: #e1f0fa;
        color: #1a5c8c;
        border: none;
    }
    .btn-info-custom:hover {
        background-color: #1a5c8c;
        color: white;
    }
    .btn-primary-custom {
        background-color: #667eea20;
        color: #667eea;
        border: none;
    }
    .btn-primary-custom:hover {
        background-color: #667eea;
        color: white;
    }
</style>
@endpush

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Commandes</h3>
            <div class="nk-block-des text-soft">
                <p>Suivez et gérez les commandes de vos clients</p>
            </div>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.commandes.create') }}" class="btn btn-primary">
                <em class="icon ni ni-plus-circle"></em><span>Nouvelle commande</span>
            </a>
        </div>
    </div>
</div>

<!-- Statistiques -->
<div class="nk-block">
    <div class="row g-gs">
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="stat-icon bg-primary-light">
                                <em class="icon ni ni-cart fs-3"></em>
                            </div>
                        </div>
                        <div>
                            <span class="sub-text text-muted">Total commandes</span>
                            <h4 class="fw-bold mb-0">{{ \App\Models\Commande::count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="stat-icon bg-success-light">
                                <em class="icon ni ni-check-circle fs-3"></em>
                            </div>
                        </div>
                        <div>
                            <span class="sub-text text-muted">Payées</span>
                            <h4 class="fw-bold mb-0">{{ \App\Models\Commande::where('statut_paiement', 'payé')->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="stat-icon bg-warning-light">
                                <em class="icon ni ni-timer fs-3"></em>
                            </div>
                        </div>
                        <div>
                            <span class="sub-text text-muted">En attente</span>
                            <h4 class="fw-bold mb-0">{{ \App\Models\Commande::where('statut', 'en_attente')->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card stat-card">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="stat-icon bg-danger-light">
                                <em class="icon ni ni-cross-circle fs-3"></em>
                            </div>
                        </div>
                        <div>
                            <span class="sub-text text-muted">Annulées</span>
                            <h4 class="fw-bold mb-0">{{ \App\Models\Commande::where('statut', 'annulée')->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Liste des commandes -->
<div class="nk-block mt-4">
    <div class="card card-bordered">
        <div class="card-inner p-0">
            <div class="table-responsive">
                <table class="datatable table table-hover" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 12%">N° commande</th>
                            <th style="width: 20%">Client</th>
                            <th style="width: 12%">Date</th>
                            <th style="width: 12%">Total</th>
                            <th style="width: 10%">Statut</th>
                            <th style="width: 10%">Paiement</th>
                            <th style="width: 10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($commandes as $commande)
                        <tr>
                            <td>
                                <span class="badge bg-light text-dark p-2">#{{ $commande->numero_commande ?? 'CMD-'.$commande->id }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar sm me-2 bg-primary">
                                        <span>{{ substr($commande->utilisateur->prenom ?? 'C', 0, 1) }}{{ substr($commande->utilisateur->nom ?? 'L', 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <span class="fw-bold">{{ $commande->utilisateur->prenom ?? '' }} {{ $commande->utilisateur->nom ?? '' }}</span>
                                        <br><small class="text-muted">{{ $commande->utilisateur->email ?? '' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold">{{ $commande->created_at->format('d/m/Y') }}</span>
                                <br><small class="text-muted">{{ $commande->created_at->format('H:i') }}</small>
                            </td>
                            <td>
                                <span class="fw-bold text-primary">{{ number_format($commande->total, 0, ',', ' ') }} FCFA</span>
                            </td>
                            <td>
                                @php
                                    $statusClass = match($commande->statut) {
                                        'livrée' => 'success',
                                        'expédiée' => 'info',
                                        'en_attente' => 'warning',
                                        'annulée' => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge badge-status bg-{{ $statusClass }}">
                                    <em class="icon ni ni-{{ $statusClass == 'success' ? 'check-circle' : ($statusClass == 'warning' ? 'timer' : ($statusClass == 'danger' ? 'cross-circle' : 'info')) }} me-1"></em>
                                    {{ $commande->statut }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $paymentClass = match($commande->statut_paiement) {
                                        'payé' => 'success',
                                        'en_attente' => 'warning',
                                        'échoué' => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge badge-status bg-{{ $paymentClass }}">
                                    <em class="icon ni ni-{{ $paymentClass == 'success' ? 'check-circle' : ($paymentClass == 'warning' ? 'timer' : 'cross-circle') }} me-1"></em>
                                    {{ $commande->statut_paiement }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.commandes.show', $commande->id) }}"
                                       class="btn btn-action btn-info-custom"
                                       title="Voir détails">
                                        <em class="icon ni ni-eye"></em>
                                    </a>
                                    <a href="{{ route('admin.commandes.facture', $commande->id) }}"
                                       class="btn btn-action btn-primary-custom"
                                       title="Facture"
                                       target="_blank">
                                        <em class="icon ni ni-file-pdf"></em>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <em class="icon ni ni-cart" style="font-size: 48px; opacity: 0.3;"></em>
                                <h5 class="mt-3">Aucune commande trouvée</h5>
                                <a href="{{ route('admin.commandes.create') }}" class="btn btn-primary mt-2">
                                    <em class="icon ni ni-plus-circle"></em> Créer une commande
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection


