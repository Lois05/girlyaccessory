@extends('layouts.auth')

@section('title', 'Inscription')
@section('auth-title', 'Créer un compte')
@section('auth-subtitle', 'Rejoignez la communauté Girly\'s Accessory')

@section('auth-content')
<form method="POST" action="{{ route('register') }}">
    @csrf
    
    <div class="row g-3">
        <div class="col-md-6">
            <div class="floating-label mb-4">
                <input type="text" name="prenom" id="prenom" class="form-control" 
                       placeholder=" " value="{{ old('prenom') }}" required>
                <label for="prenom">Prénom</label>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="floating-label mb-4">
                <input type="text" name="nom" id="nom" class="form-control" 
                       placeholder=" " value="{{ old('nom') }}" required>
                <label for="nom">Nom</label>
            </div>
        </div>
    </div>
    
    <div class="floating-label mb-4">
        <input type="email" name="email" id="email" class="form-control" 
               placeholder=" " value="{{ old('email') }}" required>
        <label for="email">Adresse email</label>
        <i class="fas fa-envelope position-absolute" style="right: 15px; top: 20px; color: #999;"></i>
    </div>
    
    <div class="floating-label mb-4">
        <input type="text" name="telephone" id="telephone" class="form-control" 
               placeholder=" " value="{{ old('telephone') }}">
        <label for="telephone">Téléphone (optionnel)</label>
        <i class="fas fa-phone position-absolute" style="right: 15px; top: 20px; color: #999;"></i>
    </div>
    
    <div class="floating-label mb-4 position-relative">
        <input type="password" name="password" id="password" class="form-control" 
               placeholder=" " required>
        <label for="password">Mot de passe</label>
        <i class="fas fa-eye password-toggle position-absolute" style="right: 15px; top: 20px;"></i>
        <small class="text-muted">Minimum 8 caractères</small>
    </div>
    
    <div class="floating-label mb-4 position-relative">
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" 
               placeholder=" " required>
        <label for="password_confirmation">Confirmer le mot de passe</label>
        <i class="fas fa-eye password-toggle position-absolute" style="right: 15px; top: 20px;"></i>
    </div>
    
    <div class="mb-4">
        <div class="form-check">
            <input type="checkbox" name="accept_cgu" class="form-check-input" id="accept_cgu" required>
            <label class="form-check-label" for="accept_cgu">
                J'accepte les <a href="{{ route('cgv') }}" target="_blank">conditions générales</a>
            </label>
        </div>
    </div>
    
    <button type="submit" class="btn-auth mb-4">
        <i class="fas fa-user-plus me-2"></i>S'inscrire
    </button>
    
    <div class="divider">ou</div>
    
    <a href="#" class="social-btn mb-4">
        <i class="fab fa-google" style="color: #DB4437;"></i>
        S'inscrire avec Google
    </a>
    
    <p class="text-center mb-0">
        Déjà un compte ? 
        <a href="{{ route('login') }}" class="auth-link">Connectez-vous</a>
    </p>
</form>
@endsection