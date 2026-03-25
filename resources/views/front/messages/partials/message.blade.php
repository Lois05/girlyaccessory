<div class="message {{ $message->expediteur_id == auth()->id() ? 'sent' : 'received' }}" id="message-{{ $message->id }}">
    <div class="message-bubble">
        {{ $message->contenu }}
        <div class="message-time">
            {{ $message->created_at->format('H:i') }}
            @if($message->expediteur_id == auth()->id() && $message->lu)
                <i class="fas fa-check-double ms-1" style="color: #48bb78;"></i>
            @endif
        </div>
    </div>
</div>
