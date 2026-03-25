@extends('front.layouts.front')

@section('title', $article->titre . ' - Girly\'s Accessory')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    /* Réutilise les variables et animations de la page index */
    :root {
        --rose: #ff6b9d;
        --mauve: #c06c9d;
        --dark: #2d1e2f;
        --gradient-primary: linear-gradient(135deg, #ff6b9d, #c06c9d);
        --gradient-light: linear-gradient(135deg, #fff5f5, #ffe9e9);
        --shadow-lg: 0 20px 40px rgba(255,107,157,0.2);
        --transition-smooth: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    /* Hero article */
    .article-hero {
        background: var(--gradient-light);
        border-radius: 60px;
        padding: 80px 60px;
        margin-bottom: 50px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }

    .article-hero::before {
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

    .article-title {
        font-size: 3.5rem;
        font-weight: 800;
        color: var(--dark);
        line-height: 1.2;
        margin-bottom: 20px;
        position: relative;
        z-index: 2;
    }

    .article-meta {
        display: flex;
        align-items: center;
        gap: 30px;
        color: #666;
        font-size: 1.1rem;
        position: relative;
        z-index: 2;
        flex-wrap: wrap;
    }

    .article-meta i {
        color: var(--rose);
        margin-right: 8px;
    }

    .article-image {
        border-radius: 40px;
        box-shadow: 0 30px 60px rgba(255,107,157,0.2);
        margin-bottom: 40px;
        max-height: 500px;
        width: 100%;
        object-fit: cover;
    }

    .article-content {
        font-size: 1.15rem;
        line-height: 1.8;
        color: #444;
    }

    .article-content p {
        margin-bottom: 1.5rem;
    }

    .article-content h2,
    .article-content h3 {
        color: var(--dark);
        margin: 2rem 0 1rem;
    }

    .article-content img {
        max-width: 100%;
        border-radius: 30px;
        margin: 2rem 0;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .share-section {
        background: white;
        border-radius: 40px;
        padding: 30px;
        margin: 50px 0;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }

    .share-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        color: var(--dark);
    }

    .social-share {
        display: flex;
        gap: 15px;
        justify-content: center;
    }

    .social-share a {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition-smooth);
        border: 2px solid #ffe9e9;
        color: var(--dark);
    }

    .social-share a:hover {
        transform: translateY(-5px);
        border-color: var(--rose);
        color: var(--rose);
    }

    .navigation-links {
        display: flex;
        justify-content: space-between;
        margin-top: 40px;
    }

    .nav-link {
        padding: 12px 25px;
        border-radius: 50px;
        background: white;
        border: 2px solid #ffe9e9;
        color: var(--dark);
        text-decoration: none;
        transition: var(--transition-smooth);
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .nav-link:hover {
        background: var(--gradient-primary);
        border-color: transparent;
        color: white;
        transform: translateX(-5px);
    }

    .nav-link.next:hover {
        transform: translateX(5px);
    }

    /* Suggestions */
    .suggestions-section {
        margin-top: 60px;
        padding-top: 40px;
        border-top: 2px solid #ffe9e9;
    }

    .suggestion-card {
        background: white;
        border-radius: 25px;
        overflow: hidden;
        transition: var(--transition-smooth);
        box-shadow: 0 10px 20px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
        height: 100%;
    }

    .suggestion-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(255,107,157,0.2);
    }

    .suggestion-image {
        height: 180px;
        overflow: hidden;
    }

    .suggestion-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s;
    }

    .suggestion-card:hover .suggestion-image img {
        transform: scale(1.1);
    }

    .suggestion-content {
        padding: 20px;
    }

    .suggestion-title {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 10px;
        color: var(--dark);
    }

    .suggestion-title a {
        color: inherit;
        text-decoration: none;
    }

    .suggestion-title a:hover {
        color: var(--rose);
    }

    .suggestion-link {
        color: var(--rose);
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: gap 0.3s;
    }

    .suggestion-link:hover {
        gap: 10px;
    }

    @media (max-width: 768px) {
        .article-hero {
            padding: 50px 30px;
        }
        .article-title {
            font-size: 2.5rem;
        }
        .article-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <!-- Fil d'Ariane -->
    <nav aria-label="breadcrumb" class="mb-4" data-aos="fade-down">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item">
                <a href="{{ route('accueil') }}" style="color: var(--rose); text-decoration: none;">
                    <i class="fas fa-home me-1"></i>Accueil
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('blog.index') }}" style="color: var(--rose); text-decoration: none;">
                    Blog
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($article->titre, 40) }}</li>
        </ol>
    </nav>

    <!-- Hero -->
    <div class="article-hero" data-aos="fade-up">
        <h1 class="article-title">{{ $article->titre }}</h1>
        <div class="article-meta">
            <span><i class="far fa-calendar-alt"></i> {{ $article->created_at->format('d F Y') }}</span>
            <span><i class="far fa-clock"></i> {{ ceil(str_word_count(strip_tags($article->contenu)) / 200) }} min de lecture</span>
        </div>
    </div>

    <!-- Image principale -->
    @if($article->image)
    <div class="text-center" data-aos="zoom-in">
        <img src="{{ asset('storage/'.$article->image) }}" alt="{{ $article->titre }}" class="article-image img-fluid">
    </div>
    @endif

    <!-- Contenu -->
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="article-content" data-aos="fade-up">
                {!! nl2br(e($article->contenu)) !!}
            </div>

            <!-- Partage -->
            <div class="share-section" data-aos="fade-up">
                <h3 class="share-title text-center">Partager cet article</h3>
                <div class="social-share">
                    <a href="#" onclick="window.open('https://www.facebook.com/sharer/sharer.php?u='+encodeURIComponent(window.location.href), '_blank')" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" onclick="window.open('https://twitter.com/intent/tweet?url='+encodeURIComponent(window.location.href)+'&text={{ urlencode($article->titre) }}', '_blank')" title="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" onclick="window.open('https://pinterest.com/pin/create/button/?url='+encodeURIComponent(window.location.href)+'&description={{ urlencode($article->titre) }}', '_blank')" title="Pinterest">
                        <i class="fab fa-pinterest-p"></i>
                    </a>
                    <a href="#" onclick="window.open('https://wa.me/?text='+encodeURIComponent('{{ $article->titre }}'+' '+window.location.href), '_blank')" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <!-- Navigation -->
            <div class="navigation-links">
                @php
                    $previous = \App\Models\ArticleBlog::where('est_publie', true)
                        ->where('created_at', '<', $article->created_at)
                        ->orderBy('created_at', 'desc')
                        ->first();
                    $next = \App\Models\ArticleBlog::where('est_publie', true)
                        ->where('created_at', '>', $article->created_at)
                        ->orderBy('created_at', 'asc')
                        ->first();
                @endphp
                @if($previous)
                <a href="{{ route('blog.show', $previous->slug) }}" class="nav-link">
                    <i class="fas fa-arrow-left"></i> Article précédent
                </a>
                @endif
                @if($next)
                <a href="{{ route('blog.show', $next->slug) }}" class="nav-link next ms-auto">
                    Article suivant <i class="fas fa-arrow-right"></i>
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Suggestions -->
    @if(isset($suggestions) && $suggestions->count() > 0)
    <div class="suggestions-section">
        <h2 class="h3 mb-4" style="color: var(--dark);">Vous aimerez aussi</h2>
        <div class="row g-4">
            @foreach($suggestions as $suggestion)
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                <div class="suggestion-card">
                    <div class="suggestion-image">
                        @if($suggestion->image)
                            <img src="{{ asset('storage/'.$suggestion->image) }}" alt="{{ $suggestion->titre }}">
                        @else
                            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=300" alt="Blog">
                        @endif
                    </div>
                    <div class="suggestion-content">
                        <h3 class="suggestion-title">
                            <a href="{{ route('blog.show', $suggestion->slug) }}">{{ $suggestion->titre }}</a>
                        </h3>
                        <a href="{{ route('blog.show', $suggestion->slug) }}" class="suggestion-link">
                            Lire <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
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
