@extends('front.layouts.client')

@section('title', 'Messagerie - Girly\'s Accessory')

@push('styles')
<style>
    .messages-container {
        display: flex;
        height: calc(100vh - 250px);
        min-height: 500px;
        background: white;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(255,107,157,0.1);
        border: 1px solid #ffe9e9;
    }
    .conversations-list {
        width: 300px;
        border-right: 2px solid #ffe9e9;
        overflow-y: auto;
    }
    .conversation-item {
        padding: 20px;
        border-bottom: 1px solid #ffe9e9;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .conversation-item:hover {
        background: #fff5f5;
    }
    .conversation-item.active {
        background: #ffe9e9;
    }
    .conversation-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        flex-shrink: 0;
    }
    .conversation-info {
        flex-grow: 1;
    }
    .conversation-name {
        font-weight: 600;
        margin-bottom: 3px;
    }
    .conversation-preview {
        font-size: 0.85rem;
        color: #666;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .conversation-time {
        font-size: 0.75rem;
        color: #999;
    }
    .conversation-view {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        background: #f8f9fa;
    }
    .messages-header {
        padding: 20px;
        background: white;
        border-bottom: 2px solid #ffe9e9;
    }
    .messages-body {
        flex-grow: 1;
        overflow-y: auto;
        padding: 20px;
    }
    .message {
        display: flex;
        margin-bottom: 20px;
    }
    .message.sent {
        justify-content: flex-end;
    }
    .message-bubble {
        max-width: 70%;
        padding: 12px 18px;
        border-radius: 20px;
        position: relative;
    }
    .message.sent .message-bubble {
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        border-bottom-right-radius: 5px;
    }
    .message.received .message-bubble {
        background: white;
        color: var(--dark);
        border-bottom-left-radius: 5px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .message-time {
        font-size: 0.7rem;
        margin-top: 5px;
        opacity: 0.7;
    }
    .message.sent .message-time {
        text-align: right;
    }
    .messages-footer {
        padding: 20px;
        background: white;
        border-top: 2px solid #ffe9e9;
    }
    .message-input {
        display: flex;
        gap: 10px;
    }
    .message-input input {
        flex-grow: 1;
        padding: 12px 20px;
        border: 2px solid #ffe9e9;
        border-radius: 30px;
        outline: none;
        transition: all 0.3s;
    }
    .message-input input:focus {
        border-color: var(--rose);
    }
    .message-input button {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--rose), var(--mauve));
        color: white;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }
    .message-input button:hover {
        transform: scale(1.1);
    }
</style>
@endpush

@section('client-content')
<div class="container py-4">
    <div class="messages-container">
        <!-- Liste des conversations (ici une seule) -->
        <div class="conversations-list">
            <div class="p-3 border-bottom">
                <h5 class="mb-0">Messages</h5>
            </div>
            <div class="conversation-item active">
                <div class="conversation-avatar">
                    <i class="fas fa-headset"></i>
                </div>
                <div class="conversation-info">
                    <div class="conversation-name">Support Girly's</div>
                    <div class="conversation-preview">
                        {{ $messages->last()?->contenu ?? 'Cliquez pour commencer' }}
                    </div>
                </div>
                <div class="conversation-time">
                    {{ $messages->last()?->created_at->diffForHumans() }}
                </div>
            </div>
        </div>

        <!-- Vue de la conversation -->
        <div class="conversation-view" id="conversationView" data-conversation-id="{{ $conversation->id }}">
            <div class="messages-header">
                <div class="d-flex align-items-center">
                    <div class="conversation-avatar me-3">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div>
                        <h5 class="mb-1">Support Girly's</h5>
                        <small class="text-muted">Réponse sous 24h</small>
                    </div>
                </div>
            </div>

            <div class="messages-body" id="messagesBody">
                @foreach($messages as $message)
                    @include('front.messages.partials.message', ['message' => $message])
                @endforeach
            </div>

            <div class="messages-footer">
                <form class="message-input" onsubmit="sendMessage(event, {{ $conversation->id }})">
                    @csrf
                    <input type="text" id="messageInput" placeholder="Écrivez votre message..." autocomplete="off">
                    <button type="submit">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const conversationId = {{ $conversation->id }};
    const userId = {{ Auth::id() }};

    function sendMessage(e, convId) {
        e.preventDefault();
        const input = document.getElementById('messageInput');
        const message = input.value.trim();
        if (!message) return;

        const btn = e.target.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        fetch('{{ route("client.messages.send") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                conversation_id: convId,
                contenu: message
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const messagesBody = document.getElementById('messagesBody');
                messagesBody.insertAdjacentHTML('beforeend', data.message);
                input.value = '';
                messagesBody.scrollTop = messagesBody.scrollHeight;
            } else {
                alert('Erreur : ' + (data.message || 'Impossible d\'envoyer'));
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de l\'envoi du message');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane"></i>';
        });
    }

    // Scroll en bas au chargement
    document.addEventListener('DOMContentLoaded', function() {
        const messagesBody = document.getElementById('messagesBody');
        if (messagesBody) {
            messagesBody.scrollTop = messagesBody.scrollHeight;
        }
    });

    // Écouter les nouveaux messages via Pusher
    if (window.Echo) {
        window.Echo.private('user.' + userId)
            .listen('NewMessage', (e) => {
                if (e.conversation_id === conversationId) {
                    const messagesBody = document.getElementById('messagesBody');
                    const html = `
                        <div class="message received">
                            <div class="message-bubble">
                                ${e.contenu}
                                <div class="message-time">${new Date().toLocaleTimeString()}</div>
                            </div>
                        </div>
                    `;
                    messagesBody.insertAdjacentHTML('beforeend', html);
                    messagesBody.scrollTop = messagesBody.scrollHeight;
                }
            });
    }
</script>
@endpush
