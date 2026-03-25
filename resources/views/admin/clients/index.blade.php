@extends('admin.layouts.admin')

@section('title', 'Gestion des clients')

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
    .stat-icon.bg-purple-light { background-color: #f0e5ff; color: #764ba2; }
    .stat-icon.bg-success-light { background-color: #e3fcef; color: #0b4b31; }
    .stat-icon.bg-warning-light { background-color: #fff3d8; color: #7a5d00; }
    .stat-icon.bg-info-light { background-color: #e1f0fa; color: #1a5c8c; }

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
        border: none;
        transition: all 0.2s;
    }
    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    .btn-info-custom {
        background-color: #e1f0fa;
        color: #1a5c8c;
    }
    .btn-info-custom:hover {
        background-color: #1a5c8c;
        color: white;
    }
    .btn-warning-custom {
        background-color: #fff3d8;
        color: #7a5d00;
    }
    .btn-warning-custom:hover {
        background-color: #7a5d00;
        color: white;
    }
    .user-avatar-sm {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
    }
</style>
@endpush

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Clients</h3>
            <div class="nk-block-des text-soft">
                <p>Gérez votre base de clients</p>
            </div>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">
                <em class="icon ni ni-plus-circle"></em><span>Nouveau client</span>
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
                            <div class="stat-icon bg-purple-light">
                                <em class="icon ni ni-users fs-3"></em>
                            </div>
                        </div>
                        <div>
                            <span class="sub-text text-muted">Total clients</span>
                            <h4 class="fw-bold mb-0">{{ \App\Models\User::where('est_admin', false)->count() }}</h4>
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
                                <em class="icon ni ni-user-check fs-3"></em>
                            </div>
                        </div>
                        <div>
                            <span class="sub-text text-muted">Nouveaux (30j)</span>
                            <h4 class="fw-bold mb-0">{{ \App\Models\User::where('est_admin', false)->where('created_at', '>=', now()->subDays(30))->count() }}</h4>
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
                                <em class="icon ni ni-cart fs-3"></em>
                            </div>
                        </div>
                        <div>
                            <span class="sub-text text-muted">Achats ce mois</span>
                            <h4 class="fw-bold mb-0">{{ \App\Models\Commande::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->distinct('utilisateur_id')->count('utilisateur_id') }}</h4>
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
                            <div class="stat-icon bg-info-light">
                                <em class="icon ni ni-star fs-3"></em>
                            </div>
                        </div>
                        <div>
                            <span class="sub-text text-muted">Avis laissés</span>
                            <h4 class="fw-bold mb-0">{{ \App\Models\Avis::count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Liste des clients -->
<div class="nk-block mt-4">
    <div class="card card-bordered">
        <div class="card-inner p-0">
            <div class="table-responsive">
                <table class="datatable table table-hover" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">ID</th>
                            <th style="width: 15%">Client</th>
                            <th style="width: 20%">Contact</th>
                            <th style="width: 8%">Commandes</th>
                            <th style="width: 12%">Dépenses</th>
                            <th style="width: 12%">Inscription</th>
                            <th style="width: 8%">Statut</th>
                            <th style="width: 10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clients as $client)
                        <tr>
                            <td><span class="badge bg-light text-dark p-2">#{{ $client->id }}</span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar-sm me-2" style="background-color: {{ ['#667eea20', '#48bb7820', '#ed893620', '#4299e120'][$client->id % 4] }}; color: {{ ['#667eea', '#48bb78', '#ed8936', '#4299e1'][$client->id % 4] }};">
                                        <span>{{ substr($client->prenom ?? 'C', 0, 1) }}{{ substr($client->nom ?? 'L', 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <span class="fw-bold">{{ $client->prenom }} {{ $client->nom }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <div><em class="icon ni ni-mail me-1 text-muted"></em> {{ $client->email }}</div>
                                    @if($client->telephone)
                                        <div class="mt-1"><em class="icon ni ni-call me-1 text-muted"></em> {{ $client->telephone }}</div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary p-2">{{ $client->commandes->count() }}</span>
                            </td>
                            <td>
                                <span class="fw-bold text-success">{{ number_format($client->commandes->sum('total'), 0, ',', ' ') }} FCFA</span>
                            </td>
                            <td>
                                <span class="fw-bold">{{ $client->created_at->format('d/m/Y') }}</span>
                                <br><small class="text-muted">{{ $client->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                <span class="badge badge-status bg-success">
                                    <em class="icon ni ni-check-circle me-1"></em>Actif
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.clients.show', $client->id) }}"
                                       class="btn btn-action btn-info-custom"
                                       title="Voir profil">
                                        <em class="icon ni ni-eye"></em>
                                    </a>
                                    <a href="#"
                                       class="btn btn-action btn-warning-custom"
                                       title="Envoyer un email">
                                        <em class="icon ni ni-mail"></em>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <em class="icon ni ni-users" style="font-size: 48px; opacity: 0.3;"></em>
                                <h5 class="mt-3">Aucun client trouvé</h5>
                                <a href="{{ route('admin.clients.create') }}" class="btn btn-primary mt-2">
                                    <em class="icon ni ni-plus-circle"></em> Ajouter un client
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
