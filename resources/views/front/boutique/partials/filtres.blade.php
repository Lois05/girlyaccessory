@extends('front.layouts.front')

@section('title', 'Recherche : ' . $query . ' - Girly\'s Accessory')

@section('content')
<div class="container py-5">
    <!-- En-tête -->
    <div class="text-center mb-5" data-aos="fade-up">
        <h1 class="display-4 fw-bold" style="color: var(--dark);">
            Résultats de recherche
        </h1>
        <p class="lead text-muted">
            @if($produits->total() > 0)
                {{ $produits->total() }} résultat(s) pour "{{ $query }}"
            @else
                Aucun résultat pour "{{ $query }}"
            @endif
        </p>
    </div>
    
    @if($produits->total() > 0)
        <!-- Grille produits -->
        @include('front.boutique.partials.grille-produits', ['produits' => $produits])
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            {{ $produits->appends(['q' => $query])->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-search fa-4x mb-3" style="color: var(--rose); opacity: 0.5;"></i>
            <h3>Aucun produit trouvé</h3>
            <p class="text-muted mb-4">Essayez d'autres mots-clés ou consultez nos suggestions</p>
            <a href="{{ route('boutique') }}" class="btn btn-primary btn-lg px-5"
               style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 50px;">
                Voir tous nos produits
            </a>
        </div>
        
        <!-- Suggestions -->
        <section class="py-5">
            <h2 class="text-center mb-4">Vous pourriez aimer</h2>
            @php
                $suggestions = \App\Models\Produit::where('est_active', true)
                    ->inRandomOrder()
                    ->take(4)
                    ->get();
            @endphp
            @include('front.boutique.partials.grille-produits', ['produits' => $suggestions])
        </section>
    @endif
</div>
@endsection