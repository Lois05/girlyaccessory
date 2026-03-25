@extends('admin.layouts.admin')

@section('title', 'Envoyer un email à ' . $client->prenom . ' ' . $client->nom)

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">
                <em class="icon ni ni-mail"></em>
                Envoyer un email à {{ $client->prenom }} {{ $client->nom }}
            </h3>
            <div class="nk-block-des text-soft">
                <p>Rédigez votre message pour <strong>{{ $client->email }}</strong></p>
            </div>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.clients.show', $client->id) }}" class="btn btn-outline-secondary">
                <em class="icon ni ni-arrow-left"></em> Retour au profil
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner">
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar lg me-3" style="background-color: #667eea; color: white;">
                            @if($client->photo)
                                <img src="{{ asset('storage/'.$client->photo) }}" alt="" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                            @else
                                <span>{{ substr($client->prenom ?? 'C', 0, 1) }}{{ substr($client->nom ?? 'L', 0, 1) }}</span>
                            @endif
                        </div>
                        <div>
                            <h5 class="mb-1">{{ $client->prenom }} {{ $client->nom }}</h5>
                            <p class="text-muted mb-0">{{ $client->email }}</p>
                            <p class="text-muted">{{ $client->telephone ?? 'Téléphone non renseigné' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <div class="alert alert-info">
                        <em class="icon ni ni-info"></em>
                        Le client recevra cet email directement dans sa boîte de réception.
                    </div>
                </div>
            </div>

            <hr>

            <form action="{{ route('admin.clients.email.send', $client->id) }}" method="POST">
                @csrf

                <div class="row g-4">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">Objet <span class="text-danger">*</span></label>
                            <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror"
                                   value="{{ old('subject') }}" placeholder="Ex: Information sur votre commande" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control @error('message') is-invalid @enderror"
                                      rows="8" placeholder="Rédigez votre message ici..." required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="copy_self" name="copy_self" value="1">
                                <label class="custom-control-label" for="copy_self">M'envoyer une copie</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            <em class="icon ni ni-send"></em> Envoyer l'email
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
