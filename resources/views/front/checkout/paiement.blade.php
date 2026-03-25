@extends('front.layouts.front')

@section('title', 'Paiement - Girly\'s Accessory')

@push('styles')
<style>
    .payment-method-card {
        border: 2px solid #ffe9e9;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 20px;
        cursor: pointer;
        transition: all 0.3s;
        background: white;
    }

    .payment-method-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(255,107,157,0.15);
        border-color: var(--rose);
    }

    .payment-method-card.selected {
        border-color: var(--rose);
        background: linear-gradient(135deg, #fff5f5, #ffe9e9);
    }

    .payment-method-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fff5f5, #ffe9e9);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        font-size: 2rem;
        color: var(--rose);
    }

    .whatsapp-badge {
        background: #25D366;
        color: white;
        padding: 5px 15px;
        border-radius: 30px;
        display: inline-block;
        margin-top: 10px;
        font-size: 0.9rem;
    }

    .order-summary {
        background: #f8f9fa;
        border-radius: 30px;
        padding: 25px;
        margin-top: 20px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px dashed #ffe9e9;
    }

    .summary-row.total {
        border-top: 2px solid var(--rose);
        border-bottom: none;
        margin-top: 10px;
        padding-top: 15px;
        font-weight: 700;
        font-size: 1.3rem;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Barre de progression -->
            <div class="d-flex justify-content-between mb-5">
                <div class="text-center">
                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="mt-2">Connexion</div>
                </div>
                <div class="text-center">
                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="mt-2">Livraison</div>
                </div>
                <div class="text-center">
                    <div class="bg-rose text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: var(--rose);">
                        <span>3</span>
                    </div>
                    <div class="mt-2">Paiement</div>
                </div>
                <div class="text-center">
                    <div class="bg-light text-muted rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <span>4</span>
                    </div>
                    <div class="mt-2">Confirmation</div>
                </div>
            </div>

            <div class="card border-0 shadow-lg rounded-4 p-4">
                <h2 class="mb-4">Mode de paiement</h2>

                <form id="paymentForm" action="{{ route('checkout.paiement.process') }}" method="POST">
                    @csrf

                    <div class="payment-method-card" onclick="selectMethod('whatsapp')">
                        <div class="d-flex align-items-center">
                            <div class="payment-method-icon">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div class="ms-3 flex-grow-1">
                                <h4>Paiement via WhatsApp</h4>
                                <p class="text-muted mb-1">Contactez-nous directement pour finaliser votre commande</p>
                                <span class="whatsapp-badge">
                                    <i class="fab fa-whatsapp me-1"></i> +229 01 51 11 06 20
                                </span>
                            </div>
                            <div class="ms-3">
                                <input type="radio" name="mode_paiement" id="method-whatsapp" value="whatsapp" class="form-check-input" style="width: 20px; height: 20px;" required>
                            </div>
                        </div>
                        <div class="mt-3 p-3 bg-light rounded-3">
                            <p class="mb-0">
                                <i class="fas fa-info-circle text-info me-2"></i>
                                Après avoir confirmé, vous serez redirigé vers WhatsApp avec un message pré-rempli contenant les détails de votre commande.
                            </p>
                        </div>
                    </div>

                    <!-- Autres méthodes (optionnelles) -->
                    <div class="payment-method-card" onclick="selectMethod('orange_money')">
                        <div class="d-flex align-items-center">
                            <div class="payment-method-icon">
                                <i class="fas fa-mobile-alt" style="color: #ff6b9d;"></i>
                            </div>
                            <div class="ms-3 flex-grow-1">
                                <h4>Orange Money</h4>
                                <p class="text-muted">Paiement via Orange Money (bientôt disponible)</p>
                            </div>
                            <div class="ms-3">
                                <input type="radio" name="mode_paiement" id="method-orange" value="orange_money" class="form-check-input" style="width: 20px; height: 20px;" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="payment-method-card" onclick="selectMethod('mtn_money')">
                        <div class="d-flex align-items-center">
                            <div class="payment-method-icon">
                                <i class="fas fa-mobile-alt" style="color: #f6ad55;"></i>
                            </div>
                            <div class="ms-3 flex-grow-1">
                                <h4>MTN Money</h4>
                                <p class="text-muted">Paiement via MTN Money (bientôt disponible)</p>
                            </div>
                            <div class="ms-3">
                                <input type="radio" name="mode_paiement" id="method-mtn" value="mtn_money" class="form-check-input" style="width: 20px; height: 20px;" disabled>
                            </div>
                        </div>
                    </div>

                    <!-- Récapitulatif de commande -->
                    <div class="order-summary">
                        <h4 class="mb-3">Récapitulatif</h4>

                        <div class="summary-row">
                            <span>Adresse de livraison</span>
                            <span class="text-end">
                                <strong>{{ $adresse->prenom }} {{ $adresse->nom }}</strong><br>
                                <small>{{ $adresse->adresse_ligne1 }}, {{ $adresse->ville }}</small>
                            </span>
                        </div>

                        <div class="summary-row">
                            <span>Sous-total</span>
                            <span>{{ number_format($panier['total'] ?? 0, 0, ',', ' ') }} FCFA</span>
                        </div>

                        <div class="summary-row">
                            <span>Frais de livraison</span>
                            <span>{{ number_format($fraisLivraison ?? 2500, 0, ',', ' ') }} FCFA</span>
                        </div>

                        <div class="summary-row total">
                            <span>TOTAL À PAYER</span>
                            <span class="text-rose">{{ number_format(($panier['total'] ?? 0) + ($fraisLivraison ?? 2500), 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-4">
                        <a href="{{ route('checkout.livraison') }}" class="btn btn-outline-secondary flex-grow-1 py-3 rounded-5">
                            <i class="fas fa-arrow-left me-2"></i> Retour
                        </a>
                        <button type="submit" class="btn btn-success flex-grow-1 py-3 rounded-5" id="submitBtn">
                            <i class="fab fa-whatsapp me-2"></i> Confirmer et payer via WhatsApp
                        </button>
                    </div>
                </form>

                <p class="text-center text-muted mt-4 small">
                    <i class="fas fa-lock me-1"></i> Vos informations sont sécurisées
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function selectMethod(method) {
    // Décocher tous les radios
    document.querySelectorAll('input[name="mode_paiement"]').forEach(radio => {
        radio.checked = false;
    });

    // Cocher le radio sélectionné
    document.getElementById(`method-${method}`).checked = true;

    // Retirer la classe selected de tous les cards
    document.querySelectorAll('.payment-method-card').forEach(card => {
        card.classList.remove('selected');
    });

    // Ajouter la classe selected au card cliqué
    event.currentTarget.classList.add('selected');
}

// Validation avant soumission - VERSION OPTIMISÉE
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    const selectedMethod = document.querySelector('input[name="mode_paiement"]:checked');

    if (!selectedMethod) {
        e.preventDefault();
        alert('Veuillez sélectionner un mode de paiement');
        return;
    }

    if (selectedMethod.value !== 'whatsapp') {
        e.preventDefault();
        alert('Ce mode de paiement n\'est pas encore disponible. Veuillez choisir "Paiement via WhatsApp"');
        return;
    }

    // Désactiver le bouton mais LAISSER le formulaire se soumettre
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Traitement...';
});
</script>
@endpush
