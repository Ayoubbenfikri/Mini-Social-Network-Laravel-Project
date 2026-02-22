@extends('layouts.app')

@section('title', 'Conversation')

@section('content')
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
    <div style="background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div style="display: grid; grid-template-columns: 300px 1fr; height: calc(100vh - 200px);">
            
            <!-- ===== SIDEBAR GAUCHE ===== -->
            <div style="border-right: 1px solid #ddd; background: #f8f9fa; overflow-y: auto; height: 100%;">
                <div style="padding: 15px; border-bottom: 1px solid #ddd; background: white; position: sticky; top: 0; z-index: 5;">
                    <h3 style="margin: 0;">Messages</h3>
                </div>
                <div>
                    @php
                        $conversations = auth()->user()->conversations()
                            ->with(['participants', 'lastMessage'])
                            ->get();
                    @endphp
                    @forelse($conversations as $conv)
                        @php $other = $conv->participants->where('id', '!=', auth()->id())->first(); @endphp
                        <a href="{{ route('chat.show', $conv) }}" 
                           style="display: block; padding: 12px; border-bottom: 1px solid #eee; text-decoration: none; color: inherit; {{ $conv->id == $conversation->id ? 'background: white; border-left: 4px solid #007bff;' : '' }}">
                            <div style="display: flex; align-items: center;">
                                <img src="{{ $other->avatar_url }}" style="width: 40px; height: 40px; border-radius: 50%; margin-right: 10px; object-fit: cover;">
                                <div style="flex:1; min-width:0;">
                                    <div style="font-weight: bold;">{{ $other->name }}</div>
                                    @if($conv->lastMessage)
                                        <div style="font-size: 13px; color: #666; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            @if($conv->lastMessage->user_id == auth()->id())<span style="color:#999;">Vous :</span>@endif
                                            {{ $conv->lastMessage->content }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @empty
                        <div style="padding:20px; text-align:center; color:#666;">Aucune conversation</div>
                    @endforelse
                </div>
            </div>

            <!-- ===== ZONE DE CHAT ===== -->
            <div style="display: flex; flex-direction: column; height: 100%; overflow: hidden;">
                @if($conversation)
                    @php $other = $conversation->participants->where('id', '!=', auth()->id())->first(); @endphp
                    
                    <!-- En-tête -->
                    <div style="padding: 15px; border-bottom: 1px solid #ddd; display: flex; align-items: center; background: white; flex-shrink:0;">
                        <img src="{{ $other->avatar_url }}" style="width:40px; height:40px; border-radius:50%; margin-right:10px; object-fit:cover;">
                        <div>
                            <div style="font-weight: bold;">{{ $other->name }}</div>
                            <div style="font-size:12px; color:#666;">
                                @if($other->is_online)<span style="color:#28a745;">● En ligne</span>
                                @else Vu {{ $other->last_seen ? $other->last_seen->diffForHumans() : 'il y a longtemps' }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Messages -->
                    <div style="flex:1; overflow-y: auto; padding:15px; background:#f5f5f5;" id="messages-container">
                        @forelse($messages as $message)
                            @if($message->user_id == auth()->id())
                                <div style="display:flex; justify-content:flex-end; margin-bottom:10px;">
                                    <div style="background:#007bff; color:white; padding:8px 12px; border-radius:8px; max-width:70%;">
                                        <div>{{ $message->content }}</div>
                                        @if($message->media)
                                            <img src="{{ asset('storage/'.$message->media) }}" style="max-width:200px; margin-top:8px; border-radius:4px;">
                                        @endif
                                        <div style="font-size:10px; opacity:0.8; margin-top:4px;">{{ $message->created_at->format('H:i') }}</div>
                                    </div>
                                </div>
                            @else
                                <div style="display:flex; margin-bottom:10px;">
                                    <img src="{{ $message->user->avatar_url }}" style="width:32px; height:32px; border-radius:50%; margin-right:8px; object-fit:cover;">
                                    <div style="background:white; padding:8px 12px; border-radius:8px; max-width:70%;">
                                        <div>{{ $message->content }}</div>
                                        @if($message->media)
                                            <img src="{{ asset('storage/'.$message->media) }}" style="max-width:200px; margin-top:8px; border-radius:4px;">
                                        @endif
                                        <div style="font-size:10px; color:#999; margin-top:4px;">{{ $message->created_at->format('H:i') }}</div>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div style="text-align:center; color:#666; padding:20px;" id="empty-message">💬 Aucun message. Soyez le premier à écrire !</div>
                        @endforelse
                    </div>

                    <!-- Formulaire d'envoi avec bouton "Envoyer" -->
                    <div style="padding:15px; border-top:1px solid #ddd; background:white; flex-shrink:0;">
                        <form id="message-form" style="display: flex; align-items: center;">
                            @csrf
                            <input type="text" name="content" id="message-input"
                                   style="flex:1; padding:8px 12px; border:1px solid #ddd; border-radius:20px; outline:none;"
                                   placeholder="Votre message..." autocomplete="off">
                            <button type="submit" id="send-button"
                                    style="margin-left:8px; background:#007bff; color:white; padding:8px 16px; border:none; border-radius:20px; cursor:pointer; display:flex; align-items:center;">
                                <span style="margin-right:4px;">Envoyer</span> →
                            </button>
                        </form>
                    </div>
                @else
                    <div style="height:100%; display:flex; align-items:center; justify-content:center;">
                        <div style="text-align:center; color:#666;">
                            <div style="font-size:48px; margin-bottom:16px;">💬</div>
                            <h3 style="margin-bottom:8px;">Vos messages</h3>
                            <p>Sélectionnez une conversation</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('messages-container');
    const form = document.getElementById('message-form');
    const input = document.getElementById('message-input');
    const button = document.getElementById('send-button');
    const emptyMsg = document.getElementById('empty-message');

    if (container) container.scrollTop = container.scrollHeight;

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const content = input.value.trim();
            if (!content) return;

            button.disabled = true;
            button.innerHTML = '<span style="margin-right:4px;">Envoi...</span> ⋯';

            const conversationId = {{ $conversation->id ?? 0 }};

            fetch(`/chat/${conversationId}/send`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ content: content })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (emptyMsg) emptyMsg.remove();

                    const msgDiv = document.createElement('div');
                    msgDiv.style.display = 'flex';
                    msgDiv.style.justifyContent = 'flex-end';
                    msgDiv.style.marginBottom = '10px';
                    
                    const time = new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
                    
                    msgDiv.innerHTML = `
                        <div style="background:#007bff; color:white; padding:8px 12px; border-radius:8px; max-width:70%;">
                            <div>${content}</div>
                            <div style="font-size:10px; opacity:0.8; margin-top:4px;">${time}</div>
                        </div>
                    `;

                    container.appendChild(msgDiv);
                    input.value = '';
                    container.scrollTop = container.scrollHeight;
                } else {
                    alert('Erreur: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur de connexion');
            })
            .finally(() => {
                button.disabled = false;
                button.innerHTML = '<span style="margin-right:4px;">Envoyer</span> →';
                input.focus();
            });
        });
    }
});
</script>

<style>
    #messages-container { scroll-behavior: smooth; }
    #messages-container::-webkit-scrollbar { width: 6px; }
    #messages-container::-webkit-scrollbar-track { background: #f1f1f1; }
    #messages-container::-webkit-scrollbar-thumb { background: #888; border-radius: 3px; }
    [style*="overflow-y: auto"]::-webkit-scrollbar { width: 6px; }
</style>
@endsection