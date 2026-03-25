@extends('admin.layouts.admin')

@section('title', 'Paramètres du profil')

@push('styles')
<style>
    .settings-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.02);
        border: 1px solid #e9ecef;
    }
    .photo-preview {
        width: 150px;
        height: 150px;
        border-radius: 75px;
        object-fit: cover;
        border: 4px solid #667eea;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
        cursor: pointer;
        transition: transform 0.3s;
    }
    .photo-preview:hover {
        transform: scale(1.05);
    }
    .photo-placeholder {
        width: 150px;
        height: 150px;
        border-radius: 75px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        font-weight: 600;
        color: white;
        border: 4px solid white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        cursor: pointer;
    }
</style>
@endpush

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">
                <em class="icon ni ni-setting-alt me-2"></em>Paramètres du profil
            </h3>
            <div class="nk-block-des text-soft">
                <p>Modifiez vos informations personnelles et vos préférences</p>
            </div>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.profil.index') }}" class="btn btn-outline-secondary">
                <em class="icon ni ni-arrow-left"></em> Retour au profil
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="settings-card">
                <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Photo de profil -->
                    <div class="text-center mb-5">
                        <div class="position-relative d-inline-block">
                            <label for="photo" class="cursor-pointer">
                                @if($user->photo)
                                    <img src="{{ asset('storage/'.$user->photo) }}" alt="Photo de profil" class="photo-preview" id="photo-preview">
                                @else
                                    <div class="photo-placeholder" id="photo-preview">
                                        {{ substr($user->prenom ?? 'A', 0, 1) }}{{ substr($user->nom ?? 'D', 0, 1) }}
                                    </div>
                                @endif
                                <div class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2" style="width: 40px; height: 40px;">
                                    <em class="icon ni ni-camera"></em>
                                </div>
                            </label>
                            <input type="file" name="photo" id="photo" class="d-none" accept="image/*" onchange="previewImage(this)">
                        </div>
                        <p class="text-muted small mt-2">Cliquez sur la photo pour modifier</p>
                        @error('photo')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Informations personnelles -->
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Prénom <span class="text-danger">*</span></label>
                                <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror" value="{{ old('prenom', $user->prenom) }}" required>
                                @error('prenom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nom <span class="text-danger">*</span></label>
                                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom', $user->nom) }}" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Téléphone</label>
                                <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror" value="{{ old('telephone', $user->telephone) }}">
                                @error('telephone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="my-4">
                            <h5 class="mb-3">Changer le mot de passe</h5>
                            <p class="text-muted small mb-4">Laissez vide si vous ne souhaitez pas modifier votre mot de passe</p>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Mot de passe actuel</label>
                                <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Nouveau mot de passe</label>
                                <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror">
                                @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Confirmer le mot de passe</label>
                                <input type="password" name="new_password_confirmation" class="form-control">
                            </div>
                        </div>

                        <div class="col-12 text-end mt-4">
                            <button type="submit" class="btn btn-primary">
                                <em class="icon ni ni-save me-2"></em>Enregistrer les modifications
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('photo-preview');
            if (preview.tagName === 'IMG') {
                preview.src = e.target.result;
            } else {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'photo-preview';
                img.id = 'photo-preview';
                preview.parentNode.replaceChild(img, preview);
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
