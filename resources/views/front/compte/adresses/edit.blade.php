@extends('front.layouts.client')

@section('title', 'Modifier l\'adresse - Girly\'s Accessory')

@section('client-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 mb-0">Modifier l'adresse</h2>
    <a href="{{ route('client.adresses.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
        <i class="fas fa-arrow-left me-2"></i>Retour
    </a>
</div>

<div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
    <form action="{{ route('client.adresses.update', $adresse) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Type d'adresse</label>
                <select name="type" class="form-control @error('type') is-invalid @enderror" required>
                    <option value="livraison" {{ old('type', $adresse->type) == 'livraison' ? 'selected' : '' }}>Livraison</option>
                    <option value="facturation" {{ old('type', $adresse->type) == 'facturation' ? 'selected' : '' }}>Facturation</option>
                </select>
                @error('type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Téléphone</label>
                <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror" 
                       value="{{ old('telephone', $adresse->telephone) }}" required>
                @error('telephone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Prénom</label>
                <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror" 
                       value="{{ old('prenom', $adresse->prenom) }}" required>
                @error('prenom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" 
                       value="{{ old('nom', $adresse->nom) }}" required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-12 mb-3">
                <label class="form-label">Adresse ligne 1</label>
                <input type="text" name="adresse_ligne1" class="form-control @error('adresse_ligne1') is-invalid @enderror" 
                       value="{{ old('adresse_ligne1', $adresse->adresse_ligne1) }}" required>
                @error('adresse_ligne1')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-12 mb-3">
                <label class="form-label">Adresse ligne 2 (optionnel)</label>
                <input type="text" name="adresse_ligne2" class="form-control @error('adresse_ligne2') is-invalid @enderror" 
                       value="{{ old('adresse_ligne2', $adresse->adresse_ligne2) }}">
                @error('adresse_ligne2')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label">Code postal</label>
                <input type="text" name="code_postal" class="form-control @error('code_postal') is-invalid @enderror" 
                       value="{{ old('code_postal', $adresse->code_postal) }}" required>
                @error('code_postal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label">Ville</label>
                <input type="text" name="ville" class="form-control @error('ville') is-invalid @enderror" 
                       value="{{ old('ville', $adresse->ville) }}" required>
                @error('ville')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label">Pays</label>
                <input type="text" name="pays" class="form-control @error('pays') is-invalid @enderror" 
                       value="{{ old('pays', $adresse->pays) }}" required>
                @error('pays')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-12 mb-4">
                <div class="form-check">
                    <input type="checkbox" name="est_defaut" class="form-check-input" id="est_defaut" value="1"
                           {{ old('est_defaut', $adresse->est_defaut) ? 'checked' : '' }}>
                    <label class="form-check-label" for="est_defaut">
                        Définir comme adresse par défaut
                    </label>
                </div>
            </div>
            
            <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary px-5 py-2"
                        style="background: linear-gradient(135deg, var(--rose), var(--mauve)); border: none; border-radius: 50px;">
                    <i class="fas fa-save me-2"></i>Mettre à jour
                </button>
            </div>
        </div>
    </form>
</div>
@endsection