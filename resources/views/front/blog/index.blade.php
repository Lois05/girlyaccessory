@extends('front.layouts.front')

@section('title', 'Blog - Girly\'s Accessory')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    /* ========================================
       VARIABLES ET ANIMATIONS
    ======================================== */
    :root {
        --rose: #ff6b9d;
        --mauve: #c06c9d;
        --dark: #2d1e2f;
        --shadow-sm: 0 5px 15px rgba(255,107,157,0.1);
        --shadow-md: 0 10px 25px rgba(255,107,157,0.15);
        --shadow-lg: 0 20px 40px rgba(255,107,157,0.2);
        --gradient-primary: linear-gradient(135deg, #ff6b9d, #c06c9d);
        --gradient-light: linear-gradient(135deg, #fff5f5, #ffe9e9);
        --transition-smooth: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ========================================
       HERO SECTION
    ======================================== */
    .blog-hero {
        background: var(--gradient-light);
        border-radius: 60px;
        padding: 80px 60px;
        margin-bottom: 60px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }

    .blog-hero::before {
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

    .blog-hero-content {
        position: relative;
        z-index: 2;
    }

    .blog-hero h1 {
        font-size: 4rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .blog-hero h1 span {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .blog-hero p {
        font-size: 1.2rem;
        color: #666;
        max-width: 600px;
        line-height: 1.8;
    }

    .blog-stats {
        display: flex;
        gap: 40px;
        margin-top: 30px;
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
       ARTICLE À LA UNE
    ======================================== */
    .featured-card {
        background: white;
        border-radius: 40px;
        padding: 40px;
        margin-bottom: 50px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        border: 1px solid #ffe9e9;
    }

    .featured-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,107,157,0.1) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 15s infinite;
    }

    .featured-content {
        position: relative;
        z-index: 2;
    }

    .featured-badge {
        display: inline-block;
        background: var(--gradient-primary);
        color: white;
        padding: 8px 25px;
        border-radius: 30px;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(255,107,157,0.3);
    }

    .featured-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: var(--dark);
    }

    .featured-excerpt {
        font-size: 1.1rem;
        color: #666;
        margin-bottom: 25px;
        line-height: 1.8;
    }

    /* ========================================
       CARTES BLOG
    ======================================== */
    .blog-card {
        background: white;
        border-radius: 30px;
        overflow: hidden;
        transition: var(--transition-smooth);
        box-shadow: var(--shadow-sm);
        border: 1px solid #ffe9e9;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .blog-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-lg);
    }

    .blog-image-wrapper {
        position: relative;
        height: 250px;
        overflow: hidden;
    }

    .blog-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s;
    }

    .blog-card:hover .blog-image {
        transform: scale(1.1);
    }

    .blog-category-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: var(--gradient-primary);
        color: white;
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 600;
        z-index: 2;
        box-shadow: 0 5px 15px rgba(255,107,157,0.3);
    }

    .blog-content {
        padding: 30px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .blog-meta {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 15px;
        color: #999;
        font-size: 0.9rem;
    }

    .blog-meta i {
        color: var(--rose);
        margin-right: 5px;
    }

    .blog-title {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 15px;
        line-height: 1.4;
    }

    .blog-title a {
        color: var(--dark);
        text-decoration: none;
        transition: color 0.3s;
    }

    .blog-title a:hover {
        color: var(--rose);
    }

    .blog-excerpt {
        color: #666;
        margin-bottom: 20px;
        line-height: 1.8;
        flex-grow: 1;
    }

    .blog-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #ffe9e9;
        padding-top: 20px;
        margin-top: 10px;
    }

    .blog-author {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .author-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--gradient-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
    }

    .author-name {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--dark);
    }

    .blog-link {
        color: var(--rose);
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: gap 0.3s;
    }

    .blog-link:hover {
        gap: 10px;
    }

    /* ========================================
       SIDEBAR
    ======================================== */
    .sidebar-card {
        background: white;
        border-radius: 30px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: var(--shadow-sm);
        border: 1px solid #ffe9e9;
        transition: var(--transition-smooth);
    }

    .sidebar-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-5px);
    }

    .sidebar-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 15px;
        color: var(--dark);
    }

    .sidebar-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: var(--gradient-primary);
        border-radius: 2px;
    }

    /* Articles récents */
    .recent-post {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #ffe9e9;
    }

    .recent-post:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .recent-post-image {
        width: 80px;
        height: 80px;
        border-radius: 15px;
        overflow: hidden;
        flex-shrink: 0;
    }

    .recent-post-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s;
    }

    .recent-post:hover .recent-post-image img {
        transform: scale(1.1);
    }

    .recent-post-content h4 {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .recent-post-content h4 a {
        color: var(--dark);
        text-decoration: none;
        transition: color 0.3s;
    }

    .recent-post-content h4 a:hover {
        color: var(--rose);
    }

    .recent-post-date {
        font-size: 0.8rem;
        color: #999;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* Catégories */
    .category-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .category-item {
        margin-bottom: 12px;
        border-bottom: 1px solid #ffe9e9;
        padding-bottom: 12px;
    }

    .category-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .category-link {
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: var(--dark);
        text-decoration: none;
        transition: all 0.3s;
    }

    .category-link:hover {
        color: var(--rose);
        transform: translateX(5px);
    }

    .category-name {
        font-weight: 500;
    }

    .category-count {
        background: #ffe9e9;
        color: var(--rose);
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
    }

    /* Tags */
    .tags-cloud {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .tag {
        background: #ffe9e9;
        color: var(--dark);
        padding: 8px 18px;
        border-radius: 30px;
        font-size: 0.85rem;
        text-decoration: none;
        transition: all 0.3s;
    }

    .tag:hover {
        background: var(--gradient-primary);
        color: white;
        transform: translateY(-2px);
    }

    /* Newsletter */
    .newsletter-card {
        background: var(--gradient-primary);
        border-radius: 30px;
        padding: 30px;
        color: white;
    }

    .newsletter-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .newsletter-input {
        background: rgba(255,255,255,0.2);
        border: 2px solid white;
        border-radius: 50px;
        padding: 12px 20px;
        color: white;
        width: 100%;
        margin-bottom: 15px;
    }

    .newsletter-input::placeholder {
        color: rgba(255,255,255,0.7);
    }

    .newsletter-btn {
        background: white;
        color: var(--rose);
        border: none;
        border-radius: 50px;
        padding: 12px;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s;
    }

    .newsletter-btn:hover {
        transform: scale(1.02);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    /* Pagination */
    .pagination {
        gap: 8px;
        justify-content: center;
        margin-top: 50px;
    }

    .page-item {
        margin: 0 3px;
    }

    .page-link {
        border: none;
        color: var(--dark);
        padding: 12px 18px;
        border-radius: 15px;
        font-weight: 500;
        transition: all 0.3s;
        background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .page-link:hover {
        background: var(--gradient-primary);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(255,107,157,0.3);
    }

    .page-item.active .page-link {
        background: var(--gradient-primary);
        color: white;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 40px;
        box-shadow: var(--shadow-md);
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
        color: var(--dark);
    }

    .empty-state p {
        color: #666;
        margin-bottom: 30px;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .blog-hero h1 {
            font-size: 3rem;
        }
    }

    @media (max-width: 768px) {
        .blog-hero {
            padding: 50px 30px;
        }
        .blog-hero h1 {
            font-size: 2.5rem;
        }
        .blog-stats {
            flex-wrap: wrap;
            gap: 20px;
        }
        .featured-card {
            padding: 30px;
        }
        .featured-title {
            font-size: 1.8rem;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="blog-hero" data-aos="fade-down">
    <div class="blog-hero-content">
        <h1>Le <span>Blog</span> Girly's</h1>
        <p>Découvrez nos conseils mode, tendances, astuces beauté et actualités pour être toujours au top !</p>
        <div class="blog-stats">
            <div class="stat-item">
                <div class="stat-number">{{ $articles->total() }}</div>
                <div class="stat-label">Articles</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ count($categories) }}</div>
                <div class="stat-label">Catégories</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">15k+</div>
                <div class="stat-label">Lecteurs</div>
            </div>
        </div>
    </div>
</section>

<div class="container py-4">
    <div class="row">
        <!-- Colonne principale -->
        <div class="col-lg-8">
            @if($articles->count() > 0)
                <!-- Article à la une -->
                @php $featured = $articles->first(); @endphp
                <div class="featured-card" data-aos="fade-up">
                    <div class="featured-content">
                        <span class="featured-badge">✨ À LA UNE</span>
                        <h2 class="featured-title">{{ $featured->titre }}</h2>
                        <p class="featured-excerpt">{{ Str::limit($featured->extrait ?? strip_tags($featured->contenu), 200) }}</p>
                        <a href="{{ route('blog.show', $featured->slug) }}" class="btn btn-primary px-4 py-2"
                           style="background: var(--gradient-primary); border: none; border-radius: 50px;">
                            Lire l'article <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>

                <!-- Grille d'articles -->
                <div class="row g-4">
                    @foreach($articles->skip(1) as $article)
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                        <div class="blog-card">
                            <div class="blog-image-wrapper">
                                @if($article->image)
                                    <img src="{{ asset('storage/'.$article->image) }}" alt="{{ $article->titre }}" class="blog-image">
                                @else
                                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=400" alt="Blog" class="blog-image">
                                @endif
                                <span class="blog-category-badge">Mode</span>
                            </div>
                            <div class="blog-content">
                                <div class="blog-meta">
                                    <span><i class="far fa-calendar-alt"></i> {{ $article->created_at->format('d/m/Y') }}</span>
                                    <span><i class="far fa-clock"></i> {{ rand(3, 8) }} min</span>
                                </div>
                                <h3 class="blog-title">
                                    <a href="{{ route('blog.show', $article->slug) }}">{{ $article->titre }}</a>
                                </h3>
                                <p class="blog-excerpt">{{ Str::limit($article->extrait ?? strip_tags($article->contenu), 100) }}</p>
                                <div class="blog-footer">
                                    <div class="blog-author">
                                        <div class="author-avatar">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <span class="author-name">Girly's Team</span>
                                    </div>
                                    <a href="{{ route('blog.show', $article->slug) }}" class="blog-link">
                                        Lire <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-5">
                    {{ $articles->links() }}
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-newspaper"></i>
                    <h3>Aucun article pour le moment</h3>
                    <p>Revenez bientôt pour découvrir nos nouveautés !</p>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- À propos -->
            <div class="sidebar-card">
                <h3 class="sidebar-title">À propos</h3>
                <div class="text-center mb-3">
                    <div style="width: 100px; height: 100px; border-radius: 50%; background: var(--gradient-primary); margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem;">
                        <i class="fas fa-feather-alt"></i>
                    </div>
                    <h4>Girly's Blog</h4>
                    <p class="text-muted small">Votre dose quotidienne de mode, beauté et tendances</p>
                </div>
                <p class="text-muted">Suivez-nous pour découvrir les dernières tendances, astuces mode et conseils beauté. Rejoignez notre communauté de fashionistas !</p>
            </div>

            <!-- Articles récents -->
            <div class="sidebar-card">
                <h3 class="sidebar-title">Articles récents</h3>
                @forelse($articlesRecents as $recent)
                <div class="recent-post">
                    <div class="recent-post-image">
                        @if($recent->image)
                            <img src="{{ asset('storage/'.$recent->image) }}" alt="{{ $recent->titre }}">
                        @else
                            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=80" alt="Blog">
                        @endif
                    </div>
                    <div class="recent-post-content">
                        <h4><a href="{{ route('blog.show', $recent->slug) }}">{{ $recent->titre }}</a></h4>
                        <div class="recent-post-date">
                            <i class="far fa-calendar-alt"></i> {{ $recent->created_at->format('d/m/Y') }}
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-muted">Aucun article récent</p>
                @endforelse
            </div>

            <!-- Tags -->
            <div class="sidebar-card">
                <h3 class="sidebar-title">Tags populaires</h3>
                <div class="tags-cloud">
                    <a href="#" class="tag">#Mode</a>
                    <a href="#" class="tag">#Beauté</a>
                    <a href="#" class="tag">#Tendances</a>
                    <a href="#" class="tag">#Accessoires</a>
                    <a href="#" class="tag">#Conseils</a>
                    <a href="#" class="tag">#Shopping</a>
                    <a href="#" class="tag">#Look</a>
                    <a href="#" class="tag">#Style</a>
                    <a href="#" class="tag">#Maquillage</a>
                    <a href="#" class="tag">#Sac</a>
                </div>
            </div>

            <!-- Newsletter -->
            <div class="newsletter-card">
                <h3 class="newsletter-title">Newsletter</h3>
                <p class="mb-3">Recevez nos derniers articles et offres exclusives</p>
                <form onsubmit="event.preventDefault(); alert('Merci de votre inscription !');">
                    <input type="email" class="newsletter-input" placeholder="Votre email">
                    <button type="submit" class="newsletter-btn">S'inscrire</button>
                </form>
                <p class="small mt-3 opacity-75">Pas de spam, désinscription possible à tout moment</p>
            </div>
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
