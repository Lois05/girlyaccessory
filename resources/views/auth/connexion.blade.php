@extends('layouts.auth')

@section('title', 'Connexion')
@section('auth-title', 'Content de vous revoir !')
@section('auth-subtitle', 'Connectez-vous pour accéder à votre espace')

@section('auth-content')
<form method="POST" action="{{ route('login') }}">
    @csrf
    
    <div class="floating-label mb-4">
        <input type="email" name="email" id="email" class="form-control" 
               placeholder=" " value="{{ old('email') }}" required autofocus>
        <label for="email">Adresse email</label>
        <i class="fas fa-envelope position-absolute" style="right: 15px; top: 20px; color: #999;"></i>
    </div>
    
    <div class="floating-label mb-4 position-relative">
        <input type="password" name="password" id="password" class="form-control" 
               placeholder=" " required>
        <label for="password">Mot de passe</label>
        <i class="fas fa-eye password-toggle position-absolute" style="right: 15px; top: 20px;"></i>
    </div>
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input type="checkbox" name="remember" class="form-check-input" id="remember">
            <label class="form-check-label" for="remember">Se souvenir de moi</label>
        </div>
        <a href="{{ route('password.request') }}" class="auth-link small">Mot de passe oublié ?</a>
    </div>
    
    <button type="submit" class="btn-auth mb-4">
        <i class="fas fa-sign-in-alt me-2"></i>Se connecter
    </button>
    
    <div class="divider">ou</div>
    
    <a href="#" class="social-btn mb-4">
        <i class="fab fa-google" style="color: #DB4437;"></i>
        Continuer avec Google
    </a>
    
    <p class="text-center mb-0">
        Pas encore de compte ? 
        <a href="{{ route('register') }}" class="auth-link">Inscrivez-vous</a>
    </p>
</form>
@endsection