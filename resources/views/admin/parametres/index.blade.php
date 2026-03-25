@extends('admin.layouts.admin')

@section('title', 'Paramètres')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">Paramètres de la boutique</h3>
            <div class="nk-block-des text-soft">
                <p>Configurez les informations générales de votre site</p>
            </div>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner">
            <form action="{{ route('admin.parametres.update') }}" method="POST">
                @csrf

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="card card-bordered h-100">
                            <div class="card-inner">
                                <h5 class="title mb-3">Informations générales</h5>

                                <div class="form-group">
                                    <label class="form-label" for="nom_site">Nom du site</label>
                                    <input type="text" class="form-control @error('nom_site') is-invalid @enderror"
                                           id="nom_site" name="nom_site" value="{{ old('nom_site', $parametres['nom_site'] ?? '') }}" required>
                                    @error('nom_site')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mt-3">
                                    <label class="form-label" for="email_contact">Email de contact</label>
                                    <input type="email" class="form-control @error('email_contact') is-invalid @enderror"
                                           id="email_contact" name="email_contact" value="{{ old('email_contact', $parametres['email_contact'] ?? '') }}" required>
                                    @error('email_contact')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mt-3">
                                    <label class="form-label" for="telephone">Téléphone</label>
                                    <input type="text" class="form-control @error('telephone') is-invalid @enderror"
                                           id="telephone" name="telephone" value="{{ old('telephone', $parametres['telephone'] ?? '') }}">
                                    @error('telephone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mt-3">
                                    <label class="form-label" for="adresse">Adresse</label>
                                    <textarea class="form-control @error('adresse') is-invalid @enderror"
                                              id="adresse" name="adresse" rows="3">{{ old('adresse', $parametres['adresse'] ?? '') }}</textarea>
                                    @error('adresse')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card card-bordered h-100">
                            <div class="card-inner">
                                <h5 class="title mb-3">Configuration financière</h5>

                                <div class="form-group">
                                    <label class="form-label" for="devise">Devise</label>
                                    <select class="form-control @error('devise') is-invalid @enderror"
                                            id="devise" name="devise" required>
                                        <option value="FCFA" {{ (old('devise', $parametres['devise'] ?? '') == 'FCFA') ? 'selected' : '' }}>FCFA</option>
                                        <option value="EUR" {{ (old('devise', $parametres['devise'] ?? '') == 'EUR') ? 'selected' : '' }}>Euro</option>
                                        <option value="USD" {{ (old('devise', $parametres['devise'] ?? '') == 'USD') ? 'selected' : '' }}>Dollar</option>
                                    </select>
                                    @error('devise')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label" for="frais_port">Frais de port (par défaut)</label>
                                            <input type="number" step="1" class="form-control @error('frais_port') is-invalid @enderror"
                                                   id="frais_port" name="frais_port" value="{{ old('frais_port', $parametres['frais_port'] ?? 0) }}" required>
                                            @error('frais_port')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label" for="seuil_livraison_gratuite">Seuil livraison gratuite</label>
                                            <input type="number" step="1" class="form-control @error('seuil_livraison_gratuite') is-invalid @enderror"
                                                   id="seuil_livraison_gratuite" name="seuil_livraison_gratuite" value="{{ old('seuil_livraison_gratuite', $parametres['seuil_livraison_gratuite'] ?? 0) }}">
                                            @error('seuil_livraison_gratuite')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <label class="form-label" for="tva">TVA (%)</label>
                                    <input type="number" step="0.1" min="0" max="100" class="form-control @error('tva') is-invalid @enderror"
                                           id="tva" name="tva" value="{{ old('tva', $parametres['tva'] ?? 0) }}" required>
                                    @error('tva')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card card-bordered h-100">
                            <div class="card-inner">
                                <h5 class="title mb-3">Notifications</h5>

                                <div class="form-group">
                                    <label class="form-label" for="email_commandes">Email pour les commandes</label>
                                    <input type="email" class="form-control @error('email_commandes') is-invalid @enderror"
                                           id="email_commandes" name="email_commandes" value="{{ old('email_commandes', $parametres['email_commandes'] ?? '') }}" required>
                                    @error('email_commandes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card card-bordered h-100">
                            <div class="card-inner">
                                <h5 class="title mb-3">Maintenance</h5>

                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input"
                                               id="maintenance_mode" name="maintenance_mode" value="1"
                                               {{ old('maintenance_mode', $parametres['maintenance_mode'] ?? false) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="maintenance_mode">Mode maintenance</label>
                                        <div class="sub-text small mt-1">Activez cette option pour rendre le site inaccessible aux visiteurs</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary">
                        <em class="icon ni ni-save"></em> Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
