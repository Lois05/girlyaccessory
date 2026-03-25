@extends('front.layouts.front')

@section('title', 'Boutique - Girly\'s Accessory')

@push('styles')
<style>
    /* ========================================
       VARIABLES ET ANIMATIONS
    ======================================== */
    :root {
        --card-hover-transform: translateY(-10px);
        --card-shadow: 0 20px 40px rgba(255,107,157,0.15);
        --transition-smooth: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    @keyframes float {
        0% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(-5%, -5%) rotate(120deg); }
        66% { transform: translate(5%, 5%) rotate(240deg); }
        100% { transform: translate(0, 0) rotate(360deg); }
    }

    @keyframes pulse {
        0% { transform: scale(1); box-shadow: 0 10px 20px rgba(255,107,157,0.3); }
        50% { transform: scale(1.05); box-shadow: 0 15px 30px rgba(255,107,157,0.5); }
        100% { transform: scale(1); box-shadow: 0 10px 20px rgba(255,107,157,0.3); }
    }

    @keyframes countUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ========================================
       HERO SECTION
    ======================================== */
    .shop-hero {
        background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);
        border-radius: 50px;
        padding: 80px 60px;
        margin-bottom: 50px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(255,107,157,0.15);
    }

    .shop-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,107,157,0.1) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 20s infinite;
    }

    .shop-hero-content {
        position: relative;
        z-index: 2;
        max-width: 600px;
    }

    .shop-hero h1 {
        font-size: 4rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .shop-hero h1 span {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .shop-hero p {
        font-size: 1.2rem;
        color: #666;
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .shop-stats {
        display: flex;
        gap: 40px;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--rose);
        line-height: 1;
    }

    .stat-label {
        color: #666;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* ========================================
       FILTRES
    ======================================== */
    .filter-card {
        background: white;
        border-radius: 30px;
        padding: 30px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
        margin-bottom: 30px;
        transition: var(--transition-smooth);
        position: sticky;
        top: 100px;
    }

    .filter-card:hover {
        box-shadow: 0 30px 60px rgba(255,107,157,0.15);
    }

    .filter-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        cursor: pointer;
        border-bottom: 2px solid #ffe9e9;
        padding-bottom: 15px;
    }

    .filter-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--dark);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .filter-title i {
        color: var(--rose);
        font-size: 1.5rem;
    }

    .filter-toggle {
        color: var(--rose);
        font-size: 1.2rem;
        transition: transform 0.3s;
    }

    .filter-toggle.rotated {
        transform: rotate(180deg);
    }

    .filter-section {
        margin-bottom: 25px;
        border-bottom: 2px solid #ffe9e9;
        padding-bottom: 20px;
    }

    .filter-section:last-child {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 0;
    }

    .filter-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 15px;
        color: var(--dark);
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
    }

    .filter-section-title i {
        color: var(--rose);
        transition: transform 0.3s;
    }

    .filter-section-title i.rotated {
        transform: rotate(180deg);
    }

    .filter-options {
        transition: all 0.3s;
        overflow: hidden;
        max-height: 500px;
    }

    .filter-options.collapsed {
        max-height: 0;
        opacity: 0;
        margin: 0;
    }

    /* Style des liens de catégories */
    .category-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 8px 12px;
        border-radius: 10px;
        transition: all 0.3s;
        color: var(--dark);
        text-decoration: none;
    }

    .category-link:hover {
        background: linear-gradient(135deg, #fff5f5, #ffe9e9);
        transform: translateX(5px);
    }

    .category-link.active {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
    }

    .category-link.active .filter-count {
        background: white;
        color: var(--rose);
    }

    .category-parent {
        margin-top: 10px;
    }

    .category-parent .category-link {
        font-weight: 600;
        border-left: 3px solid var(--rose);
    }

    .category-child .category-link {
        font-size: 0.95rem;
        opacity: 0.9;
    }

    .category-name {
        flex: 1;
    }

    .filter-option {
        margin-bottom: 8px;
    }

    .filter-option input[type="radio"],
    .filter-option input[type="checkbox"] {
        appearance: none;
        -webkit-appearance: none;
        width: 20px;
        height: 20px;
        border: 2px solid #ffe9e9;
        border-radius: 5px;
        margin-right: 10px;
        position: relative;
        cursor: pointer;
        transition: all 0.3s;
    }

    .filter-option input[type="radio"] {
        border-radius: 50%;
    }

    .filter-option input[type="radio"]:checked,
    .filter-option input[type="checkbox"]:checked {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-color: transparent;
    }

    .filter-option input[type="radio"]:checked::after,
    .filter-option input[type="checkbox"]:checked::after {
        content: '\f00c';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-size: 12px;
    }

    .filter-option label {
        color: #666;
        cursor: pointer;
        font-size: 0.95rem;
        transition: color 0.3s;
    }

    .filter-option:hover label {
        color: var(--rose);
    }

    .filter-count {
        color: #999;
        font-size: 0.85rem;
        margin-left: 5px;
        background: #f8f9fa;
        padding: 2px 8px;
        border-radius: 20px;
    }

    /* Prix */
    .price-range {
        padding: 10px 0;
    }

    .price-inputs {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .price-input {
        flex: 1;
        padding: 10px 15px;
        border: 2px solid #ffe9e9;
        border-radius: 15px;
        font-size: 0.9rem;
        transition: all 0.3s;
    }

    .price-input:focus {
        border-color: var(--rose);
        outline: none;
        box-shadow: 0 0 0 3px rgba(255,107,157,0.1);
    }

    /* ========================================
       FILTRES ACTIFS
    ======================================== */
    .active-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
        padding: 15px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }

    .active-filter-tag {
        background: linear-gradient(135deg, #fff5f5, #ffe9e9);
        color: var(--dark);
        padding: 8px 15px;
        border-radius: 30px;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid rgba(255,107,157,0.3);
    }

    .active-filter-tag i {
        color: var(--rose);
        cursor: pointer;
        transition: all 0.3s;
    }

    .active-filter-tag i:hover {
        color: #f56565;
        transform: scale(1.2);
    }

    /* ========================================
       FILTRES RAPIDES
    ======================================== */
    .quick-filters {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .quick-filter-btn {
        background: white;
        border: 2px solid #ffe9e9;
        color: #666;
        padding: 10px 20px;
        border-radius: 30px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .quick-filter-btn:hover {
        border-color: var(--rose);
        color: var(--rose);
        transform: translateY(-2px);
    }

    .quick-filter-btn.active {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-color: transparent;
        color: white;
    }

    /* ========================================
       SHOP CONTROLS (En-tête et tri)
    ======================================== */
    .shop-controls {
        background: white;
        border-radius: 60px;
        padding: 20px 30px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.15);
        border: 1px solid #ffe9e9;
        margin-bottom: 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        position: relative;
        overflow: hidden;
        transition: var(--transition-smooth);
    }

    .shop-controls::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -20%;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, rgba(255,107,157,0.1) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 8s infinite;
        pointer-events: none;
    }

    .shop-controls:hover {
        box-shadow: 0 30px 60px rgba(255,107,157,0.2);
        transform: translateY(-3px);
    }

    .results-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .results-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        box-shadow: 0 10px 20px rgba(255,107,157,0.3);
        animation: pulse 2s infinite;
    }

    .results-text {
        display: flex;
        flex-direction: column;
    }

    .results-label {
        font-size: 0.85rem;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .results-count {
        display: flex;
        align-items: baseline;
        gap: 5px;
    }

    .count-number {
        font-size: 2rem;
        font-weight: 800;
        color: var(--rose);
        line-height: 1;
        animation: countUp 1s ease-out;
    }

    .count-text {
        color: #666;
        font-size: 1rem;
    }

    .sort-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #f8f9fa;
        padding: 5px 15px;
        border-radius: 40px;
        border: 2px solid #ffe9e9;
        transition: all 0.3s;
    }

    .sort-wrapper:hover {
        border-color: var(--rose);
        background: white;
    }

    .sort-icon {
        color: var(--rose);
        font-size: 1.2rem;
    }

    .sort-select {
        border: none;
        background: transparent;
        padding: 12px 25px 12px 5px;
        color: var(--dark);
        font-weight: 500;
        outline: none;
        cursor: pointer;
        min-width: 180px;
        font-size: 1rem;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23ff6b9d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right center;
    }

    .sort-select option {
        padding: 10px;
        font-size: 0.95rem;
    }

    .view-toggle {
        display: flex;
        gap: 8px;
        background: #f8f9fa;
        padding: 5px;
        border-radius: 40px;
        border: 2px solid #ffe9e9;
    }

    .view-btn {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        border: none;
        background: transparent;
        color: #999;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 1.2rem;
    }

    .view-btn:hover {
        color: var(--rose);
        transform: scale(1.1);
    }

    .view-btn.active {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        box-shadow: 0 10px 20px rgba(255,107,157,0.3);
    }

    /* ========================================
       GRILLE PRODUITS
    ======================================== */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        margin-bottom: 50px;
    }

    .products-grid.list-view {
        grid-template-columns: 1fr;
    }

    .product-card {
        background: white;
        border-radius: 25px;
        overflow: hidden;
        transition: var(--transition-smooth);
        position: relative;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid #ffe9e9;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: var(--card-hover-transform);
        box-shadow: var(--card-shadow);
    }

    .product-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 2;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .badge {
        padding: 5px 15px;
        border-radius: 25px;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .badge-new {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
    }

    .badge-sale {
        background: #ff6b6b;
        color: white;
    }

    .product-image-wrapper {
        position: relative;
        overflow: hidden;
        padding-top: 100%;
        background: #f8f9fa;
    }

    .product-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s;
    }

    .product-card:hover .product-image {
        transform: scale(1.1);
    }

    .product-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.5), transparent);
        padding: 30px 15px 15px;
        transform: translateY(100%);
        transition: transform 0.3s;
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .product-card:hover .product-overlay {
        transform: translateY(0);
    }

    .product-action {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
        color: var(--dark);
        font-size: 1.1rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .product-action:hover {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        transform: scale(1.1);
    }

    .product-info {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .product-category {
        color: var(--rose);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .product-name {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 10px;
        line-height: 1.4;
        transition: color 0.3s;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-decoration: none;
    }

    .product-name:hover {
        color: var(--rose);
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 10px;
    }

    .stars {
        color: #ffc107;
        font-size: 0.85rem;
    }

    .reviews-count {
        color: #999;
        font-size: 0.8rem;
    }

    .product-price {
        display: flex;
        align-items: baseline;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: auto;
    }

    .current-price {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--rose);
    }

    .old-price {
        font-size: 1rem;
        color: #999;
        text-decoration: line-through;
    }

    .product-stock {
        margin-top: 10px;
        font-size: 0.8rem;
        color: #666;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .stock-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .stock-high { background: #48bb78; }
    .stock-medium { background: #f6ad55; }
    .stock-low { background: #f56565; }

    /* ========================================
       PAGINATION AMÉLIORÉE
    ======================================== */
    .pagination-wrapper {
        margin-top: 60px;
        position: relative;
    }

    .pagination {
        gap: 8px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .page-item {
        margin: 0 2px;
    }

    .page-link {
        border: none;
        color: var(--dark);
        padding: 12px 18px;
        border-radius: 15px;
        font-weight: 500;
        transition: all 0.3s;
        background: white;
        box-shadow: 0 5px 15px rgba(255,107,157,0.1);
        min-width: 45px;
        text-align: center;
    }

    .page-link:hover {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 10px 25px rgba(255,107,157,0.3);
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        box-shadow: 0 10px 20px rgba(255,107,157,0.3);
    }

    .page-item.disabled .page-link {
        background: #f8f9fa;
        color: #999;
        box-shadow: none;
        opacity: 0.7;
    }

    /* Pagination info */
    .pagination-info {
        text-align: center;
        margin-bottom: 20px;
        color: #666;
        font-size: 0.95rem;
    }

    .pagination-info strong {
        color: var(--rose);
        font-size: 1.1rem;
    }

    /* Per-page selector */
    .per-page-selector {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: white;
        padding: 5px 15px;
        border-radius: 40px;
        border: 2px solid #ffe9e9;
        margin-left: 15px;
    }

    .per-page-selector select {
        border: none;
        background: transparent;
        padding: 8px 20px 8px 10px;
        color: var(--dark);
        font-weight: 500;
        outline: none;
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23ff6b9d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right center;
    }

    /* Load more button (alternative) */
    .load-more-container {
        text-align: center;
        margin-top: 40px;
    }

    .load-more-btn {
        background: white;
        border: 2px solid var(--rose);
        color: var(--rose);
        padding: 15px 40px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .load-more-btn:hover {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(255,107,157,0.3);
    }

    .load-more-btn i {
        transition: transform 0.3s;
    }

    .load-more-btn:hover i {
        transform: translateX(5px);
    }

    /* ========================================
       EMPTY STATE
    ======================================== */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 40px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
    }

    .empty-state i {
        font-size: 5rem;
        color: var(--rose);
        opacity: 0.3;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 2rem;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #666;
        margin-bottom: 30px;
    }

    /* ========================================
       QUICK VIEW MODAL
    ======================================== */
    .quick-view-modal .modal-content {
        border-radius: 30px;
        border: none;
        overflow: hidden;
    }

    .quick-view-modal .modal-header {
        border: none;
        padding: 20px 25px 0;
    }

    .quick-view-modal .modal-body {
        padding: 20px 25px 30px;
    }

    /* ========================================
       RESPONSIVE
    ======================================== */
    @media (max-width: 1200px) {
        .products-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 992px) {
        .shop-hero h1 {
            font-size: 3rem;
        }

        .shop-hero {
            padding: 60px 40px;
        }
    }

    @media (max-width: 768px) {
        .products-grid {
            grid-template-columns: 1fr;
        }

        .shop-hero h1 {
            font-size: 2.5rem;
        }

        .shop-hero {
            padding: 40px 25px;
        }

        .filter-card {
            position: static;
            margin-bottom: 30px;
        }

        .shop-controls {
            flex-direction: column;
            align-items: stretch;
            border-radius: 30px;
            padding: 20px;
        }

        .results-info {
            justify-content: center;
        }

        .sort-wrapper {
            width: 100%;
            justify-content: space-between;
        }

        .sort-select {
            width: 100%;
            min-width: auto;
        }

        .view-toggle {
            align-self: center;
        }

        .page-link {
            padding: 10px 14px;
            min-width: 40px;
        }

        .pagination-info {
            font-size: 0.9rem;
        }
    }

    @media (max-width: 480px) {
        .results-icon {
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
        }

        .count-number {
            font-size: 1.5rem;
        }

        .count-text {
            font-size: 0.9rem;
        }

        .shop-stats {
            flex-direction: column;
            gap: 15px;
        }

        /* ========================================
   PAGINATION STYLISÉE
======================================== */
.pagination-wrapper {
    margin-top: 50px;
    background: white;
    border-radius: 30px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(255,107,157,0.1);
    border: 1px solid #ffe9e9;
}

.pagination-info {
    text-align: center;
    margin-bottom: 20px;
    color: #666;
    font-size: 1rem;
    padding-bottom: 15px;
    border-bottom: 2px solid #ffe9e9;
}

.pagination-info strong {
    color: var(--rose);
    font-size: 1.2rem;
    font-weight: 700;
    margin: 0 3px;
}

.pagination {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
    margin: 0;
    padding: 0;
    list-style: none;
}

.page-item {
    margin: 0;
    list-style: none;
}

.page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 45px;
    height: 45px;
    padding: 0 12px;
    border-radius: 15px;
    background: white;
    border: 2px solid #ffe9e9;
    color: var(--dark);
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 1rem;
    box-shadow: 0 5px 10px rgba(255,107,157,0.05);
}

.page-link i {
    font-size: 0.9rem;
}

.page-link:hover {
    background: linear-gradient(135deg, var(--rose), var(--mauve));
    border-color: transparent;
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(255,107,157,0.3);
}

.page-item.active .page-link {
    background: linear-gradient(135deg, var(--rose), var(--mauve));
    border-color: transparent;
    color: white;
    font-weight: 600;
    box-shadow: 0 10px 20px rgba(255,107,157,0.3);
}

.page-item.disabled .page-link {
    background: #f8f9fa;
    border-color: #ffe9e9;
    color: #ccc;
    cursor: not-allowed;
    pointer-events: none;
    opacity: 0.7;
    box-shadow: none;
}

/* Responsive */
@media (max-width: 768px) {
    .pagination-wrapper {
        padding: 20px;
    }

    .page-link {
        min-width: 38px;
        height: 38px;
        font-size: 0.9rem;
        padding: 0 8px;
    }

    .pagination-info {
        font-size: 0.9rem;
    }

    .pagination-info strong {
        font-size: 1rem;
    }
}
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="shop-hero" data-aos="fade-down">
    <div class="shop-hero-content">
        <h1>Notre <span>Boutique</span></h1>
        <p>Découvrez notre collection d'accessoires tendance, sélectionnés avec soin pour révéler votre style unique.</p>

        <div class="shop-stats">
            <div class="stat-item">
                <div class="stat-number">{{ App\Models\Produit::count() }}</div>
                <div class="stat-label">Produits</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ App\Models\Categorie::count() }}</div>
                <div class="stat-label">Catégories</div>
            </div>
        </div>
    </div>
</section>

<div class="container py-4">
    <div class="row">
        <!-- Sidebar Filtres -->
        <div class="col-lg-3">
            <div class="filter-card" data-aos="fade-right">
                <div class="filter-header" onclick="toggleFilters()">
                    <div class="filter-title">
                        <i class="fas fa-sliders-h"></i>
                        Filtres
                    </div>
                    <i class="fas fa-chevron-down filter-toggle" id="filterToggle"></i>
                </div>

                <div id="filterContent">
                    <form action="{{ route('boutique') }}" method="GET" id="filter-form">
                        <!-- Catégories -->
                        <div class="filter-section">
                            <div class="filter-section-title" onclick="toggleSection('categories')">
                                <span>Catégories</span>
                                <i class="fas fa-chevron-down" id="categoriesToggle"></i>
                            </div>
                            <div class="filter-options" id="categoriesSection">
                                <!-- Lien "Toutes les catégories" -->
                                <div class="filter-option">
                                    <a href="{{ route('boutique') }}"
                                       class="category-link {{ !request('categorie') ? 'active' : '' }}">
                                        <span class="category-name">Toutes les catégories</span>
                                        <span class="filter-count">{{ App\Models\Produit::count() }}</span>
                                    </a>
                                </div>

                                <!-- Catégories principales et sous-catégories -->
                                @foreach($categories as $categorie)
                                    @if($categorie->categorie_parent_id === null)
                                        <!-- Catégorie parente -->
                                        <div class="filter-option category-parent">
                                            <a href="{{ route('boutique', ['categorie' => $categorie->id]) }}"
                                               class="category-link {{ request('categorie') == $categorie->id ? 'active' : '' }}">
                                                <span class="category-name">{{ $categorie->nom }}</span>
                                                <span class="filter-count">{{ $categorie->produits_count }}</span>
                                            </a>
                                        </div>

                                        <!-- Sous-catégories -->
                                        @foreach($categories as $sous)
                                            @if($sous->categorie_parent_id == $categorie->id)
                                            <div class="filter-option category-child" style="padding-left: 25px;">
                                                <a href="{{ route('boutique', ['categorie' => $sous->id]) }}"
                                                   class="category-link {{ request('categorie') == $sous->id ? 'active' : '' }}">
                                                    <span class="category-name">↳ {{ $sous->nom }}</span>
                                                    <span class="filter-count">{{ $sous->produits_count }}</span>
                                                </a>
                                            </div>
                                            @endif
                                        @endforeach
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <!-- Prix -->
                        <div class="filter-section">
                            <div class="filter-section-title" onclick="toggleSection('prix')">
                                <span>Prix</span>
                                <i class="fas fa-chevron-down" id="prixToggle"></i>
                            </div>
                            <div class="filter-options" id="prixSection">
                                <div class="price-range">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <input type="number" name="prix_min" class="price-input"
                                                   placeholder="Min" value="{{ request('prix_min') }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" name="prix_max" class="price-input"
                                                   placeholder="Max" value="{{ request('prix_max') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- En stock uniquement -->
                        <div class="filter-section">
                            <div class="filter-option">
                                <input type="checkbox" name="en_stock" id="en_stock" value="1"
                                       {{ request('en_stock') ? 'checked' : '' }}
                                       onchange="document.getElementById('filter-form').submit()">
                                <label for="en_stock">En stock uniquement</label>
                            </div>
                        </div>

                        <!-- Promotions -->
                        <div class="filter-section">
                            <div class="filter-option">
                                <input type="checkbox" name="en_promo" id="en_promo" value="1"
                                       {{ request('en_promo') ? 'checked' : '' }}
                                       onchange="document.getElementById('filter-form').submit()">
                                <label for="en_promo">En promotion</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-3"
                                style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 15px; padding: 15px;">
                            <i class="fas fa-filter me-2"></i>Appliquer les filtres
                        </button>

                        @if(request()->anyFilled(['categorie', 'prix_min', 'prix_max', 'en_stock', 'en_promo', 'tri']))
                            <a href="{{ route('boutique') }}" class="btn btn-outline-secondary w-100 mt-2"
                               style="border-radius: 15px; padding: 15px;">
                                <i class="fas fa-times me-2"></i>Effacer les filtres
                            </a>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <!-- Liste Produits -->
        <div class="col-lg-9">
            <!-- Filtres rapides -->
            <div class="quick-filters">
                <button class="quick-filter-btn" onclick="window.location.href='{{ route('boutique', ['sort' => 'nouveaute']) }}'">
                    <i class="fas fa-clock"></i> Nouveautés
                </button>
                <button class="quick-filter-btn" onclick="window.location.href='{{ route('boutique', ['sort' => 'prix_asc']) }}'">
                    <i class="fas fa-arrow-up"></i> Prix croissant
                </button>
                <button class="quick-filter-btn" onclick="window.location.href='{{ route('boutique', ['sort' => 'prix_desc']) }}'">
                    <i class="fas fa-arrow-down"></i> Prix décroissant
                </button>
                <button class="quick-filter-btn" onclick="window.location.href='{{ route('boutique', ['en_stock' => 1]) }}'">
                    <i class="fas fa-check-circle"></i> En stock
                </button>
                <button class="quick-filter-btn" onclick="window.location.href='{{ route('boutique', ['en_promo' => 1]) }}'">
                    <i class="fas fa-tag"></i> Promotions
                </button>
            </div>

            <!-- Filtres actifs -->
            @if(request()->anyFilled(['categorie', 'prix_min', 'prix_max', 'en_stock', 'en_promo']))
            <div class="active-filters">
                <span class="active-filter-tag">
                    Filtres actifs:
                </span>

                @if(request('categorie'))
                    @php
                        $cat = App\Models\Categorie::find(request('categorie'));
                    @endphp
                    <span class="active-filter-tag">
                        {{ $cat->nom ?? 'Catégorie' }}
                        <i class="fas fa-times" onclick="removeFilter('categorie')"></i>
                    </span>
                @endif

                @if(request('prix_min') || request('prix_max'))
                    <span class="active-filter-tag">
                        Prix: {{ request('prix_min') ?? 0 }} - {{ request('prix_max') ?? '∞' }}
                        <i class="fas fa-times" onclick="removeFilter('prix_min', 'prix_max')"></i>
                    </span>
                @endif

                @if(request('en_stock'))
                    <span class="active-filter-tag">
                        En stock
                        <i class="fas fa-times" onclick="removeFilter('en_stock')"></i>
                    </span>
                @endif

                @if(request('en_promo'))
                    <span class="active-filter-tag">
                        En promotion
                        <i class="fas fa-times" onclick="removeFilter('en_promo')"></i>
                    </span>
                @endif

                <a href="{{ route('boutique') }}" class="active-filter-tag" style="background: var(--rose); color: white;">
                    <i class="fas fa-times"></i> Tout effacer
                </a>
            </div>
            @endif

            <!-- En-tête et tri amélioré -->
            <div class="shop-controls" data-aos="fade-up">
                <div class="results-info">
                    <div class="results-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <div class="results-text">
                        <span class="results-label">Notre collection</span>
                        <div class="results-count">
                            <span class="count-number">{{ $produits->total() }}</span>
                            <span class="count-text">produits trouvés</span>
                        </div>
                    </div>
                </div>

                <div class="sort-wrapper">
                    <div class="sort-icon">
                        <i class="fas fa-arrow-down-wide-short"></i>
                    </div>
                    <select class="sort-select" id="sortSelect">
                        <option value="{{ request()->fullUrlWithQuery(['tri' => 'nouveaute']) }}"
                                {{ request('tri') == 'nouveaute' ? 'selected' : '' }}>
                            🔥 Nouveautés
                        </option>
                        <option value="{{ request()->fullUrlWithQuery(['tri' => 'prix_asc']) }}"
                                {{ request('tri') == 'prix_asc' ? 'selected' : '' }}>
                            ⬆️ Prix croissant
                        </option>
                        <option value="{{ request()->fullUrlWithQuery(['tri' => 'prix_desc']) }}"
                                {{ request('tri') == 'prix_desc' ? 'selected' : '' }}>
                            ⬇️ Prix décroissant
                        </option>
                        <option value="{{ request()->fullUrlWithQuery(['tri' => 'nom_asc']) }}"
                                {{ request('tri') == 'nom_asc' ? 'selected' : '' }}>
                            📝 Nom (A-Z)
                        </option>
                        <option value="{{ request()->fullUrlWithQuery(['tri' => 'popularite']) }}"
                                {{ request('tri') == 'popularite' ? 'selected' : '' }}>
                            ⭐ Popularité
                        </option>
                    </select>
                </div>

                <div class="view-toggle">
                    <button class="view-btn grid-view active" onclick="setView('grid')" title="Vue grille">
                        <i class="fas fa-grid-2"></i>
                    </button>
                    <button class="view-btn list-view" onclick="setView('list')" title="Vue liste">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>

            <!-- Grille produits -->
            @if($produits->count() > 0)
                <div class="products-grid" id="productsGrid" data-aos="fade-up" data-aos-delay="100">
                    @foreach($produits as $produit)
                    <div class="product-card">
                        <!-- Badges -->
                        <div class="product-badge">
                            @if($produit->created_at->diffInDays(now()) < 7)
                                <span class="badge badge-new">Nouveau</span>
                            @endif
                            @if($produit->prix_comparaison && $produit->prix_comparaison > $produit->prix)
                                <span class="badge badge-sale">-{{ round((1 - $produit->prix/$produit->prix_comparaison)*100) }}%</span>
                            @endif
                        </div>

                        <!-- Image -->
                        <div class="product-image-wrapper">
                            @if($produit->image)
                                <img src="{{ asset('storage/'.$produit->image) }}"
                                     alt="{{ $produit->nom }}"
                                     class="product-image">
                            @else
                                <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=400"
                                     alt="{{ $produit->nom }}"
                                     class="product-image">
                            @endif

                            <!-- Overlay actions -->
                            <div class="product-overlay">
                                <button class="product-action" onclick="addToCart({{ $produit->id }})" title="Ajouter au panier">
                                    <i class="fas fa-shopping-bag"></i>
                                </button>
                                <button class="product-action" onclick="addToWishlist({{ $produit->id }})" title="Ajouter aux favoris">
                                    <i class="fas fa-heart"></i>
                                </button>
                                <button class="product-action" onclick="quickView({{ $produit->id }})" title="Aperçu rapide">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Informations -->
                        <div class="product-info">
                            <div class="product-category">{{ $produit->categorie->nom ?? 'Accessoire' }}</div>
                            <a href="{{ route('produit.show', $produit->slug) }}" class="product-name">
                                {{ $produit->nom }}
                            </a>

                            <!-- Note -->
                            <div class="product-rating">
                                <div class="stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= round($produit->note_moyenne ?? 4.5))
                                            <i class="fas fa-star"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="reviews-count">({{ rand(5, 50) }})</span>
                            </div>

                            <!-- Prix -->
                            <div class="product-price">
                                <span class="current-price">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                                @if($produit->prix_comparaison && $produit->prix_comparaison > $produit->prix)
                                    <span class="old-price">{{ number_format($produit->prix_comparaison, 0, ',', ' ') }} FCFA</span>
                                @endif
                            </div>

                            <!-- Stock -->
                            <div class="product-stock">
                                @if($produit->stock > 10)
                                    <span class="stock-indicator stock-high"></span>
                                    <span>En stock ({{ $produit->stock }})</span>
                                @elseif($produit->stock > 0)
                                    <span class="stock-indicator stock-medium"></span>
                                    <span>Plus que {{ $produit->stock }} en stock</span>
                                @else
                                    <span class="stock-indicator stock-low"></span>
                                    <span>Rupture de stock</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

    <!-- Pagination stylisée (à mettre ici) -->
    @if($produits->hasPages())
    <div class="pagination-wrapper">
        <div class="pagination-info">
            Affichage <strong>{{ $produits->firstItem() }}</strong> à <strong>{{ $produits->lastItem() }}</strong>
            sur <strong>{{ $produits->total() }}</strong> produits
        </div>

        <ul class="pagination">
            {{-- Previous --}}
            @if ($produits->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $produits->previousPageUrl() }}">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pages --}}
            @for ($i = 1; $i <= $produits->lastPage(); $i++)
                @if ($i == $produits->currentPage())
                    <li class="page-item active">
                        <span class="page-link">{{ $i }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $produits->url($i) }}">{{ $i }}</a>
                    </li>
                @endif
            @endfor

            {{-- Next --}}
            @if ($produits->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $produits->nextPageUrl() }}">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link"><i class="fas fa-chevron-right"></i></span>
                </li>
            @endif
        </ul>
    </div>
    @endif

            @else
                <!-- Empty state -->
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <h3>Aucun produit trouvé</h3>
                    <p>Essayez de modifier vos filtres ou consultez nos suggestions</p>
                    <a href="{{ route('boutique') }}" class="btn btn-primary px-5 py-3"
                       style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 50px;">
                        Voir tous les produits
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Quick View Modal -->
<div class="modal fade quick-view-modal" id="quickViewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="quickViewContent">
                <!-- Contenu chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // ========================================
    // FILTRES
    // ========================================
    function toggleFilters() {
        const content = document.getElementById('filterContent');
        const toggle = document.getElementById('filterToggle');

        if (content.style.display === 'none' || !content.style.display) {
            content.style.display = 'block';
            toggle.classList.remove('rotated');
        } else {
            content.style.display = 'none';
            toggle.classList.add('rotated');
        }
    }

    function toggleSection(section) {
        const content = document.getElementById(section + 'Section');
        const toggle = document.getElementById(section + 'Toggle');

        if (content) {
            content.classList.toggle('collapsed');
            toggle.classList.toggle('rotated');
        }
    }

    // Prix inputs
    document.querySelectorAll('.price-input').forEach(input => {
        input.addEventListener('change', function() {
            document.getElementById('filter-form').submit();
        });
    });

    // ========================================
    // TRI
    // ========================================
    document.getElementById('sortSelect')?.addEventListener('change', function() {
        const url = this.value;

        const controls = document.querySelector('.shop-controls');
        if (controls) {
            controls.style.opacity = '0.5';
            controls.style.transform = 'scale(0.98)';
        }

        setTimeout(() => {
            window.location.href = url;
        }, 300);
    });

    // ========================================
    // CHANGER NOMBRE PAR PAGE
    // ========================================
    function changePerPage(perPage) {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', perPage);
        url.searchParams.set('page', '1');
        window.location.href = url.toString();
    }

    // ========================================
    // SUPPRIMER UN FILTRE
    // ========================================
    function removeFilter(...filters) {
        const url = new URL(window.location.href);
        filters.forEach(filter => url.searchParams.delete(filter));
        window.location.href = url.toString();
    }

    // ========================================
    // VUE GRILLE/LISTE
    // ========================================
    function setView(view) {
        const grid = document.getElementById('productsGrid');
        const gridBtn = document.querySelector('.grid-view');
        const listBtn = document.querySelector('.list-view');

        if (grid) {
            if (view === 'grid') {
                grid.classList.remove('list-view');
                gridBtn?.classList.add('active');
                listBtn?.classList.remove('active');
                localStorage.setItem('productView', 'grid');
            } else {
                grid.classList.add('list-view');
                listBtn?.classList.add('active');
                gridBtn?.classList.remove('active');
                localStorage.setItem('productView', 'list');
            }
        }
    }

    // ========================================
    // ACTIONS PRODUIT
    // ========================================
    function addToCart(productId) {
    @auth
        // Montrer un indicateur de chargement
        const btn = event.currentTarget;
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        btn.disabled = true;

        fetch('/panier/ajouter/' + productId, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ quantite: 1 })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur réseau');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // ✅ Succès - Afficher notification de succès
                showNotification('✅ Produit ajouté au panier', 'success');
                updateCartCount(data.count);
            } else {
                // ❌ Erreur - Afficher le message d'erreur
                showNotification(data.message || '❌ Erreur lors de l\'ajout', 'danger');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            // ❌ En cas d'erreur, on affiche une notification générique
            showNotification('❌ Erreur lors de l\'ajout au panier', 'danger');
        })
        .finally(() => {
            // Restaurer le bouton
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        });
    @else
        window.location.href = '{{ route("login") }}';
    @endauth
}

    function addToWishlist(productId) {
        @auth
            fetch('/compte/favoris/ajouter/' + productId, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Produit ajouté aux favoris', 'success');
                }
            })
            .catch(() => {
                showNotification('Erreur lors de l\'ajout', 'danger');
            });
        @else
            window.location.href = '{{ route("login") }}';
        @endauth
    }

    function quickView(productId) {
        fetch('/produit/quick-view/' + productId)
            .then(response => response.text())
            .then(html => {
                document.getElementById('quickViewContent').innerHTML = html;
                new bootstrap.Modal(document.getElementById('quickViewModal')).show();
            });
    }

    // ========================================
    // NOTIFICATIONS
    // ========================================
    function showNotification(message, type) {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} position-fixed top-0 end-0 m-3`;
        toast.style.zIndex = '9999';
        toast.style.minWidth = '250px';
        toast.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
        toast.style.borderRadius = '10px';
        toast.style.padding = '15px 20px';
        toast.style.animation = 'fadeIn 0.3s';
        toast.innerHTML = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'fadeOut 0.3s';
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 300);
        }, 3000);
    }

    function updateCartCount(count) {
        const badge = document.querySelector('.cart-badge');
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'flex' : 'none';
        }
    }

    // ========================================
    // INITIALISATION
    // ========================================
    document.addEventListener('DOMContentLoaded', function() {
        // Ouvrir toutes les sections par défaut
        document.querySelectorAll('.filter-options').forEach(section => {
            section.classList.remove('collapsed');
        });

        // Restaurer la vue préférée
        const savedView = localStorage.getItem('productView');
        if (savedView === 'list') {
            setView('list');
        }

        // Animation du compteur
        const counter = document.querySelector('.count-number');
        if (counter) {
            const target = parseInt(counter.textContent);
            if (!isNaN(target) && target > 0) {
                let current = 0;
                const increment = Math.ceil(target / 50);

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        counter.textContent = target;
                        clearInterval(timer);
                    } else {
                        counter.textContent = current;
                    }
                }, 20);
            }
        }
    });

    // Styles pour les animations
    const style = document.createElement('style');
    style.innerHTML = `
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeOut {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(-20px); }
        }
    `;
    document.head.appendChild(style);
</script>
@endpush
