@extends('admin.layouts.admin')

@section('title', 'Gestion des avis')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">
                <em class="icon ni ni-star me-2"></em>Avis clients
            </h3>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="row g-gs">
        <!-- Statistiques -->
        <div class="col-md-3">
            <div class="card card-bordered">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="stat-icon bg-primary bg-opacity-10">
                                <em class="icon ni ni-star text-primary fs-3"></em>
                            </div>
                        </div>
                        <div>
                            <h6 class="title">Total avis</h6>
                            <span class="sub-text">{{ $totalAvis }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-bordered">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="stat-icon bg-success bg-opacity-10">
                                <em class="icon ni ni-check-circle text-success fs-3"></em>
                            </div>
                        </div>
                        <div>
                            <h6 class="title">Approuvés</h6>
                            <span class="sub-text">{{ $avisApprouves }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-bordered">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="stat-icon bg-warning bg-opacity-10">
                                <em class="icon ni ni-clock text-warning fs-3"></em>
                            </div>
                        </div>
                        <div>
                            <h6 class="title">En attente</h6>
                            <span class="sub-text">{{ $avisEnAttente }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-bordered">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="stat-icon bg-info bg-opacity-10">
                                <em class="icon ni ni-rating text-info fs-3"></em>
                            </div>
                        </div>
                        <div>
                            <h6 class="title">Note moyenne</h6>
                            <span class="sub-text">{{ number_format($noteMoyenne, 1) }}/5</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-bordered mt-4">
        <div class="card-inner">
            <div class="table-responsive">
                <table class="table table-ulogs">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Produit</th>
                            <th>Note</th>
                            <th>Commentaire</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </thead>
                        <tbody>
                            @forelse($avis as $avi)
                            <tr>
                                <td>{{ $avi->id }}</td>
                                <td>{{ $avi->utilisateur->prenom ?? '' }} {{ $avi->utilisateur->nom ?? '' }}</td>
                                <td>
                                    <a href="{{ route('admin.produits.show', $avi->produit_id) }}" class="link">{{ $avi->produit->nom ?? 'N/A' }}</a>
                                </td>
                                <td>
    @if($avi->note)
        @for($i = 1; $i <= 5; $i++)
            @if($i <= $avi->note)
                <i class="fas fa-star text-warning"></i>
            @else
                <i class="far fa-star text-warning"></i>
            @endif
        @endfor
    @else
        <span class="text-muted">–</span>
    @endif
</td>
                                <td>{{ Str::limit($avi->commentaire, 50) }}</td>
                                <td>{{ $avi->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($avi->est_approuve)
                                        <span class="badge bg-success">Approuvé</span>
                                    @else
                                        <span class="badge bg-warning">En attente</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.avis.show', $avi->id) }}" class="btn btn-sm btn-info" title="Voir">
                                            <em class="icon ni ni-eye"></em>
                                        </a>
                                        @if(!$avi->est_approuve)
                                            <form action="{{ route('admin.avis.approuver', $avi->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Approuver">
                                                    <em class="icon ni ni-check-circle"></em>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.avis.rejeter', $avi->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger" title="Rejeter">
                                                    <em class="icon ni ni-cross-circle"></em>
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.avis.destroy', $avi->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Supprimer définitivement cet avis ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-dark" title="Supprimer">
                                                <em class="icon ni ni-trash"></em>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">Aucun avis trouvé</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
