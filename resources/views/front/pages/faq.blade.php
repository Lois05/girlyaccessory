@extends('front.layouts.front')

@section('title', 'FAQ - Girly\'s Accessory')

@push('styles')
<style>
    .faq-item {
        border: 1px solid #ffe9e9;
        border-radius: 20px;
        margin-bottom: 15px;
        overflow: hidden;
        transition: all 0.3s;
    }
    
    .faq-item:hover {
        box-shadow: 0 10px 30px rgba(255,107,157,0.1);
    }
    
    .faq-question {
        padding: 20px 25px;
        background: white;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .faq-question:hover {
        background: var(--cream);
    }
    
    .faq-question i {
        color: var(--rose);
        transition: transform 0.3s;
    }
    
    .faq-item.active .faq-question i {
        transform: rotate(180deg);
    }
    
    .faq-answer {
        padding: 0 25px;
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s;
        background: var(--cream);
        color: #666;
        line-height: 1.8;
    }
    
    .faq-item.active .faq-answer {
        padding: 20px 25px;
        max-height: 500px;
    }
</style>
@endpush

@section('content')
<!-- En-tête -->
<div class="category-header" style="background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);">
    <div class="container text-center">
        <h1 class="category-title">
            Foire Aux <span>Questions</span>
        </h1>
        <p class="category-description">
            Retrouvez les réponses aux questions les plus fréquentes
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Catégories FAQ -->
            <div class="d-flex justify-content-center gap-3 mb-5 flex-wrap">
                <button class="btn btn-outline-primary rounded-pill px-4 py-2 active" style="border-color: var(--rose); color: var(--rose);" onclick="filterFaq('all')">
                    Toutes
                </button>
                <button class="btn btn-outline-primary rounded-pill px-4 py-2" style="border-color: var(--rose); color: var(--rose);" onclick="filterFaq('commandes')">
                    Commandes
                </button>
                <button class="btn btn-outline-primary rounded-pill px-4 py-2" style="border-color: var(--rose); color: var(--rose);" onclick="filterFaq('livraison')">
                    Livraison
                </button>
                <button class="btn btn-outline-primary rounded-pill px-4 py-2" style="border-color: var(--rose); color: var(--rose);" onclick="filterFaq('paiement')">
                    Paiement
                </button>
                <button class="btn btn-outline-primary rounded-pill px-4 py-2" style="border-color: var(--rose); color: var(--rose);" onclick="filterFaq('retours')">
                    Retours
                </button>
            </div>
            
            <!-- Liste FAQ -->
            <div class="faq-list" data-aos="fade-up">
                <!-- Commandes -->
                <div class="faq-item" data-categorie="commandes">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Comment passer une commande ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Pour passer une commande, il vous suffit de parcourir notre catalogue, d'ajouter les articles souhaités à votre panier, puis de suivre les étapes de validation. Vous pouvez passer commande en tant qu'invité ou créer un compte pour faciliter vos prochains achats.
                    </div>
                </div>
                
                <div class="faq-item" data-categorie="commandes">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Puis-je modifier ma commande après validation ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Une fois votre commande validée, vous ne pouvez plus la modifier directement. Contactez notre service client dans les plus brefs délais, nous ferons notre possible pour prendre en compte votre demande si la commande n'a pas encore été préparée.
                    </div>
                </div>
                
                <!-- Livraison -->
                <div class="faq-item" data-categorie="livraison">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Quels sont les délais de livraison ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Les délais de livraison sont de 24h à 48h pour Abidjan et les grandes villes, et de 72h pour les autres localités. Ces délais sont indicatifs et peuvent varier en fonction de la destination et des conditions météorologiques.
                    </div>
                </div>
                
                <div class="faq-item" data-categorie="livraison">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Les frais de livraison sont-ils offerts ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Oui, les frais de livraison sont offerts pour toute commande supérieure à 50 000 FCFA. En dessous de ce montant, les frais sont de 2 500 FCFA.
                    </div>
                </div>
                
                <!-- Paiement -->
                <div class="faq-item" data-categorie="paiement">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Quels moyens de paiement acceptez-vous ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Nous acceptons les paiements par carte bancaire (Visa, Mastercard), Orange Money et MTN Money. Tous nos paiements sont 100% sécurisés.
                    </div>
                </div>
                
                <div class="faq-item" data-categorie="paiement">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Le paiement est-il sécurisé ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Oui, toutes les transactions sont sécurisées. Vos informations bancaires ne transitent jamais sur nos serveurs et sont traitées directement par nos partenaires bancaires via des protocoles de sécurité avancés.
                    </div>
                </div>
                
                <!-- Retours -->
                <div class="faq-item" data-categorie="retours">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Comment retourner un article ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Pour retourner un article, contactez notre service client dans un délai de 30 jours après réception. Vous recevrez une étiquette de retour à imprimer et à coller sur le colis. Les frais de retour sont offerts.
                    </div>
                </div>
                
                <div class="faq-item" data-categorie="retours">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Quand serai-je remboursé(e) ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Le remboursement est effectué dans un délai de 14 jours après réception et vérification du colis retourné. Le montant est crédité sur le même moyen de paiement que celui utilisé lors de la commande.
                    </div>
                </div>
            </div>
            
            <!-- Contact -->
            <div class="text-center mt-5 p-5 bg-light rounded-4">
                <h3 class="mb-3">Vous n'avez pas trouvé votre réponse ?</h3>
                <p class="text-muted mb-4">Notre équipe est là pour vous aider</p>
                <a href="{{ route('contact') }}" class="btn btn-primary btn-lg px-5"
                   style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 50px;">
                    Contactez-nous
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleFaq(element) {
    const item = element.closest('.faq-item');
    item.classList.toggle('active');
}

function filterFaq(categorie) {
    // Mettre à jour les boutons actifs
    document.querySelectorAll('[onclick^="filterFaq"]').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
    
    // Filtrer les questions
    document.querySelectorAll('.faq-item').forEach(item => {
        if (categorie === 'all' || item.dataset.categorie === categorie) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>
@endpush
@endsection