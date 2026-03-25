@extends('front.layouts.front')

@section('title', 'Contact - Girly\'s Accessory')

@section('content')
<!-- En-tête -->
<div class="category-header" style="background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);">
    <div class="container text-center">
        <h1 class="category-title">
            Contactez-<span>nous</span>
        </h1>
        <p class="category-description">
            Une question ? Une suggestion ? Nous sommes là pour vous aider
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <!-- Formulaire -->
        <div class="col-lg-7" data-aos="fade-right">
            <div class="card border-0 shadow-lg p-4" style="border-radius: 30px;">
                <h2 class="mb-4">Envoyez-nous un message</h2>
                
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                
                <form method="POST" action="{{ route('contact.send') }}">
                    @csrf
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nom complet</label>
                            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Sujet</label>
                            <input type="text" name="sujet" class="form-control @error('sujet') is-invalid @enderror" value="{{ old('sujet') }}" required>
                            @error('sujet')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="6" required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-lg w-100"
                                    style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 50px;">
                                Envoyer le message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Informations -->
        <div class="col-lg-5" data-aos="fade-left">
            <div class="card border-0 shadow-lg p-4" style="border-radius: 30px;">
                <h2 class="mb-4">Nos coordonnées</h2>
                
                <div class="d-flex gap-3 mb-4">
                    <div class="feature-icon" style="width: 50px; height: 50px;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h5>Adresse</h5>
                        <p class="text-muted">Cotonou, Bénin</p>
                    </div>
                </div>
                
                <div class="d-flex gap-3 mb-4">
                    <div class="feature-icon" style="width: 50px; height: 50px;">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <h5>Téléphone</h5>
                        <p class="text-muted">+229 01 51 11 06 20</p>
                    </div>
                </div>
                
                <div class="d-flex gap-3 mb-4">
                    <div class="feature-icon" style="width: 50px; height: 50px;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h5>Email</h5>
                        <p class="text-muted">contact@girlys-accessory.com</p>
                    </div>
                </div>
                
                <hr>
                
                <h5 class="mb-3">Horaires d'ouverture</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span>Lundi - Vendredi</span>
                    <span class="fw-bold">9h - 23h</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Samedi</span>
                    <span class="fw-bold">9h - 16h</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Dimanche</span>
                    <span class="fw-bold">Fermé mais vous pouvez réserver</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection