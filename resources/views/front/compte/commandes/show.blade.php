@extends('front.layouts.client')

@section('title', 'Commande #' . $commande->numero_commande . ' - Girly\'s Accessory')

@push('styles')
<style>
:root {
    --rose: #ff6b9d;
    --mauve: #c06c9d;
    --dark: #2d1e2f;
    --transition-smooth: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    --shadow-sm: 0 5px 15px rgba(255,107,157,0.1);
    --shadow-md: 0 10px 25px rgba(255,107,157,0.15);
    --shadow-lg: 0 20px 40px rgba(255,107,157,0.2);
    --gradient-primary: linear-gradient(135deg, #ff6b9d, #c06c9d);
    --gradient-light: linear-gradient(135deg, #fff5f5, #ffe9e9);
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

/* ========================================
   COMPOSANTS DE BASE
======================================== */
.section-fade-in {
    animation: slideIn 0.6s ease-out forwards;
    opacity: 0;
}

.section-fade-in:nth-child(1) { animation-delay: 0.1s; }
.section-fade-in:nth-child(2) { animation-delay: 0.2s; }
.section-fade-in:nth-child(3) { animation-delay: 0.3s; }
.section-fade-in:nth-child(4) { animation-delay: 0.4s; }
.section-fade-in:nth-child(5) { animation-delay: 0.5s; }

.breadcrumb-custom {
    padding: 15px 25px;
    background: white;
    border-radius: 60px;
    box-shadow: var(--shadow-sm);
    border: 1px solid #ffe9e9;
    display: inline-flex;
    align-items: center;
    transition: var(--transition-smooth);
}

.breadcrumb-custom:hover {
    box-shadow: var(--shadow-md);
}

.breadcrumb-custom a {
    color: var(--rose);
    text-decoration: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: var(--transition-smooth);
}

.breadcrumb-custom a:hover {
    transform: translateX(-5px);
    color: var(--mauve);
}

.section-title-wrapper {
    margin-bottom: 30px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
}

.section-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--dark);
    position: relative;
    padding-bottom: 15px;
    margin-bottom: 0;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100px;
    height: 4px;
    background: var(--gradient-primary);
    border-radius: 4px;
    transition: width 0.3s ease;
}

.section-title:hover::after {
    width: 150px;
}

/* ========================================
   EN-TÊTE DE COMMANDE
======================================== */
.order-header {
    background: var(--gradient-light);
    border-radius: 50px;
    padding: 50px;
    margin-bottom: 40px;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    border: 1px solid rgba(255,255,255,0.5);
    backdrop-filter: blur(10px);
}

.order-header::before {
    content: '✦';
    position: absolute;
    top: -20px;
    right: -20px;
    font-size: 200px;
    color: rgba(255,107,157,0.1);
    transform: rotate(15deg);
    font-family: Arial, sans-serif;
    pointer-events: none;
}

.order-header::after {
    content: '';
    position: absolute;
    bottom: -50%;
    left: -20%;
    width: 70%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,107,157,0.15) 0%, transparent 70%);
    border-radius: 50%;
    animation: float 8s ease-in-out infinite;
}

.order-badge {
    display: inline-flex;
    align-items: center;
    padding: 10px 25px;
    border-radius: 60px;
    font-weight: 600;
    font-size: 0.95rem;
    margin-bottom: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    letter-spacing: 0.5px;
    gap: 8px;
    position: relative;
    z-index: 2;
}

.order-badge i {
    font-size: 1rem;
}

.badge-en_attente {
    background: linear-gradient(135deg, #fff3d8, #ffecd0);
    color: #b45f06;
    border: 1px solid #ffd9a3;
}

.badge-en_cours {
    background: linear-gradient(135deg, #e3f2fd, #bbdefb);
    color: #0d47a1;
    border: 1px solid #90caf9;
}

.badge-expédiée {
    background: linear-gradient(135deg, #e8eaf6, #c5cae9);
    color: #1a237e;
    border: 1px solid #9fa8da;
}

.badge-livrée {
    background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
    color: #1b5e20;
    border: 1px solid #a5d6a7;
}

.badge-annulée {
    background: linear-gradient(135deg, #ffebee, #ffcdd2);
    color: #b71c1c;
    border: 1px solid #ef9a9a;
}

.order-title {
    font-size: 3rem;
    font-weight: 800;
    color: var(--dark);
    margin-bottom: 20px;
    line-height: 1.2;
    position: relative;
    z-index: 2;
}

.order-title span {
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline-block;
    position: relative;
}

.order-title span::after {
    content: '#';
    position: absolute;
    top: -10px;
    left: -20px;
    font-size: 1.5rem;
    color: rgba(255,107,157,0.3);
}

.order-meta-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 30px;
    position: relative;
    z-index: 2;
}

.meta-card {
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(10px);
    border-radius: 30px;
    padding: 20px 25px;
    display: flex;
    align-items: center;
    gap: 20px;
    border: 1px solid rgba(255, 255, 255, 0.8);
    box-shadow: 0 10px 20px rgba(255,107,157,0.1);
    transition: var(--transition-smooth);
}

.meta-card:hover {
    transform: translateY(-5px) scale(1.02);
    background: white;
    box-shadow: var(--shadow-md);
}

.meta-icon-wrapper {
    width: 60px;
    height: 60px;
    background: var(--gradient-primary);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    box-shadow: 0 10px 20px rgba(255,107,157,0.3);
    transition: var(--transition-smooth);
}

.meta-card:hover .meta-icon-wrapper {
    transform: rotate(5deg) scale(1.1);
}

.meta-content {
    flex: 1;
}

.meta-label {
    font-size: 0.85rem;
    color: #888;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.meta-value {
    font-weight: 700;
    color: var(--dark);
    font-size: 1.1rem;
}

/* ========================================
   TIMELINE AMÉLIORÉE
======================================== */
.timeline-wrapper {
    background: white;
    border-radius: 50px;
    padding: 50px;
    margin-bottom: 40px;
    box-shadow: var(--shadow-md);
    border: 1px solid #ffe9e9;
    position: relative;
    overflow: hidden;
}

.timeline-wrapper::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: var(--gradient-primary);
    opacity: 0.5;
}

.timeline-steps {
    display: flex;
    justify-content: space-between;
    position: relative;
    margin-top: 30px;
}

.timeline-steps::before {
    content: '';
    position: absolute;
    top: 35px;
    left: 60px;
    right: 60px;
    height: 3px;
    background: linear-gradient(90deg,
        #ffe9e9 0%,
        var(--rose) 50%,
        var(--mauve) 100%);
    border-radius: 3px;
    z-index: 1;
}

.step-item {
    position: relative;
    z-index: 2;
    flex: 1;
    text-align: center;
    transition: var(--transition-smooth);
    cursor: default;
}

.step-item:not(.completed):not(.active) {
    opacity: 0.7;
}

.step-indicator {
    width: 70px;
    height: 70px;
    background: white;
    border: 3px solid #ffe9e9;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 1.8rem;
    color: #999;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    box-shadow: 0 5px 15px rgba(255,107,157,0.1);
}

.step-item.completed .step-indicator {
    background: var(--gradient-primary);
    border-color: transparent;
    color: white;
    box-shadow: 0 15px 30px rgba(255,107,157,0.4);
    animation: pulse 2s infinite;
}

.step-item.active .step-indicator {
    border-color: var(--rose);
    color: var(--rose);
    transform: scale(1.15);
    box-shadow: 0 20px 40px rgba(255,107,157,0.3);
}

.step-item:hover .step-indicator {
    transform: scale(1.1);
}

.step-label {
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 8px;
    font-size: 1rem;
}

.step-date {
    font-size: 0.85rem;
    color: #888;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: #f8f9fa;
    padding: 5px 12px;
    border-radius: 30px;
    width: fit-content;
    margin: 0 auto;
    transition: var(--transition-smooth);
}

.step-item.completed .step-date {
    background: linear-gradient(135deg, #fff5f5, #ffe9e9);
    color: var(--rose);
}

/* ========================================
   TABLEAU DES PRODUITS
======================================== */
.products-table-wrapper {
    background: white;
    border-radius: 50px;
    padding: 50px;
    margin-bottom: 40px;
    box-shadow: var(--shadow-md);
    border: 1px solid #ffe9e9;
    overflow-x: auto;
}

.products-grid {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.product-row {
    display: grid;
    grid-template-columns: 3fr 1fr 1fr 1fr;
    gap: 20px;
    align-items: center;
    padding: 25px;
    background: #f8f9fa;
    border-radius: 30px;
    transition: var(--transition-smooth);
    border: 1px solid transparent;
}

.product-row:hover {
    background: white;
    border-color: #ffe9e9;
    transform: scale(1.01);
    box-shadow: var(--shadow-sm);
}

.product-row-header {
    background: transparent;
    font-weight: 600;
    color: var(--dark);
    padding: 15px 25px;
    border-radius: 30px;
    background: #f8f9fa;
    margin-bottom: 5px;
}

.product-info-cell {
    display: flex;
    align-items: center;
    gap: 20px;
}

.product-thumbnail {
    width: 100px;
    height: 100px;
    border-radius: 25px;
    object-fit: cover;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    transition: var(--transition-smooth);
    border: 3px solid white;
}

.product-thumbnail:hover {
    transform: scale(1.1) rotate(2deg);
    box-shadow: 0 20px 30px rgba(255,107,157,0.3);
}

.product-details h4 {
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 5px;
    color: var(--dark);
}

.variation-chips {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 5px;
}

.variation-chip {
    background: white;
    color: #666;
    padding: 5px 15px;
    border-radius: 30px;
    font-size: 0.85rem;
    border: 1px solid #ffe9e9;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.price-cell {
    font-weight: 700;
    color: var(--rose);
    font-size: 1.2rem;
    text-align: center;
}

.quantity-cell {
    text-align: center;
}

.quantity-badge-modern {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--gradient-primary);
    color: white;
    padding: 8px 20px;
    border-radius: 40px;
    font-weight: 700;
    font-size: 1.1rem;
    box-shadow: 0 5px 15px rgba(255,107,157,0.3);
    min-width: 80px;
}

.total-cell-modern {
    font-weight: 800;
    color: var(--dark);
    font-size: 1.3rem;
    text-align: right;
}

/* Message quand aucun article */
.empty-articles-message {
    text-align: center;
    padding: 60px 20px;
    background: #f8f9fa;
    border-radius: 40px;
    margin: 20px 0;
}

.empty-articles-message i {
    font-size: 4rem;
    color: var(--rose);
    opacity: 0.5;
    margin-bottom: 20px;
}

.empty-articles-message h4 {
    color: var(--dark);
    margin-bottom: 10px;
}

.empty-articles-message p {
    color: #999;
}

/* ========================================
   RÉCAPITULATIF
======================================== */
.summary-wrapper {
    background: white;
    border-radius: 50px;
    padding: 50px;
    margin-bottom: 40px;
    box-shadow: var(--shadow-md);
    border: 1px solid #ffe9e9;
}

.summary-layout {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr 1fr;
    gap: 30px;
}

.summary-block {
    background: #f8f9fa;
    border-radius: 40px;
    padding: 30px;
    transition: var(--transition-smooth);
    border: 1px solid #ffe9e9;
}

.summary-block:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-sm);
    background: white;
}

.block-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px dashed #ffe9e9;
}

.block-header i {
    width: 45px;
    height: 45px;
    background: var(--gradient-primary);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    box-shadow: 0 8px 15px rgba(255,107,157,0.2);
}

.block-header h5 {
    font-size: 1.2rem;
    font-weight: 700;
    margin: 0;
    color: var(--dark);
}

.address-content {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.address-name {
    font-weight: 700;
    color: var(--dark);
    font-size: 1.1rem;
}

.address-line {
    color: #666;
    display: flex;
    align-items: center;
    gap: 10px;
}

.address-line i {
    width: 20px;
    color: var(--rose);
}

.payment-summary {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.payment-line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px dashed #ffe9e9;
}

.payment-line:last-child {
    border-bottom: none;
}

.payment-label {
    color: #888;
    display: flex;
    align-items: center;
    gap: 8px;
}

.payment-status {
    padding: 6px 15px;
    border-radius: 30px;
    font-weight: 600;
    font-size: 0.9rem;
}

.payment-status.paid {
    background: #e8f5e8;
    color: #1b5e20;
}

.payment-status.pending {
    background: #fff3d8;
    color: #b45f06;
}

.totals-block {
    grid-column: span 3;
    background: var(--gradient-primary);
    border-radius: 40px;
    padding: 30px 40px;
    color: white;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.total-line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.total-line:last-child {
    border-bottom: none;
}

.grand-total-line {
    font-size: 1.8rem;
    font-weight: 800;
    padding-top: 20px;
    margin-top: 10px;
    border-top: 2px solid rgba(255,255,255,0.3);
}

/* ========================================
   BOUTONS D'ACTION
======================================== */
.actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.action-button {
    padding: 20px 30px;
    border-radius: 60px;
    font-weight: 600;
    transition: var(--transition-smooth);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    border: none;
    cursor: pointer;
    text-decoration: none;
    font-size: 1.1rem;
    position: relative;
    overflow: hidden;
    background: white;
    border: 2px solid #ffe9e9;
}

.action-button::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255,255,255,0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.action-button:hover::before {
    width: 300px;
    height: 300px;
}

.action-button-primary {
    background: var(--gradient-primary);
    color: white;
    border: none;
    box-shadow: 0 15px 30px rgba(255,107,157,0.3);
}

.action-button-primary:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(255,107,157,0.4);
}

.action-button-outline {
    background: white;
    color: var(--rose);
    border: 2px solid var(--rose);
}

.action-button-outline:hover {
    background: var(--gradient-primary);
    color: white;
    border-color: transparent;
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(255,107,157,0.3);
}

.action-button-danger {
    background: white;
    color: #dc3545;
    border: 2px solid #dc3545;
}

.action-button-danger:hover {
    background: #dc3545;
    color: white;
    border-color: #dc3545;
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(220,53,69,0.3);
}

.action-button-delete {
    background: white;
    color: #dc3545;
    border: 2px solid #dc3545;
}

.action-button-delete:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(220,53,69,0.3);
}

/* ========================================
   MODALS
======================================== */
.modal-custom .modal-content {
    border-radius: 50px;
    border: none;
    box-shadow: var(--shadow-lg);
    overflow: hidden;
}

.modal-custom .modal-header {
    background: linear-gradient(135deg, #fff5f5, #ffe9e9);
    border: none;
    padding: 30px 40px;
}

.modal-custom .modal-body {
    padding: 40px;
}

.cancel-icon, .delete-icon-large {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 30px;
    font-size: 3rem;
    animation: pulse 2s infinite;
}

.cancel-icon {
    background: linear-gradient(135deg, #ff6b9d20, #c06c9d20);
    color: #dc3545;
}

.delete-icon-large {
    background: #ffebee;
    color: #dc3545;
}

.order-number-highlight {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 30px;
    font-size: 1.2rem;
    margin: 15px 0;
}

/* ========================================
   SUIVI DE COLIS
======================================== */
.tracking-card {
    background: white;
    border-radius: 50px;
    padding: 40px;
    box-shadow: var(--shadow-md);
    border: 1px solid #ffe9e9;
    background: linear-gradient(135deg, #fff5f5, #ffe9e9);
    position: relative;
    overflow: hidden;
    margin-top: 20px;
}

.tracking-card::before {
    content: '📦';
    position: absolute;
    bottom: -20px;
    right: -20px;
    font-size: 150px;
    opacity: 0.1;
    transform: rotate(-10deg);
}

.tracking-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 30px;
    position: relative;
    z-index: 2;
}

.tracking-code {
    font-size: 2rem;
    font-weight: 800;
    letter-spacing: 3px;
    color: var(--rose);
    background: white;
    padding: 15px 30px;
    border-radius: 60px;
    box-shadow: var(--shadow-sm);
    border: 1px solid #ffe9e9;
}

.tracking-link-button {
    background: var(--gradient-primary);
    color: white;
    padding: 18px 40px;
    border-radius: 60px;
    text-decoration: none;
    font-weight: 700;
    transition: var(--transition-smooth);
    display: inline-flex;
    align-items: center;
    gap: 15px;
    font-size: 1.1rem;
    box-shadow: 0 15px 30px rgba(255,107,157,0.3);
}

.tracking-link-button:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 20px 40px rgba(255,107,157,0.4);
    color: white;
}

/* ========================================
   RESPONSIVE
======================================== */
@media (max-width: 1400px) {
    .summary-layout {
        grid-template-columns: 1fr;
    }
    .totals-block {
        grid-column: span 1;
    }
}

@media (max-width: 1200px) {
    .product-row {
        grid-template-columns: 2fr 1fr 1fr 1fr;
    }
    .product-thumbnail {
        width: 80px;
        height: 80px;
    }
}

@media (max-width: 992px) {
    .order-header, .timeline-wrapper, .products-table-wrapper, .summary-wrapper, .tracking-card {
        padding: 30px;
    }
    .order-title {
        font-size: 2.5rem;
    }
    .timeline-steps {
        flex-direction: column;
        gap: 30px;
    }
    .timeline-steps::before {
        display: none;
    }
    .step-item {
        display: flex;
        align-items: center;
        text-align: left;
        gap: 25px;
    }
    .step-indicator {
        margin: 0;
    }
    .product-row {
        grid-template-columns: 1fr;
    }
    .product-row-header {
        display: none;
    }
    .product-info-cell {
        flex-direction: column;
        align-items: flex-start;
    }
    .total-cell-modern {
        text-align: left;
    }
}

@media (max-width: 768px) {
    .order-title {
        font-size: 2rem;
    }
    .order-meta-grid {
        grid-template-columns: 1fr;
    }
    .actions-grid {
        grid-template-columns: 1fr;
    }
    .tracking-link-button {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endpush

@section('client-content')
<!-- Fil d'Ariane -->
<div class="section-fade-in">
    <nav class="breadcrumb-custom mb-4">
        <a href="{{ route('client.commandes.index') }}">
            <i class="fas fa-arrow-left"></i>
            <span>Retour à mes commandes</span>
        </a>
    </nav>
</div>

<!-- En-tête de la commande -->
<div class="order-header section-fade-in">
    <div class="position-relative" style="z-index: 2;">
        <div class="order-badge badge-{{ $commande->statut }}">
            <i class="fas {{ $commande->statut == 'en_attente' ? 'fa-clock' : ($commande->statut == 'en_cours' ? 'fa-spinner' : ($commande->statut == 'expédiée' ? 'fa-truck' : ($commande->statut == 'livrée' ? 'fa-check-circle' : 'fa-ban'))) }}"></i>
            {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}
        </div>

        <h1 class="order-title">
            Commande <span>{{ $commande->numero_commande }}</span>
        </h1>

        <div class="order-meta-grid">
            <div class="meta-card">
                <div class="meta-icon-wrapper">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="meta-content">
                    <div class="meta-label">Date de commande</div>
                    <div class="meta-value">{{ $commande->created_at->format('d/m/Y') }}</div>
                </div>
            </div>

            <div class="meta-card">
                <div class="meta-icon-wrapper">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="meta-content">
                    <div class="meta-label">Heure</div>
                    <div class="meta-value">{{ $commande->created_at->format('H:i') }}</div>
                </div>
            </div>

            <div class="meta-card">
                <div class="meta-icon-wrapper">
                    <i class="fas fa-credit-card"></i>
                </div>
                <div class="meta-content">
                    <div class="meta-label">Statut paiement</div>
                    <div class="meta-value">
                        <span class="badge bg-{{ $commande->statut_paiement == 'payé' ? 'success' : 'warning' }} p-2">
                            {{ ucfirst($commande->statut_paiement) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Timeline -->
@if($commande->statut != 'annulée')
<div class="timeline-wrapper section-fade-in">
    <div class="section-title-wrapper">
        <h3 class="section-title">Suivi de commande</h3>
    </div>

    <div class="timeline-steps">
        @php
            $etapes = [
                'en_attente' => ['label' => 'Commande reçue', 'icon' => 'fa-clock', 'date' => $commande->created_at],
                'en_cours' => ['label' => 'En préparation', 'icon' => 'fa-spinner', 'date' => null],
                'expédiée' => ['label' => 'Expédiée', 'icon' => 'fa-truck', 'date' => $commande->date_expedition],
                'livrée' => ['label' => 'Livrée', 'icon' => 'fa-check-circle', 'date' => $commande->date_livraison]
            ];
            $currentIndex = array_search($commande->statut, array_keys($etapes));
        @endphp

        @foreach($etapes as $key => $etape)
            @php
                $index = array_search($key, array_keys($etapes));
                $completed = $index <= $currentIndex;
                $active = $index == $currentIndex;
            @endphp
            <div class="step-item {{ $completed ? 'completed' : '' }} {{ $active ? 'active' : '' }}">
                <div class="step-indicator">
                    <i class="fas {{ $etape['icon'] }}"></i>
                </div>
                <div>
                    <div class="step-label">{{ $etape['label'] }}</div>
                    <div class="step-date">
                        @if($completed && $etape['date'])
                            <i class="far fa-calendar-alt"></i> {{ $etape['date'] instanceof \Carbon\Carbon ? $etape['date']->format('d/m/Y') : $etape['date'] }}
                        @elseif($completed && $key == 'en_attente')
                            <i class="far fa-calendar-alt"></i> {{ $etape['date']->format('d/m/Y') }}
                        @elseif($completed)
                            <i class="fas fa-check-circle"></i> Complété
                        @else
                            <i class="far fa-clock"></i> En attente
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- Articles commandés -->
<div class="products-table-wrapper section-fade-in">
    <div class="section-title-wrapper">
        <h3 class="section-title">Articles commandés</h3>
        <span class="badge bg-light text-dark p-3">
            <i class="fas fa-box me-2"></i>{{ $commande->articles->count() }} article(s)
        </span>
    </div>

    @if($commande->articles->count() > 0)
    <div class="products-grid">
        <div class="product-row product-row-header d-none d-lg-grid">
            <div>Produit</div>
            <div class="text-center">Prix unitaire</div>
            <div class="text-center">Quantité</div>
            <div class="text-end">Total</div>
        </div>

        @foreach($commande->articles as $article)
        <div class="product-row">
            <div class="product-info-cell">
                @php
                    $produitNom = 'Produit';
                    $produitImage = null;

                    if ($article->variation && $article->variation->produit) {
                        $produitNom = $article->variation->produit->nom ?? 'Produit';
                        $produitImage = $article->variation->produit->image ?? null;
                    }
                @endphp

                @if($produitImage)
                    <img src="{{ asset('storage/'.$produitImage) }}"
                         alt="{{ $produitNom }}"
                         class="product-thumbnail"
                         loading="lazy">
                @else
                    <div class="product-thumbnail bg-light d-flex align-items-center justify-content-center">
                        <i class="fas fa-gem fa-2x" style="color: var(--rose); opacity: 0.5;"></i>
                    </div>
                @endif

                <div class="product-details">
                    <h4>{{ $produitNom }}</h4>
                    @if($article->variation && $article->variation->valeursAttribut && $article->variation->valeursAttribut->count() > 0)
                        <div class="variation-chips">
                            @foreach($article->variation->valeursAttribut as $valeur)
                                <span class="variation-chip">
                                    <i class="fas fa-tag me-1"></i>
                                    {{ $valeur->valeur ?? 'Valeur' }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="price-cell text-center">
                {{ number_format($article->prix_unitaire ?? 0, 0, ',', ' ') }} FCFA
            </div>

            <div class="quantity-cell text-center">
                <span class="quantity-badge-modern">
                    {{ $article->quantite ?? 0 }}
                </span>
            </div>

            <div class="total-cell-modern">
                @php
                    $totalLigne = $article->total_ligne ?? ($article->prix_unitaire * $article->quantite ?? 0);
                @endphp
                {{ number_format($totalLigne, 0, ',', ' ') }} FCFA
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-articles-message">
        <i class="fas fa-box-open"></i>
        <h4>Aucun article dans cette commande</h4>
        <p>Les détails des articles ne sont pas disponibles pour le moment.</p>
    </div>
    @endif
</div>

<!-- Récapitulatif -->
<div class="summary-wrapper section-fade-in">
    <div class="section-title-wrapper">
        <h3 class="section-title">Récapitulatif</h3>
    </div>

    <div class="summary-layout">
        <!-- Adresse -->
        <div class="summary-block">
            <div class="block-header">
                <i class="fas fa-map-marker-alt"></i>
                <h5>Adresse de livraison</h5>
            </div>
            @if($commande->adresseLivraison)
                <div class="address-content">
                    <div class="address-name">{{ $commande->adresseLivraison->prenom }} {{ $commande->adresseLivraison->nom }}</div>
                    <div class="address-line"><i class="fas fa-home fa-fw"></i>{{ $commande->adresseLivraison->adresse_ligne1 }}</div>
                    @if($commande->adresseLivraison->adresse_ligne2)
                        <div class="address-line"><i class="fas fa-location-dot fa-fw"></i>{{ $commande->adresseLivraison->adresse_ligne2 }}</div>
                    @endif
                    <div class="address-line"><i class="fas fa-map-pin fa-fw"></i>{{ $commande->adresseLivraison->code_postal }} {{ $commande->adresseLivraison->ville }}</div>
                    <div class="address-line"><i class="fas fa-globe fa-fw"></i>{{ $commande->adresseLivraison->pays }}</div>
                    <div class="address-line"><i class="fas fa-phone fa-fw"></i>{{ $commande->adresseLivraison->telephone }}</div>
                </div>
            @endif
        </div>

        <!-- Paiement -->
        <div class="summary-block">
            <div class="block-header">
                <i class="fas fa-credit-card"></i>
                <h5>Paiement</h5>
            </div>
            <div class="payment-summary">
                <div class="payment-line">
                    <span class="payment-label"><i class="fas fa-wallet"></i>Méthode</span>
                    <span class="payment-value">{{ $commande->paiements->first()->methode ?? 'Non spécifié' }}</span>
                </div>
                <div class="payment-line">
                    <span class="payment-label"><i class="fas fa-check-circle"></i>Statut</span>
                    <span class="payment-status {{ $commande->statut_paiement == 'payé' ? 'paid' : 'pending' }}">
                        {{ ucfirst($commande->statut_paiement) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Montants -->
        <div class="summary-block">
            <div class="block-header">
                <i class="fas fa-calculator"></i>
                <h5>Détails montants</h5>
            </div>
            <div class="payment-summary">
                <div class="payment-line">
                    <span class="payment-label">Sous-total</span>
                    <span class="payment-value">{{ number_format($commande->sous_total ?? 0, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="payment-line">
                    <span class="payment-label">Frais de livraison</span>
                    <span class="payment-value">{{ number_format($commande->frais_livraison ?? 0, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="payment-line">
                    <span class="payment-label">Taxes</span>
                    <span class="payment-value">{{ number_format($commande->taxe ?? 0, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>
        </div>

        <!-- Total -->
        <div class="totals-block">
            <div class="total-line"><span>Sous-total</span><span>{{ number_format($commande->sous_total ?? 0, 0, ',', ' ') }} FCFA</span></div>
            <div class="total-line"><span>Livraison</span><span>{{ number_format($commande->frais_livraison ?? 0, 0, ',', ' ') }} FCFA</span></div>
            <div class="total-line"><span>Taxes</span><span>{{ number_format($commande->taxe ?? 0, 0, ',', ' ') }} FCFA</span></div>
            <div class="total-line grand-total-line"><span>TOTAL</span><span>{{ number_format($commande->total ?? 0, 0, ',', ' ') }} FCFA</span></div>
        </div>
    </div>
</div>

<!-- Actions -->
<div class="actions-grid section-fade-in">
    @if($commande->statut == 'livrée')
        <a href="#" class="action-button action-button-primary">
            <i class="fas fa-star"></i> Laisser un avis
        </a>
    @endif

    <a href="#" class="action-button action-button-outline">
        <i class="fas fa-file-pdf"></i> Télécharger la facture
    </a>

    @if(in_array($commande->statut, ['en_attente', 'en_cours']))
        <button type="button" class="action-button action-button-danger" onclick="openCancelModal()">
            <i class="fas fa-times-circle"></i> Annuler la commande
        </button>
    @endif

    @if(in_array($commande->statut, ['annulée', 'livrée']))
        <button type="button" class="action-button action-button-delete" onclick="openDeleteModal()">
            <i class="fas fa-trash-alt"></i> Supprimer la commande
        </button>
    @endif
</div>

<!-- Modal Annulation -->
<div class="modal fade modal-custom" id="cancelModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h5 class="modal-title w-100">Confirmation d'annulation</h5>
            </div>
            <div class="modal-body text-center">
                <div class="cancel-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h4 class="mb-3">Annuler la commande ?</h4>
                <p class="text-muted mb-4">
                    Êtes-vous sûr de vouloir annuler la commande <strong class="text-danger">#{{ $commande->numero_commande }}</strong> ?
                    <br><span class="small">Cette action est irréversible.</span>
                </p>

                <form action="{{ route('client.commandes.annuler', $commande) }}" method="POST" id="cancelForm">
                    @csrf
                    <div class="d-flex gap-3">
                        <button type="button" class="btn btn-outline-secondary flex-grow-1 py-3" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Non, conserver
                        </button>
                        <button type="submit" class="btn btn-danger flex-grow-1 py-3">
                            <i class="fas fa-trash me-2"></i>Oui, annuler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Suppression - VERSION CORRIGÉE -->
<div class="modal fade modal-custom" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-center" style="background: #dc3545; color: white;">
                <h5 class="modal-title w-100">⚠️ Supprimer la commande</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="delete-icon-large">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h4 class="mb-3">Suppression définitive</h4>
                <p class="text-muted mb-3">
                    Vous êtes sur le point de supprimer définitivement la commande :
                </p>
                <div class="order-number-highlight bg-light rounded mb-3 p-3">
                    <strong class="fs-4">#{{ $commande->numero_commande }}</strong>
                </div>
                <div class="alert alert-danger">
                    <i class="fas fa-skull-crosswalk me-2"></i>
                    <strong>Attention :</strong> Cette action est irréversible.
                </div>

                <form action="{{ route('client.commandes.destroy', $commande) }}" method="POST" id="deleteForm">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex gap-3 mt-4">
                        <button type="button" class="btn btn-outline-secondary flex-grow-1 py-3" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Annuler
                        </button>
                        <button type="submit" class="btn btn-danger flex-grow-1 py-3" id="deleteSubmitBtn">
                            <i class="fas fa-trash-alt me-2"></i>Oui, supprimer définitivement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Suivi colis -->
@if($commande->statut == 'expédiée' && $commande->numero_suivi)
<div class="tracking-card section-fade-in">
    <div class="tracking-header">
        <h3 class="section-title mb-0">Suivi de colis</h3>
        <div class="tracking-code">{{ $commande->numero_suivi }}</div>
    </div>
    <div class="text-center text-lg-start">
        <a href="#" class="tracking-link-button">
            <i class="fas fa-map-marker-alt"></i> Suivre mon colis <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>
@endif

<script>
function openCancelModal() {
    new bootstrap.Modal(document.getElementById('cancelModal')).show();
}

function openDeleteModal() {
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

document.addEventListener('DOMContentLoaded', function() {
    const cancelForm = document.getElementById('cancelForm');
    if (cancelForm) {
        cancelForm.addEventListener('submit', function(e) {
            const btn = this.querySelector('button[type="submit"]');
            if (btn.disabled) e.preventDefault();
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Annulation...';
        });
    }

    const deleteForm = document.getElementById('deleteForm');
    if (deleteForm) {
        deleteForm.addEventListener('submit', function(e) {
            const btn = this.querySelector('button[type="submit"]');
            if (btn.disabled) e.preventDefault();
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Suppression...';
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
    const deleteForm = document.getElementById('deleteForm');
    if (deleteForm) {
        deleteForm.addEventListener('submit', function(e) {
            e.preventDefault(); // TEMPORAIRE : pour voir ce qui se passe

            console.log('Formulaire soumis !');
            console.log('Action:', this.action);
            console.log('Méthode:', this.method);
            console.log('Token:', this.querySelector('input[name="_token"]').value);
            console.log('Method input:', this.querySelector('input[name="_method"]').value);

            // Pour tester, on va faire une requête AJAX
            fetch(this.action, {
                method: 'POST', // Toujours POST avec _method=DELETE
                headers: {
                    'X-CSRF-TOKEN': this.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    _method: 'DELETE'
                })
            })
            .then(response => response.json())
            .then(data => {
                console.log('Réponse:', data);
                if (data.success) {
                    window.location.href = data.redirect;
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
            });
        });
    }
});
});
</script>
@endsection
