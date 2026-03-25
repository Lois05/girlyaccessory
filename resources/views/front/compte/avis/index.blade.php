@extends('front.layouts.client')

@section('title', 'Mes avis - Girly\'s Accessory')

@section('client-content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h2 class="mb-4">Mes avis</h2>

            @if($avis->count() > 0)
                <div class="row g-4">
                    @foreach($avis as $avi)
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="flex-shrink-0">
                                        @if($avi->produit->image)
                                            <img src="{{ asset('storage/'.$avi->produit->image) }}" alt="{{ $avi->produit->nom }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 12px;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center rounded-3" style="width: 80px; height: 80px;">
                                                <i class="fas fa-box-open text-muted"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h5 class="mb-1">
                                                <a href="{{ route('produit.show', $avi->produit->slug) }}" class="text-decoration-none text-dark">{{ $avi->produit->nom }}</a>
                                            </h5>
                                            <div class="text-warning">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $avi->note)
                                                        <i class="fas fa-star"></i>
                                                    @else
                                                        <i class="far fa-star"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                        </div>
                                        @if($avi->titre)
                                            <h6 class="text-muted mb-2">{{ $avi->titre }}</h6>
                                        @endif
                                        <p class="text-muted mb-2">{{ $avi->commentaire }}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">Posté le {{ $avi->created_at->format('d/m/Y') }}</small>
                                            <div>
                                                @if(!$avi->est_approuve)
                                                    <span class="badge bg-warning">En attente de modération</span>
                                                @endif
                                                <a href="{{ route('client.avis.edit', $avi) }}" class="btn btn-sm btn-outline-primary ms-2">Modifier</a>
                                                <form action="{{ route('client.avis.destroy', $avi) }}" method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cet avis ?')">Supprimer</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-5">
                    {{ $avis->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-star fa-3x text-muted mb-3"></i>
                    <h4>Aucun avis pour le moment</h4>
                    <p class="text-muted">Vous n'avez pas encore donné d'avis.</p>
                    <a href="{{ route('boutique') }}" class="btn btn-primary rounded-pill px-4">Découvrir nos produits</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

