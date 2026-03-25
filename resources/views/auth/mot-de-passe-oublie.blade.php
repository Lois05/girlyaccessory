@extends('layouts.auth')

@section('title', 'Mot de passe oublié')
@section('auth-title', 'Mot de passe oublié ?')
@section('auth-subtitle', 'Recevez un lien de réinitialisation')

@section('auth-content')
<form method="POST" action="{{ route('password.email') }}">
    @csrf
    
    <div class="floating-label mb-4">
        <input type="email" name="email" id="email" class="form-control" 
               placeholder=" " value="{{ old('email') }}" required autofocus>
        <label for="email">Adresse email</label>
        <i class="fas fa-envelope position-absolute" style="right: 15px; top: 20px; color: #999;"></i>
    </div>
    
    <button type="submit" class="btn-auth mb-4">
        <i class="fas fa-paper-plane me-2"></i>Envoyer le lien
    </button>
    
    <p class="text-center mb-0">
        <a href="{{ route('login') }}" class="auth-link">
            <i class="fas fa-arrow-left me-2"></i>Retour à la connexion
        </a>
    </p>
</form>
@endsection