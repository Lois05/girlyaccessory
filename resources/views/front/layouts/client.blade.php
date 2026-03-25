@extends('front.layouts.front')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar client -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px;">
                <div class="card-body text-center p-4">
                    @php
                        $user = auth()->user();
                        $initiales = substr($user->prenom ?? 'C', 0, 1) . substr($user->nom ?? 'L', 0, 1);
                    @endphp
                    
                    @if($user->photo)
                        <img src="{{ asset('storage/'.$user->photo) }}" 
                             alt="{{ $user->prenom }}" 
                             style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 15px;">
                    @else
                        <div style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, var(--rose), var(--mauve)); display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; font-weight: 600; margin: 0 auto 15px;">
                            {{ $initiales }}
                        </div>
                    @endif
                    
                    <h5 class="mb-1">{{ $user->prenom }} {{ $user->nom }}</h5>
                    <p class="text-muted small mb-3">{{ $user->email }}</p>
                    
                    <div class="d-flex justify-content-around border-top pt-3">
                        <div class="text-center">
                            <h6 class="mb-0">{{ $user->commandes->count() }}</h6>
                            <small class="text-muted">Commandes</small>
                        </div>
                        <div class="text-center">
                            <h6 class="mb-0">{{ $user->favoris->count() }}</h6>
                            <small class="text-muted">Favoris</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="list-group list-group-flush" style="border-radius: 20px; overflow: hidden;">
                <a href="{{ route('client.dashboard') }}" 
                   class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 {{ request()->routeIs('client.dashboard') ? 'active' : '' }}"
                   style="{{ request()->routeIs('client.dashboard') ? 'background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none;' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Tableau de bord</span>
                </a>
                
                <a href="{{ route('client.commandes.index') }}" 
                   class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 {{ request()->routeIs('client.commandes.*') ? 'active' : '' }}"
                   style="{{ request()->routeIs('client.commandes.*') ? 'background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none;' : '' }}">
                    <i class="fas fa-shopping-bag"></i>
                    <span>Mes commandes</span>
                </a>
                
                <a href="{{ route('client.favoris.index') }}" 
                   class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 {{ request()->routeIs('client.favoris.*') ? 'active' : '' }}"
                   style="{{ request()->routeIs('client.favoris.*') ? 'background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none;' : '' }}">
                    <i class="fas fa-heart"></i>
                    <span>Mes favoris</span>
                </a>
                
                <a href="{{ route('client.profil.index') }}" 
                   class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 {{ request()->routeIs('client.profil.*') ? 'active' : '' }}"
                   style="{{ request()->routeIs('client.profil.*') ? 'background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none;' : '' }}">
                    <i class="fas fa-user"></i>
                    <span>Mon profil</span>
                </a>
                
                <a href="{{ route('client.adresses.index') }}" 
                   class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 {{ request()->routeIs('client.adresses.*') ? 'active' : '' }}"
                   style="{{ request()->routeIs('client.adresses.*') ? 'background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none;' : '' }}">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Mes adresses</span>
                </a>
                
                <a href="{{ route('client.avis.index') }}" 
                   class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 {{ request()->routeIs('client.avis.*') ? 'active' : '' }}"
                   style="{{ request()->routeIs('client.avis.*') ? 'background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none;' : '' }}">
                    <i class="fas fa-star"></i>
                    <span>Mes avis</span>
                </a>
                
                <a href="#" 
                   class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 text-danger"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Déconnexion</span>
                </a>
                
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
        
        <!-- Contenu principal -->
        <div class="col-lg-9">
            @yield('client-content')
        </div>
    </div>
</div>
@endsection