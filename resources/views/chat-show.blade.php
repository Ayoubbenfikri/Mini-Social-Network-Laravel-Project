@extends('layouts.app')

@section('title', 'Conversation')

@section('content')
<div class="h-full px-4 sm:px-6 lg:px-8" style="height: calc(100vh - 64px);">
    <div class="bg-white rounded-lg shadow overflow-hidden h-full">
        <div class="flex h-full">
            <!-- Sidebar conversations -->
            <div class="w-80 border-r border-gray-200 bg-gray-50 flex flex-col h-full">
                <div class="p-4 border-b border-gray-200 bg-white">
                    <h2 class="font-bold text-lg">Messages</h2>
                </div>
                
                <div class="flex-1 overflow-y-auto">
                    @php
                        $conversations = auth()->user()->conversations()
                            ->with(['participants', 'lastMessage'])
                            ->get();
                    @endphp
                    
                    @forelse($conversations as $conv)
                        @php
                            $other = $conv->participants->where('id', '!=', auth()->id())->first();
                            $unreadCount = \App\Models\Message::where('conversation_id', $conv->id)
                                ->where('user_id', '!=', auth()->id())
                                ->where('is_seen', false)
                                ->count();
                        @endphp
                        <a href="{{ route('chat.show', $conv) }}" 
                           class="flex items-center p-4 hover:bg-white transition border-b border-gray-200 {{ $conv->id == $conversation->id ? 'bg-white border-l-4 border-blue-500' : '' }} {{ $unreadCount > 0 && $conv->id != $conversation->id ? 'bg-blue-50' : '' }}">
                            <div class="relative flex-shrink-0">
                                <img src="{{ $other->avatar_url }}" 
                                     alt="{{ $other->name }}" 
                                     class="w-10 h-10 rounded-full object-cover">
                                @if($other->is_online)
                                    <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
                                @endif
                            </div>
                            <div class="ml-3 flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-medium truncate">{{ $other->name }}</h3>
                                    @if($conv->lastMessage)
                                        <span class="text-xs text-gray-500 ml-2 flex-shrink-0">
                                            {{ $conv->lastMessage->created_at->diffForHumans(null, true) }}
                                        </span>
                                    @endif
                                </div>
                                @if($conv->lastMessage)
                                    <p class="text-sm {{ $unreadCount > 0 && $conv->id != $conversation->id ? 'font-semibold text-gray-900' : 'text-gray-600' }} truncate">
                                        @if($conv->lastMessage->user_id == auth()->id())
                                            <span class="text-gray-400">Vous :</span>
                                        @endif
                                        @if($conv->lastMessage->type == 'image')
                                            <span class="text-gray-500"><i class="fas fa-image mr-1"></i> Photo</span>
                                        @else
                                            {{ $conv->lastMessage->content }}
                                        @endif
                                    </p>
                                @endif
                            </div>
                            @if($unreadCount > 0 && $conv->id != $conversation->id)
                                <div class="ml-2 flex-shrink-0">
                                    <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-500 rounded-full">
                                        {{ $unreadCount }}
                                    </span>
                                </div>
                            @endif
                        </a>
                    @empty
                        <div class="p-8 text-center text-gray-500">
                            <p>Aucune conversation</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Zone de chat principale -->
            <div class="flex-1 flex flex-col h-full bg-gray-50">
                @if($conversation)
                    @php
                        $other = $conversation->participants->where('id', '!=', auth()->id())->first();
                    @endphp
                    
                    <!-- En-tête fixe -->
                    <div class="bg-white border-b p-4 flex items-center flex-shrink-0">
                        <div class="relative flex-shrink-0">
                            <img src="{{ $other->avatar_url }}" 
                                 alt="{{ $other->name }}" 
                                 class="w-10 h-10 rounded-full object-cover">
                            @if($other->is_online)
                                <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
                            @endif
                        </div>
                        <div class="ml-3">
                            <a href="{{ route('profile', $other) }}" class="font-bold hover:text-blue-600">
                                {{ $other->name }}
                            </a>
                            <p class="text-xs text-gray-500">
                                @if($other->is_online)
                                    <span class="text-green-600">● En ligne</span>
                                @else
                                    Vu {{ $other->last_seen ? $other->last_seen->diffForHumans() : 'il y a longtemps' }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Messages (scrollable) -->
                    <div class="flex-1 overflow-y-auto p-4 space-y-4" id="messages-container">
                        @forelse($messages as $message)
                            @if($message->user_id == auth()->id())
                                <!-- Message envoyé - SANS EMAIL -->
                                <div class="flex justify-end">
                                    <div class="bg-blue-600 text-white rounded-lg p-3 max-w-xs lg:max-w-md">
                                        <div class="flex justify-end mb-1">
                                            <span class="text-xs font-medium">Vous</span>
                                        </div>
                                        @if($message->type == 'text')
                                            <p>{{ $message->content }}</p>
                                        @elseif($message->type == 'image')
                                            <div>
                                                @if($message->content)
                                                    <p class="mb-2">{{ $message->content }}</p>
                                                @endif
                                                <img src="{{ asset('storage/' . $message->media) }}" 
                                                     alt="Photo" 
                                                     class="rounded-lg max-w-full max-h-64 cursor-pointer hover:opacity-90 transition"
                                                     onclick="openImageModal('{{ asset('storage/' . $message->media) }}')">
                                            </div>
                                        @endif
                                        <p class="text-xs text-gray-200 mt-1 text-left">{{ $message->created_at->format('H:i') }}</p>
                                    </div>
                                </div>
                            @else
                                <!-- Message reçu - SANS EMAIL -->
                                <div class="flex">
                                    <img src="{{ $message->user->avatar_url }}" 
                                         alt="{{ $message->user->name }}" 
                                         class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                                    <div class="ml-3 max-w-xs lg:max-w-md">
                                        <p class="text-xs text-gray-600 font-medium mb-1">{{ $message->user->name }}</p>
                                        <div class="bg-white rounded-lg p-3">
                                            @if($message->type == 'text')
                                                <p>{{ $message->content }}</p>
                                            @elseif($message->type == 'image')
                                                <div>
                                                    @if($message->content)
                                                        <p class="mb-2">{{ $message->content }}</p>
                                                    @endif
                                                    <img src="{{ asset('storage/' . $message->media) }}" 
                                                         alt="Photo" 
                                                         class="rounded-lg max-w-full max-h-64 cursor-pointer hover:opacity-90 transition"
                                                         onclick="openImageModal('{{ asset('storage/' . $message->media) }}')">
                                                </div>
                                            @endif
                                            <p class="text-xs text-gray-500 mt-1">{{ $message->created_at->format('H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="text-center text-gray-500 py-8">
                                <p>Aucun message. Écrivez le premier !</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Formulaire d'envoi -->
                    <div class="bg-white border-t p-4 flex-shrink-0">
                        <form id="message-form" enctype="multipart/form-data">
                            @csrf
                            <div class="flex items-center">
                                <label for="image-input" class="cursor-pointer text-gray-500 hover:text-blue-600 p-2">
                                    <i class="fas fa-image text-xl"></i>
                                </label>
                                <input type="file" id="image-input" name="image" accept="image/*" class="hidden">
                                
                                <div id="image-preview-container" class="hidden relative mx-2">
                                    <img id="image-preview" src="#" alt="Aperçu" class="h-10 w-10 object-cover rounded">
                                    <button type="button" id="remove-image" class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-4 h-4 flex items-center justify-center text-xs">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                
                                <input type="text" name="content" id="message-input"
                                       class="flex-1 px-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Votre message..." autocomplete="off">
                                <button type="submit" id="send-button"
                                        class="ml-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-full transition flex-shrink-0">
                                    Envoyer
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="h-full flex items-center justify-center">
                        <div class="text-center text-gray-500">
                            <div class="text-6xl mb-4">💬</div>
                            <h3 class="text-xl font-medium mb-2">Vos messages</h3>
                            <p>Sélectionnez une conversation</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal pour afficher les images en grand -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-90 z-[100] hidden items-center justify-center" onclick="closeImageModal()">
    <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300">&times;</button>
    <img id="modalImage" src="" alt="Image agrandie" class="max-h-screen max-w-screen p-4">
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('messages-container');
    const form = document.getElementById('message-form');
    const input = document.getElementById('message-input');
    const button = document.getElementById('send-button');
    const emptyMsg = document.getElementById('empty-message');
    const imageInput = document.getElementById('image-input');
    const imagePreview = document.getElementById('image-preview');
    const imagePreviewContainer = document.getElementById('image-preview-container');
    const removeImageBtn = document.getElementById('remove-image');

    // Scroll en bas au chargement
    if (container) container.scrollTop = container.scrollHeight;

    // Prévisualisation d'image
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreviewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Supprimer la prévisualisation
    if (removeImageBtn) {
        removeImageBtn.addEventListener('click', function() {
            imageInput.value = '';
            imagePreviewContainer.classList.add('hidden');
        });
    }

    // Envoi du formulaire
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const content = input.value.trim();
            const imageFile = imageInput.files[0];
            
            if (!content && !imageFile) return;

            button.disabled = true;
            button.innerHTML = '<span style="margin-right:4px;">Envoi...</span> ⋯';

            const conversationId = {{ $conversation->id ?? 0 }};

            // Utiliser FormData pour l'envoi de fichiers
            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            if (content) formData.append('content', content);
            if (imageFile) formData.append('image', imageFile);

            fetch(`/chat/${conversationId}/send`, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json'
                }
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
                    
                    // Construire le message avec image si nécessaire
                    let messageContent = '';
                    if (data.message.type === 'image') {
                        messageContent = `
                            <div>
                                ${content ? `<div style="margin-bottom:8px;">${content}</div>` : ''}
                                <img src="/storage/${data.message.media}" 
                                     alt="Photo" 
                                     style="max-width:100%; max-height:200px; border-radius:4px; cursor:pointer;"
                                     onclick="openImageModal('/storage/${data.message.media}')">
                            </div>
                        `;
                    } else {
                        messageContent = `<div>${content}</div>`;
                    }
                    
                    msgDiv.innerHTML = `
                        <div style="background:#007bff; color:white; padding:8px 12px; border-radius:8px; max-width:70%;">
                            ${messageContent}
                            <div style="font-size:10px; opacity:0.8; margin-top:4px;">${time}</div>
                        </div>
                    `;

                    container.appendChild(msgDiv);
                    input.value = '';
                    imageInput.value = '';
                    imagePreviewContainer.classList.add('hidden');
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

// Fonction pour le modal des images (à ajouter si pas déjà présente)
function openImageModal(src) {
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    if (modal && modalImg) {
        modalImg.src = src;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
}

function closeImageModal() {
    const modal = document.getElementById('imageModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = 'auto';
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeImageModal();
    }
});
</script>

<style>
    #messages-container {
        scroll-behavior: smooth;
    }
    
    #messages-container::-webkit-scrollbar {
        width: 6px;
    }
    
    #messages-container::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    #messages-container::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 3px;
    }
    
    #imageModal {
        transition: opacity 0.3s ease;
    }
</style>
@endpush