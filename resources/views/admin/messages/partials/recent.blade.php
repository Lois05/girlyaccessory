@forelse($conversations as $conversation)
    <a href="{{ route('admin.messages.show', $conversation->id) }}" class="chat-link">
        <div class="chat-item">
            <div class="chat-media user-avatar bg-primary">
                <span>{{ substr($conversation->client->prenom ?? 'C', 0, 1) }}{{ substr($conversation->client->nom ?? 'L', 0, 1) }}</span>
            </div>
            <div class="chat-info">
                <div class="chat-from">
                    <div class="name">{{ $conversation->client->prenom }} {{ $conversation->client->nom }}</div>
                    <span class="time">{{ $conversation->dernier_message_at?->diffForHumans() }}</span>
                </div>
                <div class="chat-context">
                    <div class="text">{{ Str::limit($conversation->dernierMessage?->contenu, 40) }}</div>
                    @if($conversation->messagesNonLus(Auth::id()))
                        <div class="status unread"><em class="icon ni ni-bullet-fill"></em></div>
                    @endif
                </div>
            </div>
        </div>
    </a>
@empty
    <p class="text-muted text-center p-3">Aucune conversation récente</p>
@endforelse
