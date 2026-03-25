@extends('admin.layouts.admin')

@section('title', 'Messages')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">
                <em class="icon ni ni-chat me-2"></em>Messages
            </h3>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner">
            @forelse($conversations as $conversation)
                <div class="d-flex align-items-center p-3 border-bottom">
                    <div class="flex-shrink-0 me-3">
                        <div class="user-avatar" style="background: linear-gradient(135deg, var(--rose), var(--mauve));">
                            <span>{{ substr($conversation->client->prenom ?? 'C', 0, 1) }}{{ substr($conversation->client->nom ?? 'L', 0, 1) }}</span>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">
                            {{ $conversation->client->prenom }} {{ $conversation->client->nom }}
                            @if($conversation->messagesNonLus(Auth::id()))
                                <span class="badge bg-danger ms-2">{{ $conversation->messagesNonLus(Auth::id()) }}</span>
                            @endif
                        </h6>
                        <p class="text-muted small mb-0">
                            {{ $conversation->dernierMessage?->contenu ?? 'Aucun message' }}
                        </p>
                    </div>
                    <div class="flex-shrink-0 text-end">
                        <small class="text-muted d-block">{{ $conversation->dernier_message_at?->diffForHumans() }}</small>
                        <a href="{{ route('admin.messages.show', $conversation->id) }}" class="btn btn-sm btn-primary mt-2">
                            <em class="icon ni ni-eye"></em> Voir
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-muted text-center py-5">Aucune conversation pour le moment</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
