@extends('front.layouts.front')

@section('title', 'À propos - Girly\'s Accessory')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    .hero-about {
        background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);
        padding: 80px 0;
        text-align: center;
    }
    .hero-about h1 {
        font-size: 3.5rem;
        font-weight: 800;
        color: var(--dark);
    }
    .hero-about h1 span {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .hero-about p {
        font-size: 1.2rem;
        color: #666;
        max-width: 700px;
        margin: 0 auto;
    }
    .feature-icon {
        width: 80px;
        height: 80px;
        background: var(--gradient-light);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        transition: all 0.3s;
    }
    .feature-icon:hover {
        transform: scale(1.1) rotate(5deg);
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
    }
    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        color: var(--rose);
        line-height: 1.2;
    }
    .stat-label {
        color: #666;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.9rem;
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero-about" data-aos="fade-down">
    <div class="container">
        <h1>À propos de <span>Girly's Accessory</span></h1>
        <p>Découvrez notre histoire, notre mission et nos valeurs</p>
    </div>
</section>

<div class="container py-5">
    <!-- Notre histoire -->
    <div class="row align-items-center mb-5">
        <div class="col-lg-6" data-aos="fade-right">
            <h2 class="display-5 fw-bold mb-4">Notre <span style="color: var(--rose);">histoire</span></h2>
            <p class="lead mb-4">Depuis 2025, Girly's Accessory crée des accessoires uniques pour des femmes uniques.</p>
            <p class="text-muted">Tout a commencé avec une passion pour la mode et le désir de proposer des accessoires de qualité à prix abordables. Aujourd'hui, nous sommes fiers de compter des milliers de clientes satisfaites à travers la Côte d'Ivoire.</p>
        </div>
        <!-- Remplacer le bloc de l'image par : -->
<div class="col-lg-6" data-aos="fade-left">
    @php
        // Chemin après storage:link (dossier public/storage/produits/)
        $imagePath = 'storage/produits/histoire.jpeg'; // Assurez-vous que le fichier existe à cet emplacement
    @endphp
    <img src="{{ asset($imagePath) }}" alt="Notre histoire" class="img-fluid rounded-4 shadow-lg">
</div>
    </div>


    <!-- Nos valeurs -->
    <div class="row g-4 py-5">
        <div class="col-md-4" data-aos="fade-up">
            <div class="text-center">
                <div class="feature-icon mx-auto mb-4">✨</div>
                <h3 class="h4 mb-3">Qualité</h3>
                <p class="text-muted">Des produits soigneusement sélectionnés pour leur qualité et leur durabilité.</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="text-center">
                <div class="feature-icon mx-auto mb-4">💖</div>
                <h3 class="h4 mb-3">Passion</h3>
                <p class="text-muted">Une équipe passionnée par la mode et le service client.</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="text-center">
                <div class="feature-icon mx-auto mb-4">🌍</div>
                <h3 class="h4 mb-3">Local</h3>
                <p class="text-muted">Fiers de contribuer à l'économie locale et à la création d'emplois.</p>
            </div>
        </div>
    </div>


    <!-- Chiffres clés -->
    <div class="row g-4 py-5">
        <div class="col-md-3 text-center" data-aos="zoom-in">
            <div class="stat-number">5000+</div>
            <div class="stat-label">Clientes satisfaites</div>
        </div>
        <div class="col-md-3 text-center" data-aos="zoom-in" data-aos-delay="100">
            <div class="stat-number">1000+</div>
            <div class="stat-label">Produits</div>
        </div>
        <div class="col-md-3 text-center" data-aos="zoom-in" data-aos-delay="200">
            <div class="stat-number">4.9</div>
            <div class="stat-label">Note moyenne</div>
        </div>
        <div class="col-md-3 text-center" data-aos="zoom-in" data-aos-delay="300">
            <div class="stat-number">24/7</div>
            <div class="stat-label">Support client</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
</script>
@endpush
