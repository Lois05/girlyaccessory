@extends('front.layouts.front')

@section('title', 'Livraison - Girly\'s Accessory')

@push('styles')
<style>
    .checkout-steps {
        display: flex;
        justify-content: center;
        margin-bottom: 40px;
    }

    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        flex: 1;
        max-width: 200px;
    }

    .step:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 25px;
        right: -50%;
        width: 100%;
        height: 2px;
        background: #ffe9e9;
        z-index: 1;
    }

    .step.completed .step-number {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        border-color: transparent;
    }

    .step.active .step-number {
        border-color: var(--rose);
        color: var(--rose);
        font-weight: bold;
    }

    .step-number {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        border: 2px solid #ffe9e9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        margin-bottom: 10px;
        background: white;
        z-index: 2;
        transition: all 0.3s;
    }

    .step-label {
        font-size: 0.9rem;
        color: #666;
    }

    .step.active .step-label {
        color: var(--rose);
        font-weight: 500;
    }

    .address-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        border: 2px solid #ffe9e9;
        transition: all 0.3s;
        cursor: pointer;
        height: 100%;
    }

    .address-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
    }

    .address-card.selected {
        border-color: var(--rose);
        background: #fff5f5;
    }

    .address-radio {
        display: none;
    }

    .address-radio:checked + .address-card {
        border-color: var(--rose);
        background: #fff5f5;
    }

    .new-address-card {
        background: #f8f9fa;
        border: 2px dashed #ffe9e9;
        border-radius: 20px;
        padding: 25px;
        text-align: center;
        transition: all 0.3s;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .new-address-card:hover {
        border-color: var(--rose);
        background: #fff5f5;
    }

    .new-address-card i {
        font-size: 2.5rem;
        color: var(--rose);
        margin-bottom: 10px;
    }

    /* Récapitulatif moderne */
    .summary-card-modern {
        background: white;
        border-radius: 30px;
        padding: 25px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
        position: sticky;
        top: 100px;
    }

    .summary-card-modern .price-detail {
        padding: 12px 0;
        border-bottom: 1px solid #ffe9e9;
    }

    .summary-card-modern .total {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--rose);
        margin-top: 15px;
        text-align: right;
    }

    .summary-card-modern .shipping-info {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 15px;
        margin-top: 15px;
        font-size: 0.9rem;
        text-align: center;
    }

    .summary-card-modern .shipping-info i {
        color: var(--rose);
        margin-right: 8px;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <!-- Étapes -->
    <div class="checkout-steps">
        <div class="step completed">
            <div class="step-number">1</div>
            <div class="step-label">Panier</div>
        </div>
        <div class="step active">
            <div class="step-number">2</div>
            <div class="step-label">Livraison</div>
        </div>
        <div class="step">
            <div class="step-number">3</div>
            <div class="step-label">Paiement</div>
        </div>
        <div class="step">
            <div class="step-number">4</div>
            <div class="step-label">Confirmation</div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <h2 class="h4 mb-4">Choisissez votre adresse de livraison</h2>

            <form action="{{ route('checkout.livraison.store') }}" method="POST" id="livraison-form">
                @csrf

                <div class="row g-4 mb-4">
                    @foreach($adresses as $adresse)
                    <div class="col-md-6">
                        <label>
                            <input type="radio" name="adresse_id" value="{{ $adresse->id }}"
                                   class="address-radio"
                                   data-ville="{{ $adresse->ville }}"
                                   {{ $adresse->est_defaut ? 'checked' : '' }}
                                   onchange="updateShippingCost(this)">
                            <div class="address-card {{ $adresse->est_defaut ? 'selected' : '' }}">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="badge bg-primary">{{ $adresse->type }}</span>
                                    @if($adresse->est_defaut)
                                        <span class="badge bg-success">Par défaut</span>
                                    @endif
                                </div>
                                <h5>{{ $adresse->prenom }} {{ $adresse->nom }}</h5>
                                <p class="text-muted small mb-1">{{ $adresse->adresse_ligne1 }}</p>
                                @if($adresse->adresse_ligne2)
                                    <p class="text-muted small mb-1">{{ $adresse->adresse_ligne2 }}</p>
                                @endif
                                <p class="text-muted small mb-1">{{ $adresse->code_postal }} {{ $adresse->ville }}</p>
                                <p class="text-muted small mb-1">{{ $adresse->pays }}</p>
                                <p class="text-muted small mb-0"><i class="fas fa-phone me-1"></i>{{ $adresse->telephone }}</p>
                            </div>
                        </label>
                    </div>
                    @endforeach

                    <div class="col-md-6">
                        <a href="{{ route('client.adresses.create') }}?redirect=checkout" class="text-decoration-none">
                            <div class="new-address-card">
                                <i class="fas fa-plus-circle"></i>
                                <h5>Ajouter une nouvelle adresse</h5>
                                <p class="text-muted small mb-0">Cliquez pour ajouter</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('panier.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="fas fa-arrow-left me-2"></i>Retour au panier
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-3"
                            style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none;">
                        Continuer vers le paiement <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="summary-card-modern">
                <h4 class="mb-3">Récapitulatif</h4>

                <div class="price-detail">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sous-total</span>
                        <span id="subtotal-value">{{ number_format($sousTotal, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Livraison</span>
                        <span id="shipping-value" class="fw-bold">À calculer</span>
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-baseline">
                    <span class="h5 mb-0">Total</span>
                    <span class="total" id="total-value">{{ number_format($sousTotal, 0, ',', ' ') }} FCFA</span>
                </div>

                <div class="shipping-info">
                    <i class="fas fa-truck"></i> Les frais de livraison seront calculés en fonction de votre ville.
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Tarifs de livraison par ville (à adapter)
    const shippingRates = {
        'cotonou': 1000,
        'calavi': 1500,
        'porto': 1500,
        'akpakpa': 1200,
        'fidjrosse': 1200,
        'parakou': 2500,
        'natitingou': 3000,
        'default': 2000
    };

    // Éléments DOM
    const subtotal = {{ $sousTotal }};
    const subtotalElement = document.getElementById('subtotal-value');
    const shippingElement = document.getElementById('shipping-value');
    const totalElement = document.getElementById('total-value');

    // Fonction de mise à jour
    function updateShippingCost(radio) {
        const ville = radio.getAttribute('data-ville') || '';
        const normalized = ville.trim().toLowerCase();
        const cost = shippingRates[normalized] || shippingRates['default'];

        // Mettre à jour l'affichage
        shippingElement.innerHTML = cost.toLocaleString('fr-FR') + ' FCFA';
        const total = subtotal + cost;
        totalElement.innerHTML = total.toLocaleString('fr-FR') + ' FCFA';

        // Stocker le coût dans un champ caché pour la soumission
        let hiddenInput = document.querySelector('input[name="frais_livraison_calc"]');
        if (!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'frais_livraison_calc';
            document.getElementById('livraison-form').appendChild(hiddenInput);
        }
        hiddenInput.value = cost;
    }

    // Initialiser avec l'adresse par défaut sélectionnée
    document.addEventListener('DOMContentLoaded', function() {
        const checkedRadio = document.querySelector('input[name="adresse_id"]:checked');
        if (checkedRadio) {
            updateShippingCost(checkedRadio);
        }

        // Ajouter l'événement de clic sur les cartes pour la mise à jour
        document.querySelectorAll('.address-card').forEach(card => {
            card.addEventListener('click', function() {
                const radio = this.closest('label').querySelector('.address-radio');
                if (radio) {
                    radio.checked = true;
                    updateShippingCost(radio);
                }
            });
        });
    });
</script>
@endpush
@endsection
