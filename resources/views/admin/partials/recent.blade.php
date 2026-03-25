@foreach($conversations as $conv)
<a href="{{ route('admin.messages.show', $conv->id) }}" class="chat-link">
    <div class="chat-item">
        <div class="chat-media user-avatar">
            <span>{{ substr($conv->client->prenom ?? 'C', 0, 1) }}</span>
        </div>
        <div class="chat-info">
            <div class="chat-from">
                <div class="name">{{ $conv->client->prenom }} {{ $conv->client->nom }}</div>
                <span class="time">{{ $conv->dernier_message_at->diffForHumans() }}</span>
            </div>
            <div class="chat-context">
                <div class="text">{{ Str::limit($conv->dernierMessage->contenu ?? '', 50) }}</div>
                @if($conv->messagesNonLus(auth()->id()) > 0)
                    <div class="status unread"><em class="icon ni ni-bullet-fill"></em></div>
                @endif
            </div>
        </div>
    </div>
</a>
@endforeach
