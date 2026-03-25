@extends('layouts.auth')

@section('title', 'Nouveau mot de passe')
@section('auth-title', 'Nouveau mot de passe')
@section('auth-subtitle', 'Choisissez un nouveau mot de passe')

@section('auth-content')
<form method="POST" action="{{ route('password.update') }}">
    @csrf
    
    <input type="hidden" name="token" value="{{ $token }}">
    
    <div class="floating-label mb-4">
        <input type="email" name="email" id="email" class="form-control" 
               placeholder=" " value="{{ old('email', $email) }}" required readonly>
        <label for="email">Adresse email</label>
    </div>
    
    <div class="floating-label mb-4 position-relative">
        <input type="password" name="password" id="password" class="form-control" 
               placeholder=" " required>
        <label for="password">Nouveau mot de passe</label>
        <i class="fas fa-eye password-toggle position-absolute" style="right: 15px; top: 20px;"></i>
    </div>
    
    <div class="floating-label mb-4 position-relative">
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" 
               placeholder=" " required>
        <label for="password_confirmation">Confirmer le mot de passe</label>
        <i class="fas fa-eye password-toggle position-absolute" style="right: 15px; top: 20px;"></i>
    </div>
    
    <button type="submit" class="btn-auth mb-4">
        <i class="fas fa-save me-2"></i>Enregistrer
    </button>
</form>
@endsection