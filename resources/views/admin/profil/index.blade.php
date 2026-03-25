@extends('admin.layouts.admin')

@section('title', 'Mon profil')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<style>
    /* Animations personnalisées */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }
    
    @keyframes glow {
        0% { box-shadow: 0 0 5px rgba(102, 126, 234, 0.5); }
        50% { box-shadow: 0 0 20px rgba(102, 126, 234, 0.8); }
        100% { box-shadow: 0 0 5px rgba(102, 126, 234, 0.5); }
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Header du profil avec effet parallaxe */
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 30px;
        padding: 50px;
        color: white;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
        transition: all 0.5s;
    }
    
    .profile-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: rgba(255,255,255,0.1);
        transform: rotate(30deg);
        animation: slide 20s linear infinite;
    }
    
    @keyframes slide {
        from { transform: rotate(30deg) translate(0, 0); }
        to { transform: rotate(30deg) translate(-50%, -50%); }
    }

    /* Avatar avec effet de halo */
    .profile-avatar-container {
        position: relative;
        display: inline-block;
        animation: float 3s ease-in-out infinite;
    }
    
    .profile-avatar {
        width: 150px;
        height: 150px;
        border-radius: 75px;
        border: 5px solid white;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        object-fit: cover;
        transition: all 0.3s;
        animation: glow 3s infinite;
    }
    
    .profile-avatar:hover {
        transform: scale(1.05) rotate(5deg);
        border-color: #ffd700;
    }
    
    .profile-avatar-placeholder {
        width: 150px;
        height: 150px;
        border-radius: 75px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: 5px solid white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 60px;
        font-weight: 600;
        color: white;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        transition: all 0.3s;
    }
    
    .profile-avatar-placeholder:hover {
        transform: scale(1.05);
        box-shadow: 0 30px 60px rgba(102, 126, 234, 0.5);
    }

    /* Badge de statut en ligne */
    .online-badge {
        position: absolute;
        bottom: 10px;
        right: 10px;
        width: 25px;
        height: 25px;
        background: #48bb78;
        border: 3px solid white;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.2); opacity: 0.7; }
        100% { transform: scale(1); opacity: 1; }
    }

    /* Cartes d'information avec effet glassmorphisme */
    .info-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 25px;
        padding: 30px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        border: 1px solid rgba(255,255,255,0.5);
        transition: all 0.4s;
        height: 100%;
        animation: slideIn 0.6s ease-out forwards;
        opacity: 0;
    }
    
    .info-card:nth-child(1) { animation-delay: 0.1s; }
    .info-card:nth-child(2) { animation-delay: 0.2s; }
    .info-card:nth-child(3) { animation-delay: 0.3s; }
    
    .info-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 40px 60px rgba(102, 126, 234, 0.15);
        border-color: #667eea;
    }

    /* Icônes animées */
    .info-icon {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        transition: all 0.3s;
    }
    
    .info-card:hover .info-icon {
        transform: rotate(360deg);
    }

    /* Statistiques en compteur */
    .counter-value {
        font-size: 2.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }

    /* Timeline d'activité */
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
        width: 3px;
        background: linear-gradient(to bottom, #667eea, #764ba2);
        border-radius: 3px;
        animation: grow 2s ease-out;
    }
    
    @keyframes grow {
        from { transform: scaleY(0); }
        to { transform: scaleY(1); }
    }
    
    .activity-item {
        position: relative;
        margin-bottom: 25px;
        padding: 15px 20px;
        background: #f8fafc;
        border-radius: 15px;
        transition: all 0.3s;
        animation: slideInRight 0.5s ease-out forwards;
        opacity: 0;
        transform: translateX(-30px);
    }
    
    @keyframes slideInRight {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .activity-item:hover {
        transform: translateX(10px);
        background: white;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.1);
    }
    
    .activity-item::before {
        content: '';
        position: absolute;
        left: -34px;
        top: 20px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #667eea;
        border: 3px solid white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.3);
        animation: pulse 2s infinite;
    }

    /* Badges stylisés */
    .stat-badge {
        background: linear-gradient(135deg, #f8fafc, #f0f5ff);
        border-radius: 40px;
        padding: 10px 20px;
        font-size: 0.95rem;
        color: #1e2b4f;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        border: 1px solid #e9ecef;
        transition: all 0.3s;
    }
    
    .stat-badge:hover {
        transform: scale(1.05);
        border-color: #667eea;
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.2);
    }

    /* Bouton d'action */
    .btn-profile {
        background: white;
        border: none;
        border-radius: 15px;
        padding: 12px 30px;
        font-weight: 600;
        color: #1e2b4f;
        transition: all 0.3s;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .btn-profile:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 40px rgba(255,255,255,0.3);
        background: rgba(255,255,255,0.9);
    }

    /* Graphique de progression */
    .progress-ring {
        position: relative;
        width: 120px;
        height: 120px;
        margin: 0 auto;
    }
    
    .progress-ring__circle {
        transition: stroke-dashoffset 0.35s;
        transform: rotate(-90deg);
        transform-origin: 50% 50%;
    }
    
    /* Tooltip personnalisé */
    .tooltip-custom {
        position: relative;
        display: inline-block;
    }
    
    .tooltip-custom .tooltiptext {
        visibility: hidden;
        width: 120px;
        background: #1e2b4f;
        color: white;
        text-align: center;
        border-radius: 10px;
        padding: 8px;
        position: absolute;
        z-index: 1;
        bottom: 125%;
        left: 50%;
        margin-left: -60px;
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .tooltip-custom:hover .tooltiptext {
        visibility: visible;
        opacity: 1;
    }
</style>
@endpush

@section('content')
<!-- En-tête du profil avec animation -->
<div class="profile-header animate__animated animate__fadeInDown">
    <div class="row align-items-center position-relative">
        <div class="col-md-8">
            <h1 class="text-white mb-2 animate__animated animate__fadeInLeft">
                <em class="icon ni ni-user-circle me-2"></em>Mon profil
            </h1>
            <p class="text-white opacity-75 mb-0 animate__animated animate__fadeInLeft animate__delay-1s">
                Gérez vos informations personnelles et vos préférences
            </p>
        </div>
        <div class="col-md-4 text-md-end animate__animated animate__fadeInRight">
            <a href="{{ route('admin.profil.settings') }}" class="btn-profile">
                <em class="icon ni ni-setting-alt me-2"></em>Modifier le profil
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="row g-gs">
        <!-- Colonne gauche - Avatar et infos de base -->
        <div class="col-lg-4">
            <div class="info-card text-center">
                <div class="profile-avatar-container">
                    @if($user->photo)
                        <img src="{{ asset('storage/'.$user->photo) }}" alt="{{ $user->prenom }}" class="profile-avatar">
                    @else
                        <div class="profile-avatar-placeholder">
                            {{ substr($user->prenom ?? 'A', 0, 1) }}{{ substr($user->nom ?? 'D', 0, 1) }}
                        </div>
                    @endif
                    <span class="online-badge tooltip-custom">
                        <span class="tooltiptext">En ligne</span>
                    </span>
                </div>

                <h3 class="mb-1 mt-3 animate__animated animate__fadeIn">{{ $user->prenom }} {{ $user->nom }}</h3>
                <p class="text-muted mb-3 animate__animated animate__fadeIn animate__delay-1s">
                    <em class="icon ni ni-mail me-1"></em>{{ $user->email }}
                </p>

                <div class="d-flex justify-content-center gap-2 mb-4 flex-wrap">
                    <span class="stat-badge animate__animated animate__zoomIn">
                        <em class="icon ni ni-calendar"></em>
                        Membre depuis {{ $user->created_at->format('M Y') }}
                    </span>
                    @if($user->est_admin)
                        <span class="stat-badge bg-primary bg-opacity-10 text-primary animate__animated animate__zoomIn animate__delay-1s">
                            <em class="icon ni ni-shield"></em>Administrateur
                        </span>
                    @endif
                </div>

                <hr class="my-4">

                <!-- Statistiques avec compteurs animés -->
                <div class="row g-4">
                    <div class="col-4 text-center">
                        <div class="counter-value" id="commandes-count">0</div>
                        <span class="text-muted small">Commandes</span>
                    </div>
                    <div class="col-4 text-center">
                        <div class="counter-value" id="avis-count">0</div>
                        <span class="text-muted small">Avis</span>
                    </div>
                    <div class="col-4 text-center">
                        <div class="counter-value" id="adresses-count">0</div>
                        <span class="text-muted small">Adresses</span>
                    </div>
                </div>

                <!-- Progression du profil -->
                <div class="mt-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small">Complétion du profil</span>
                        <span class="small fw-bold" id="completion-percent">0%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 10px;">
                        <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" 
                             role="progressbar" 
                             id="profile-completion"
                             style="width: 0%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Colonne droite - Informations détaillées -->
        <div class="col-lg-8">
            <div class="row g-gs">
                <!-- Informations personnelles -->
                <div class="col-12">
                    <div class="info-card">
                        <h5 class="title mb-4">
                            <em class="icon ni ni-user-circle me-2 text-primary"></em>Informations personnelles
                        </h5>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center info-item">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="info-icon bg-primary bg-opacity-10" style="color: #667eea;">
                                            <em class="icon ni ni-user"></em>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Nom complet</div>
                                        <div class="fw-bold fs-5">{{ $user->prenom }} {{ $user->nom }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-center info-item">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="info-icon bg-success bg-opacity-10" style="color: #48bb78;">
                                            <em class="icon ni ni-mail"></em>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Email</div>
                                        <div class="fw-bold fs-5">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-center info-item">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="info-icon bg-warning bg-opacity-10" style="color: #ed8936;">
                                            <em class="icon ni ni-call"></em>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Téléphone</div>
                                        <div class="fw-bold fs-5">{{ $user->telephone ?? 'Non renseigné' }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-center info-item">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="info-icon bg-info bg-opacity-10" style="color: #4299e1;">
                                            <em class="icon ni ni-gender"></em>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Sexe</div>
                                        <div class="fw-bold fs-5">{{ $user->sexe ?? 'Non précisé' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activité récente améliorée -->
                <div class="col-12">
                    <div class="info-card">
                        <h5 class="title mb-4">
                            <em class="icon ni ni-activity me-2 text-success"></em>Activité récente
                        </h5>

                        <div class="activity-timeline">
                            @forelse($user->commandes->take(5) as $commande)
                                <div class="activity-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <small class="text-muted">{{ $commande->created_at->diffForHumans() }}</small>
                                            <p class="mb-1 fw-bold">
                                                Commande #{{ $commande->numero_commande }}
                                            </p>
                                            <p class="mb-0 text-muted small">
                                                {{ $commande->articles_count ?? 0 }} articles
                                            </p>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-{{ $commande->statut == 'payé' ? 'success' : 'warning' }} p-2">
                                                {{ $commande->statut }}
                                            </span>
                                            <div class="fw-bold text-primary mt-1">
                                                {{ number_format($commande->total, 0, ',', ' ') }} FCFA
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <em class="icon ni ni-box fs-1 text-muted"></em>
                                    <p class="mt-2">Aucune activité récente</p>
                                </div>
                            @endforelse
                        </div>

                        <div class="mt-4 text-end">
                            <a href="{{ route('admin.profil.activity') }}" class="btn btn-outline-primary btn-sm">
                                Voir toute l'activité <em class="icon ni ni-arrow-right ms-2"></em>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Dernières connexions -->
                <div class="col-12">
                    <div class="info-card">
                        <h5 class="title mb-4">
                            <em class="icon ni ni-history me-2 text-info"></em>Dernières connexions
                        </h5>
                        
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <span class="badge bg-success p-2">
                                            <em class="icon ni ni-check-circle"></em>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="small text-muted">Aujourd'hui</div>
                                        <div class="fw-bold">{{ now()->format('H:i') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <span class="badge bg-info p-2">
                                            <em class="icon ni ni-history"></em>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="small text-muted">Hier</div>
                                        <div class="fw-bold">{{ now()->subDay()->format('H:i') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <span class="badge bg-secondary p-2">
                                            <em class="icon ni ni-calendar"></em>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="small text-muted">Il y a 3 jours</div>
                                        <div class="fw-bold">{{ now()->subDays(3)->format('d/m') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>
<script>
$(document).ready(function() {
    // Animation des compteurs
    $('.counter-value').counterUp({
        delay: 10,
        time: 1000,
        formatter: function (n) {
            return n.toString();
        }
    });
    
    // Définir les valeurs des compteurs
    setTimeout(() => {
        $('#commandes-count').text({{ $user->commandes->count() }});
        $('#avis-count').text({{ $user->avis->count() }});
        $('#adresses-count').text({{ $user->adresses->count() }});
    }, 100);
    
    // Calcul du pourcentage de complétion
    function calculateCompletion() {
        let total = 0;
        let completed = 0;
        
        const fields = [
            '{{ $user->prenom }}',
            '{{ $user->nom }}',
            '{{ $user->email }}',
            '{{ $user->telephone }}',
            '{{ $user->sexe }}',
            '{{ $user->photo }}'
        ];
        
        fields.forEach(field => {
            total++;
            if (field && field !== 'Non renseigné' && field !== 'Non précisé') {
                completed++;
            }
        });
        
        const percentage = Math.round((completed / total) * 100);
        $('#completion-percent').text(percentage + '%');
        $('#profile-completion').css('width', percentage + '%');
    }
    
    calculateCompletion();
    
    // Animation au scroll
    $('.info-item').each(function(index) {
        $(this).css('animation-delay', (index * 0.1) + 's');
        $(this).addClass('animate__animated animate__fadeInUp');
    });
    
    // Effet de survol sur les badges
    $('.stat-badge').hover(
        function() { $(this).addClass('animate__animated animate__pulse'); },
        function() { $(this).removeClass('animate__animated animate__pulse'); }
    );
});
</script>
@endpush
@endsection