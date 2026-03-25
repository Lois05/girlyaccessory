@extends('front.layouts.front')

@section('title', 'Redirection WhatsApp - Girly\'s Accessory')

@php
    // ✅ GÉNÉRER LE MESSAGE WHATSAPP ICI DIRECTEMENT
    $whatsappNumber = '2290151110620';

    $message = "🛍 *NOUVELLE COMMANDE* 🛍\n\n";
    $message .= "📌 *Numéro* : " . $commande->numero_commande . "\n";
    $message .= "👤 *Client* : " . $commande->utilisateur->prenom . " " . $commande->utilisateur->nom . "\n";
    $message .= "📧 *Email* : " . $commande->utilisateur->email . "\n";
    $message .= "📞 *Tél* : " . $commande->utilisateur->telephone . "\n\n";

    $message .= "📦 *ARTICLES COMMANDÉS* 📦\n";
    foreach ($commande->articles as $article) {
        $produitNom = $article->variation->produit->nom ?? 'Produit';
        $message .= "• " . $produitNom;

        if ($article->variation && $article->variation->valeursAttribut->count() > 0) {
            $variations = [];
            foreach ($article->variation->valeursAttribut as $valeur) {
                $variations[] = $valeur->valeur;
            }
            $message .= " (" . implode(', ', $variations) . ")";
        }
        $message .= " x" . $article->quantite;
        $message .= " - " . number_format($article->total_ligne, 0, ',', ' ') . " FCFA\n";
    }

    $message .= "\n💰 *TOTAL* : " . number_format($commande->total, 0, ',', ' ') . " FCFA\n\n";

    $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);
@endphp

@section('content')
<div class="whatsapp-redirect-container">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-lg rounded-5 p-4 p-md-5 text-center">

                    <!-- Icône de succès -->
                    <div class="mb-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center p-4 success-animation">
                            <i class="fab fa-whatsapp fa-4x text-success"></i>
                        </div>
                    </div>

                    <h2 class="mb-3">Commande enregistrée !</h2>

                    <p class="lead text-muted mb-3">
                        Votre commande <strong class="text-rose">#{{ $commande->numero_commande }}</strong>
                    </p>

                    <p class="mb-4">
                        a été créée avec succès. Vous allez être redirigé vers WhatsApp pour finaliser le paiement.
                    </p>

                    <!-- Récapitulatif rapide -->
                    <div class="order-summary-card text-start mb-4">
                        <h5 class="mb-3">📋 Récapitulatif</h5>

                        @foreach($commande->articles as $article)
                        <div class="d-flex justify-content-between mb-2">
                            <span>
                                {{ $article->variation->produit->nom ?? 'Produit' }}
                                @if($article->variation && $article->variation->valeursAttribut->count() > 0)
                                    <small class="text-muted">
                                        ({{ $article->variation->valeursAttribut->pluck('valeur')->join(', ') }})
                                    </small>
                                @endif
                                <span class="badge bg-light text-dark ms-2">x{{ $article->quantite }}</span>
                            </span>
                            <span class="fw-bold">{{ number_format($article->total_ligne, 0, ',', ' ') }} FCFA</span>
                        </div>
                        @endforeach

                        <hr class="my-3">

                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Total à payer</span>
                            <span class="text-rose">{{ number_format($commande->total, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="d-grid gap-3">
                        <a href="{{ $whatsappUrl }}"
                           class="btn btn-success btn-lg rounded-5 py-3"
                           id="whatsappBtn"
                           target="_blank">
                            <i class="fab fa-whatsapp me-2"></i>
                            Ouvrir WhatsApp
                        </a>

                        <a href="{{ route('client.commandes.show', $commande) }}" class="btn btn-outline-secondary btn-lg rounded-5 py-3">
                            <i class="fas fa-eye me-2"></i>
                            Voir ma commande
                        </a>

                        <a href="{{ route('checkout.confirmation', $commande) }}" class="btn btn-primary btn-lg rounded-5 py-3">
                            <i class="fas fa-check-circle me-2"></i>
                            Aller à la confirmation
                        </a>
                    </div>

                    <!-- Compte à rebours -->
                    <div class="mt-4 pt-3 border-top">
                        <p class="text-muted mb-2">
                            <i class="fas fa-clock me-2"></i>
                            Redirection automatique dans
                        </p>
                        <span class="countdown-badge" id="countdown">10</span>
                        <span class="text-muted"> secondes</span>
                    </div>
                </div>

                <!-- Note de bas de page -->
                <p class="text-center text-muted mt-4 small">
                    <i class="fas fa-lock me-1"></i>
                    Vos informations sont sécurisées
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Redirection automatique après 10 secondes
let seconds = 10;
const countdownEl = document.getElementById('countdown');
const whatsappBtn = document.getElementById('whatsappBtn');

const interval = setInterval(() => {
    seconds--;
    countdownEl.textContent = seconds;

    if (seconds <= 0) {
        clearInterval(interval);
        window.open(whatsappBtn.href, '_blank');
    }
}, 1000);

// Empêcher la redirection si l'utilisateur clique sur un autre lien
document.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', function() {
        clearInterval(interval);
    });
});
</script>
@endpush
