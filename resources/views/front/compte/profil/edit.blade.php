@extends('front.layouts.client')

@section('title', 'Modifier mon profil - Girly\'s Accessory')

@section('client-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 mb-0">Modifier mon profil</h2>
    <a href="{{ route('client.profil.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
        <i class="fas fa-arrow-left me-2"></i>Retour
    </a>
</div>

<div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
    <form action="{{ route('client.profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Photo -->
            <div class="col-12 mb-4 text-center">
                @php
                    $initiales = substr($user->prenom ?? 'C', 0, 1) . substr($user->nom ?? 'L', 0, 1);
                @endphp
                
                <div class="position-relative d-inline-block">
                    <div id="photoPreview" style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto;">
                        @if($user->photo)
                            <img src="{{ asset('storage/'.$user->photo) }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--rose), var(--mauve)); display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; font-weight: 600;">
                                {{ $initiales }}
                            </div>
                        @endif
                    </div>
                    <label for="photo" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2" 
                           style="width: 35px; height: 35px; cursor: pointer; background: linear-gradient(135deg, var(--rose), var(--mauve));">
                        <i class="fas fa-camera"></i>
                    </label>
                    <input type="file" name="photo" id="photo" class="d-none" accept="image/*" onchange="previewImage(this)">
                </div>
                @error('photo')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Champs -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Prénom</label>
                <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror" 
                       value="{{ old('prenom', $user->prenom) }}" required>
                @error('prenom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" 
                       value="{{ old('nom', $user->nom) }}" required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                       value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Téléphone</label>
                <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror" 
                       value="{{ old('telephone', $user->telephone) }}">
                @error('telephone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Sexe</label>
                <select name="sexe" class="form-control">
                    <option value="">Non précisé</option>
                    <option value="homme" {{ old('sexe', $user->sexe) == 'homme' ? 'selected' : '' }}>Homme</option>
                    <option value="femme" {{ old('sexe', $user->sexe) == 'femme' ? 'selected' : '' }}>Femme</option>
                    <option value="autre" {{ old('sexe', $user->sexe) == 'autre' ? 'selected' : '' }}>Autre</option>
                </select>
            </div>
            
            <div class="col-12">
                <hr class="my-4">
                <h5 class="mb-3">Changer le mot de passe</h5>
                <p class="text-muted small mb-3">Laissez vide si vous ne souhaitez pas modifier votre mot de passe</p>
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label">Mot de passe actuel</label>
                <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">
                @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label">Nouveau mot de passe</label>
                <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror">
                @error('new_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label">Confirmer</label>
                <input type="password" name="new_password_confirmation" class="form-control">
            </div>
            
            <div class="col-12 text-end mt-3">
                <button type="submit" class="btn btn-primary px-5 py-2"
                        style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 50px;">
                    <i class="fas fa-save me-2"></i>Enregistrer
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('photoPreview').innerHTML = 
                '<img src="' + e.target.result + '" style="width: 100%; height: 100%; object-fit: cover;">';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection