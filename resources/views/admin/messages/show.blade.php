@extends('admin.layouts.admin')

@section('title', 'Conversation avec ' . $conversation->client->prenom)

@push('styles')
<style>
    /* Chat container */
    .chat-container {
        display: flex;
        flex-direction: column;
        height: calc(100vh - 220px);
        min-height: 500px;
        background: #ffffff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        border: 1px solid #eef2f6;
    }

    /* En-tête */
    .chat-header {
        background: linear-gradient(135deg, #ff6b9d, #c06c9d);
        padding: 20px 24px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .chat-avatar {
        width: 56px;
        height: 56px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 600;
        color: white;
        text-transform: uppercase;
    }

    .chat-info h5 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 600;
        color: white;
    }

    .chat-info p {
        margin: 4px 0 0;
        font-size: 0.85rem;
        opacity: 0.9;
        color: white;
    }

    /* Corps des messages */
    .chat-body {
        flex: 1;
        overflow-y: auto;
        padding: 24px;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    /* Bulle de message */
    .message {
        display: flex;
        max-width: 70%;
    }

    .message.sent {
        align-self: flex-end;
        justify-content: flex-end;
    }

    .message.received {
        align-self: flex-start;
    }

    .message-bubble {
        padding: 12px 18px;
        border-radius: 24px;
        position: relative;
        word-break: break-word;
        box-shadow: 0 2px 5px rgba(0,0,0,0.03);
    }

    .message.sent .message-bubble {
        background: linear-gradient(135deg, #ff6b9d, #c06c9d);
        color: white;
        border-bottom-right-radius: 6px;
    }

    .message.received .message-bubble {
        background: white;
        border: 1px solid #e9ecef;
        border-bottom-left-radius: 6px;
        color: #1e293b;
    }

    .message-time {
        font-size: 0.7rem;
        margin-top: 6px;
        opacity: 0.7;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 4px;
    }

    .message.sent .message-time {
        color: rgba(255,255,255,0.8);
    }

    .message.received .message-time {
        color: #94a3b8;
    }

    /* Pied de page (formulaire) */
    .chat-footer {
        padding: 20px 24px;
        background: white;
        border-top: 1px solid #eef2f6;
    }

    .chat-footer form {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .chat-footer input {
        flex: 1;
        padding: 14px 20px;
        border: 2px solid #e9ecef;
        border-radius: 40px;
        font-size: 0.95rem;
        transition: all 0.2s;
    }

    .chat-footer input:focus {
        border-color: #ff6b9d;
        outline: none;
        box-shadow: 0 0 0 3px rgba(255,107,157,0.1);
    }

    .chat-footer button {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ff6b9d, #c06c9d);
        border: none;
        color: white;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chat-footer button:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(255,107,157,0.4);
    }

    .chat-footer button:active {
        transform: scale(0.98);
    }

    /* Scrollbar */
    .chat-body::-webkit-scrollbar {
        width: 6px;
    }

    .chat-body::-webkit-scrollbar-track {
        background: #eef2f6;
        border-radius: 10px;
    }

    .chat-body::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    .chat-body::-webkit-scrollbar-thumb:hover {
        background: #ff6b9d;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .message {
            max-width: 85%;
        }
        .chat-container {
            height: calc(100vh - 160px);
        }
    }
</style>
@endpush

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">
                <em class="icon ni ni-chat me-2"></em>Conversation
            </h3>
        </div>
        <div class="nk-block-head-content">
            <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary">
                <em class="icon ni ni-arrow-left"></em> Retour
            </a>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="chat-container">
        <!-- En-tête -->
        <div class="chat-header">
            <div class="chat-avatar">
                {{ substr($conversation->client->prenom ?? 'C', 0, 1) }}{{ substr($conversation->client->nom ?? 'L', 0, 1) }}
            </div>
            <div class="chat-info">
                <h5>{{ $conversation->client->prenom }} {{ $conversation->client->nom }}</h5>
                <p><i class="fas fa-envelope me-1"></i> {{ $conversation->client->email }}</p>
            </div>
        </div>

        <!-- Messages -->
        <div class="chat-body" id="chat-messages">
            @foreach($conversation->messages as $message)
                <div class="message {{ $message->expediteur_id == auth()->id() ? 'sent' : 'received' }}" data-id="{{ $message->id }}">
                    <div class="message-bubble">
                        {{ $message->contenu }}
                        <div class="message-time">
                            {{ $message->created_at->format('H:i') }}
                            @if($message->expediteur_id == auth()->id() && $message->lu)
                                <i class="fas fa-check-double"></i>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Formulaire -->
        <div class="chat-footer">
            <form id="message-form">
                @csrf
                <input type="text" id="message-input" class="form-control" placeholder="Écrivez votre message..." autocomplete="off">
                <button type="submit" id="send-btn">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const conversationId = {{ $conversation->id }};
    const adminId = {{ auth()->id() }};

    const messagesContainer = document.getElementById('chat-messages');
    const messageForm = document.getElementById('message-form');
    const messageInput = document.getElementById('message-input');
    const sendBtn = document.getElementById('send-btn');

    // Scroll en bas
    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    scrollToBottom();

    // Envoi AJAX
    messageForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const contenu = messageInput.value.trim();
        if (!contenu) return;

        sendBtn.disabled = true;
        sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        try {
            const response = await fetch('{{ route("admin.messages.reply", $conversation->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ contenu })
            });

            const data = await response.json();
            if (data.success) {
                messagesContainer.insertAdjacentHTML('beforeend', data.message);
                messageInput.value = '';
                scrollToBottom();
            } else {
                alert('Erreur lors de l\'envoi');
            }
        } catch (error) {
            console.error(error);
            alert('Erreur réseau');
        } finally {
            sendBtn.disabled = false;
            sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
        }
    });

    // Écoute des nouveaux messages (Pusher)
    @if(config('broadcasting.connections.pusher.key'))
    window.Echo.private(`user.${adminId}`)
        .listen('NouveauMessage', (e) => {
            if (e.conversation_id === conversationId) {
                const html = `
                    <div class="message received" data-id="${e.id}">
                        <div class="message-bubble">
                            ${e.contenu}
                            <div class="message-time">
                                ${new Date().toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})}
                            </div>
                        </div>
                    </div>
                `;
                messagesContainer.insertAdjacentHTML('beforeend', html);
                scrollToBottom();
            }
        });
    @endif
</script>
@endpush
