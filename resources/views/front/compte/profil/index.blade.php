@extends('front.layouts.client')

@section('title', 'Mon profil - Girly\'s Accessory')

@push('styles')
<style>
    /* ========================================
       VARIABLES ET ANIMATIONS
    ======================================== */
    :root {
        --transition-smooth: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    @keyframes shimmer {
        0% { background-position: -1000px 0; }
        100% { background-position: 1000px 0; }
    }

    /* ========================================
       EN-TÊTE
    ======================================== */
    .profile-header {
        background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);
        border-radius: 50px;
        padding: 60px;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(255,107,157,0.15);
    }

    .profile-header::before {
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

    .profile-header-content {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .profile-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--dark);
        margin: 0;
    }

    .profile-title span {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .profile-welcome {
        display: flex;
        align-items: center;
        gap: 10px;
        background: white;
        padding: 15px 30px;
        border-radius: 60px;
        box-shadow: 0 10px 20px rgba(255,107,157,0.1);
    }

    .profile-welcome i {
        font-size: 1.5rem;
        color: var(--rose);
    }

    .profile-welcome span {
        font-size: 1.1rem;
        font-weight: 500;
    }

    .profile-welcome strong {
        color: var(--rose);
        font-weight: 700;
    }

    /* ========================================
       CARTE DE PROFIL
    ======================================== */
    .profile-card {
        background: white;
        border-radius: 40px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
        transition: var(--transition-smooth);
        height: 100%;
    }

    .profile-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 60px rgba(255,107,157,0.2);
    }

    /* Avatar */
    .avatar-container {
        position: relative;
        display: inline-block;
        margin-bottom: 20px;
    }

    .avatar-wrapper {
        position: relative;
        width: 180px;
        height: 180px;
        margin: 0 auto;
        border-radius: 50%;
        overflow: hidden;
        border: 5px solid white;
        box-shadow: 0 20px 40px rgba(255,107,157,0.3);
        transition: var(--transition-smooth);
    }

    .avatar-wrapper:hover {
        transform: scale(1.05);
    }

    .avatar-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .avatar-wrapper:hover .avatar-image {
        transform: scale(1.1);
    }

    .avatar-placeholder {
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 4rem;
        font-weight: 700;
        margin: 0 auto;
        box-shadow: 0 20px 40px rgba(255,107,157,0.3);
        transition: var(--transition-smooth);
    }

    .avatar-placeholder:hover {
        transform: scale(1.05);
        box-shadow: 0 30px 60px rgba(255,107,157,0.4);
    }

    .avatar-badge {
        position: absolute;
        bottom: 10px;
        right: 10px;
        width: 45px;
        height: 45px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--rose);
        font-size: 1.2rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border: 3px solid white;
        transition: var(--transition-smooth);
        cursor: pointer;
    }

    .avatar-badge:hover {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        transform: scale(1.1);
    }

    /* Informations de base */
    .profile-name {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark);
        margin: 15px 0 5px;
    }

    .profile-email {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #f8f9fa;
        padding: 8px 20px;
        border-radius: 50px;
        color: #666;
        font-size: 1rem;
        margin-bottom: 20px;
        border: 1px solid #ffe9e9;
    }

    .profile-email i {
        color: var(--rose);
    }

    /* Statistiques */
    .profile-stats {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin: 25px 0;
        flex-wrap: wrap;
    }

    .stat-item {
        flex: 1;
        min-width: 80px;
        background: #f8f9fa;
        border-radius: 30px;
        padding: 15px 10px;
        text-align: center;
        border: 1px solid #ffe9e9;
        transition: var(--transition-smooth);
    }

    .stat-item:hover {
        transform: translateY(-5px);
        background: linear-gradient(135deg, #fff5f5, #ffe9e9);
        border-color: transparent;
    }

    .stat-number {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--rose);
        line-height: 1;
        margin-bottom: 5px;
    }

    .stat-label {
        color: #666;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* ========================================
       CARTE D'INFORMATIONS
    ======================================== */
    .info-card {
        background: white;
        border-radius: 40px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
        transition: var(--transition-smooth);
        height: 100%;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(255,107,157,0.15);
    }

    .info-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #ffe9e9;
    }

    .info-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .info-title i {
        color: var(--rose);
        font-size: 1.8rem;
    }

    .info-edit {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition-smooth);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
        cursor: pointer;
    }

    .info-edit:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(255,107,157,0.3);
    }

    /* Grille d'informations */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }

    .info-item {
        padding: 20px;
        background: #f8f9fa;
        border-radius: 30px;
        border: 1px solid #ffe9e9;
        transition: var(--transition-smooth);
    }

    .info-item:hover {
        background: linear-gradient(135deg, #fff5f5, #ffe9e9);
        transform: translateX(5px);
    }

    .info-label {
        font-size: 0.85rem;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-value i {
        color: var(--rose);
        font-size: 1.1rem;
    }

    .info-value.empty {
        color: #999;
        font-style: italic;
    }

    /* Badge */
    .member-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 500;
        margin-top: 20px;
    }

    .member-badge i {
        font-size: 1.1rem;
    }

    /* ========================================
       ACTIVITÉ RÉCENTE
    ======================================== */
    .activity-section {
        margin-top: 40px;
        background: white;
        border-radius: 40px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }

    .activity-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .activity-title i {
        color: var(--rose);
    }

    .activity-timeline {
        position: relative;
        padding-left: 40px;
    }

    .activity-timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, var(--rose), var(--mauve));
        border-radius: 2px;
    }

    .activity-item {
        position: relative;
        margin-bottom: 25px;
        padding: 15px 20px;
        background: #f8f9fa;
        border-radius: 20px;
        transition: var(--transition-smooth);
        border: 1px solid #ffe9e9;
    }

    .activity-item:hover {
        transform: translateX(10px);
        background: linear-gradient(135deg, #fff5f5, #ffe9e9);
        border-color: transparent;
    }

    .activity-item::before {
        content: '';
        position: absolute;
        left: -30px;
        top: 20px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--rose);
        border: 2px solid white;
        box-shadow: 0 0 0 3px rgba(255,107,157,0.3);
    }

    .activity-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 5px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .activity-type {
        font-weight: 600;
        color: var(--dark);
    }

    .activity-date {
        color: #999;
        font-size: 0.85rem;
    }

    .activity-description {
        color: #666;
        font-size: 0.95rem;
        margin-bottom: 5px;
    }

    .activity-link {
        color: var(--rose);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: gap 0.3s;
    }

    .activity-link:hover {
        gap: 8px;
    }

    /* ========================================
       RESPONSIVE
    ======================================== */
    @media (max-width: 992px) {
        .info-grid {
            grid-template-columns: 1fr;
        }

        .profile-header {
            padding: 40px 30px;
        }

        .profile-title {
            font-size: 2rem;
        }
    }

    @media (max-width: 768px) {
        .profile-header-content {
            flex-direction: column;
            text-align: center;
        }

        .profile-welcome {
            width: 100%;
            justify-content: center;
        }

        .info-header {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }

        .info-edit {
            width: 100%;
            justify-content: center;
        }

        .activity-timeline {
            padding-left: 30px;
        }

        .activity-item::before {
            left: -24px;
        }
    }
</style>
@endpush

@section('client-content')
<!-- En-tête -->
<div class="profile-header" data-aos="fade-down">
    <div class="profile-header-content">
        <h1 class="profile-title">
            Mon <span>profil</span>
        </h1>
        <div class="profile-welcome">
            <i class="fas fa-hand-sparkles"></i>
            <span>Bonjour, <strong>{{ $user->prenom }}</strong> !</span>
        </div>
    </div>
</div>

<div class="row g-4">
   <!-- Colonne gauche - Avatar et stats -->
<div class="col-lg-4">
    <div class="profile-card" data-aos="fade-right">
        <div class="text-center">
            <!-- Avatar avec effet -->
            <div class="avatar-container">
                <div class="avatar-wrapper">
                    @php
                        $initiales = substr($user->prenom ?? 'C', 0, 1) . substr($user->nom ?? 'L', 0, 1);
                    @endphp
                    
                    @if($user->photo)
                        <img src="{{ asset('storage/'.$user->photo) }}" 
                             alt="{{ $user->prenom }}" 
                             class="avatar-image">
                    @else
                        <div class="avatar-placeholder">
                            {{ $initiales }}
                        </div>
                    @endif
                </div>
                <a href="{{ route('client.profil.edit') }}" class="avatar-badge" title="Modifier la photo">
                    <i class="fas fa-camera"></i>
                </a>
            </div>

            <!-- Nom et email -->
            <h2 class="profile-name">{{ $user->prenom }} {{ $user->nom }}</h2>
            <div class="profile-email">
                <i class="fas fa-envelope"></i>
                {{ $user->email }}
            </div>

            <!-- Badge membre -->
            <div class="member-badge">
                <i class="fas fa-crown"></i>
                Membre depuis {{ $user->created_at->format('M Y') }}
            </div>

            <!-- Statistiques -->
            <div class="profile-stats">
                <div class="stat-item">
                    <div class="stat-number">{{ $user->commandes->count() }}</div>
                    <div class="stat-label">Commandes</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $user->favoris->count() }}</div>
                    <div class="stat-label">Favoris</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $user->avis->count() }}</div>
                    <div class="stat-label">Avis</div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Colonne droite - Informations détaillées -->
    <div class="col-lg-8">
        <div class="info-card" data-aos="fade-left">
            <div class="info-header">
                <div class="info-title">
                    <i class="fas fa-user-circle"></i>
                    Informations personnelles
                </div>
                <a href="{{ route('client.profil.edit') }}" class="info-edit">
                    <i class="fas fa-edit"></i>
                    Modifier le profil
                </a>
            </div>

            <div class="info-grid">
                <!-- Prénom -->
                <div class="info-item">
                    <div class="info-label">Prénom</div>
                    <div class="info-value">
                        <i class="fas fa-user"></i>
                        {{ $user->prenom }}
                    </div>
                </div>

                <!-- Nom -->
                <div class="info-item">
                    <div class="info-label">Nom</div>
                    <div class="info-value">
                        <i class="fas fa-user"></i>
                        {{ $user->nom }}
                    </div>
                </div>

                <!-- Email -->
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value">
                        <i class="fas fa-envelope"></i>
                        {{ $user->email }}
                    </div>
                </div>

                <!-- Téléphone -->
                <div class="info-item">
                    <div class="info-label">Téléphone</div>
                    <div class="info-value">
                        <i class="fas fa-phone"></i>
                        @if($user->telephone)
                            {{ $user->telephone }}
                        @else
                            <span class="empty">Non renseigné</span>
                        @endif
                    </div>
                </div>

                <!-- Sexe -->
                <div class="info-item">
                    <div class="info-label">Sexe</div>
                    <div class="info-value">
                        <i class="fas fa-venus-mars"></i>
                        @if($user->sexe)
                            {{ ucfirst($user->sexe) }}
                        @else
                            <span class="empty">Non précisé</span>
                        @endif
                    </div>
                </div>

                <!-- Date d'inscription -->
                <div class="info-item">
                    <div class="info-label">Membre depuis</div>
                    <div class="info-value">
                        <i class="fas fa-calendar-alt"></i>
                        {{ $user->created_at->format('d F Y') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Activité récente -->
        @if($user->commandes->count() > 0 || $user->avis->count() > 0)
        <div class="activity-section" data-aos="fade-up" data-aos-delay="100">
            <h3 class="activity-title">
                <i class="fas fa-history"></i>
                Activité récente
            </h3>

            <div class="activity-timeline">
                <!-- Dernières commandes -->
                @foreach($user->commandes->take(2) as $commande)
                <div class="activity-item">
                    <div class="activity-header">
                        <span class="activity-type">
                            <i class="fas fa-shopping-bag me-2" style="color: var(--rose);"></i>
                            Commande #{{ $commande->numero_commande }}
                        </span>
                        <span class="activity-date">{{ $commande->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="activity-description">
                        {{ $commande->articles->count() }} article(s) - 
                        Total: {{ number_format($commande->total, 0, ',', ' ') }} FCFA
                    </div>
                    <a href="{{ route('client.commandes.show', $commande->id) }}" class="activity-link">
                        Voir les détails <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                @endforeach

                <!-- Derniers avis -->
                @foreach($user->avis->take(2) as $avi)
                <div class="activity-item">
                    <div class="activity-header">
                        <span class="activity-type">
                            <i class="fas fa-star me-2" style="color: #ffc107;"></i>
                            Avis sur "{{ Str::limit($avi->produit->nom, 30) }}"
                        </span>
                        <span class="activity-date">{{ $avi->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="activity-description">
                        Note: {{ $avi->note }}/5 - {{ Str::limit($avi->commentaire, 50) }}
                    </div>
                    <a href="{{ route('produit.show', $avi->produit->slug) }}" class="activity-link">
                        Voir le produit <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Quick actions (optionnel) -->
<div class="row g-4 mt-2">
    <div class="col-md-4">
        <a href="{{ route('client.commandes.index') }}" class="text-decoration-none">
            <div class="info-card text-center p-4" style="cursor: pointer;">
                <i class="fas fa-box fa-3x mb-3" style="color: var(--rose);"></i>
                <h5>Mes commandes</h5>
                <p class="text-muted small">Suivez vos commandes</p>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('client.favoris.index') }}" class="text-decoration-none">
            <div class="info-card text-center p-4" style="cursor: pointer;">
                <i class="fas fa-heart fa-3x mb-3" style="color: #ff6b6b;"></i>
                <h5>Mes favoris</h5>
                <p class="text-muted small">Gérez vos coups de cœur</p>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('client.adresses.index') }}" class="text-decoration-none">
            <div class="info-card text-center p-4" style="cursor: pointer;">
                <i class="fas fa-map-marker-alt fa-3x mb-3" style="color: var(--mauve);"></i>
                <h5>Mes adresses</h5>
                <p class="text-muted small">Gérez vos adresses</p>
            </div>
        </a>
    </div>
</div>
@endsection