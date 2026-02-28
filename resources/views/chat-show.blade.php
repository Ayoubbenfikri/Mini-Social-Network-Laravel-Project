@extends('layouts.app')

@section('title', 'Conversation')

@section('content')
<div class="h-full px-4 sm:px-6 lg:px-8" style="height: calc(100vh - 64px);">
    <div class="bg-white rounded-lg shadow-sm overflow-hidden h-full">
        <div class="flex h-full">
            <!-- Sidebar conversations -->
            <div class="w-80 border-r border-gray-200 bg-gray-50 flex flex-col h-full first-load-animate" data-animation="fadeInLeft">
                <div class="p-4 border-b border-gray-200 bg-white">
                    <h2 class="font-bold text-lg text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Messages</h2>
                </div>
                
                <div class="flex-1 overflow-y-auto" id="conversations-sidebar">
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
                           class="flex items-center p-4 hover:bg-gradient-to-r hover:from-green-50 hover:to-blue-50 transition-all duration-300 border-b border-gray-200 {{ $conv->id == $conversation->id ? 'bg-gradient-to-r from-green-100 to-blue-100 border-l-4 border-transparent border-l-green-600' : '' }} {{ $unreadCount > 0 && $conv->id != $conversation->id ? 'bg-gradient-to-r from-green-50 to-blue-50' : '' }} conversation-sidebar-item"
                           data-conversation-id="{{ $conv->id }}">
                            <div class="relative flex-shrink-0">
                                <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600">
                                    <img src="{{ $other->avatar_url }}" 
                                         alt="{{ $other->name }}" 
                                         class="w-10 h-10 rounded-full object-cover border-2 border-white">
                                </div>
                                @if($other->is_online)
                                    <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
                                @endif
                            </div>
                            <div class="ml-3 flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-medium truncate {{ $conv->id == $conversation->id ? 'text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600' : 'text-gray-700' }}">{{ $other->name }}</h3>
                                    @if($conv->lastMessage)
                                        <span class="text-xs text-gray-500 ml-2 flex-shrink-0 sidebar-last-message-time">
                                            {{ $conv->lastMessage->created_at->diffForHumans(null, true) }}
                                        </span>
                                    @endif
                                </div>
                                @if($conv->lastMessage)
                                    <p class="text-sm {{ $unreadCount > 0 && $conv->id != $conversation->id ? 'font-semibold text-gray-900' : 'text-gray-600' }} truncate sidebar-last-message-preview">
                                        @if($conv->lastMessage->user_id == auth()->id())
                                            <span class="text-gray-400">Vous :</span>
                                        @endif
                                        @if($conv->lastMessage->type == 'image')
                                            <span class="text-gray-500"><i class="fas fa-image mr-1 text-green-600"></i> Photo</span>
                                        @else
                                            {{ $conv->lastMessage->content }}
                                        @endif
                                    </p>
                                @endif
                            </div>
                            @if($unreadCount > 0 && $conv->id != $conversation->id)
                                <div class="ml-2 flex-shrink-0 sidebar-unread-badge">
                                    <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-gradient-to-r from-green-500 to-blue-500 rounded-full shadow-md">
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
            <div class="flex-1 flex flex-col h-full bg-gray-50 first-load-animate" data-animation="fadeInRight">
                @if($conversation)
                    @php
                        $other = $conversation->participants->where('id', '!=', auth()->id())->first();
                    @endphp
                    
                    <!-- En-tête fixe -->
                    <div class="bg-white border-b p-4 flex items-center flex-shrink-0" id="chat-header">
                        <div class="relative flex-shrink-0">
                            <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600">
                                <img src="{{ $other->avatar_url }}" 
                                     alt="{{ $other->name }}" 
                                     class="w-10 h-10 rounded-full object-cover border-2 border-white">
                            </div>
                            @if($other->is_online)
                                <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
                            @endif
                        </div>
                        <div class="ml-3">
                            <a href="{{ route('profile', $other) }}" class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-500 hover:to-blue-500 transition-all duration-300">
                                {{ $other->name }}
                            </a>
                            <p class="text-xs text-gray-500" id="user-status">
                                @if($other->is_online)
                                    <span class="text-green-600">● En ligne</span>
                                @else
                                    Vu {{ $other->last_seen ? $other->last_seen->diffForHumans() : 'il y a longtemps' }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Messages (scrollable) -->
                    <div class="flex-1 overflow-y-auto p-4 space-y-4" id="messages-container" data-conversation-id="{{ $conversation->id }}">
                        @forelse($messages as $message)
                            @if($message->user_id == auth()->id())
                                <!-- Message envoyé -->
                                <div class="flex justify-end message-item" data-message-id="{{ $message->id }}">
                                    <div class="bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-lg p-3 max-w-xs lg:max-w-md shadow-md hover:shadow-lg transition-all duration-300">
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
                                                     class="rounded-lg max-w-full max-h-64 cursor-pointer hover:opacity-90 transition border-2 border-white"
                                                     onclick="openImageModal('{{ asset('storage/' . $message->media) }}')">
                                            </div>
                                        @endif
                                        <p class="text-xs text-gray-200 mt-1 text-left message-time">{{ $message->created_at->format('H:i') }}</p>
                                    </div>
                                </div>
                            @else
                                <!-- Message reçu -->
                                <div class="flex message-item" data-message-id="{{ $message->id }}">
                                    <div class="flex-shrink-0">
                                    <div class="relative w-9 h-9">
                                        <div class="absolute inset-0 rounded-full bg-gradient-to-r from-green-600 to-blue-600"></div>
                                        <img src="{{ $message->user->avatar_url }}" 
                                            alt="{{ $message->user->name }}" 
                                            class="absolute inset-0.5 w-8 h-8 rounded-full object-cover border-2 border-white">
                                        @if($message->user->is_online)
                                            <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 rounded-full border-2 border-white"></span>
                                        @endif
                                    </div>
                                </div>
                                    <div class="ml-3 max-w-xs lg:max-w-md">
                                        <p class="text-xs text-gray-600 font-medium mb-1">{{ $message->user->name }}</p>
                                        <div class="bg-white rounded-lg p-3 shadow-sm hover:shadow-md transition-all duration-300">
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
                                            <p class="text-xs text-gray-500 mt-1 message-time">{{ $message->created_at->format('H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="text-center text-gray-500 py-8 first-load-animate" data-animation="scaleIn" id="empty-message">
                                <p>Aucun message. Écrivez le premier !</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Formulaire d'envoi -->
                    <div class="bg-white border-t p-4 flex-shrink-0" id="message-form-container">
                        <form id="message-form" enctype="multipart/form-data">
                            @csrf
                            <div class="flex items-center">
                                <label for="image-input" class="cursor-pointer text-gray-500 hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r hover:from-green-600 hover:to-blue-600 p-2 transition-all duration-300">
                                    <i class="fas fa-image text-xl"></i>
                                </label>
                                <input type="file" id="image-input" name="image" accept="image/*" class="hidden">
                                
                                <div id="image-preview-container" class="hidden relative mx-2">
                                    <img id="image-preview" src="#" alt="Aperçu" class="h-10 w-10 object-cover rounded border-2 border-green-600">
                                    <button type="button" id="remove-image" class="absolute -top-1 -right-1 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-full w-4 h-4 flex items-center justify-center text-xs hover:from-green-700 hover:to-blue-700 transition-all duration-300">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                
                                <input type="text" name="content" id="message-input"
                                       class="flex-1 px-4 py-2 border-2 border-gray-200 rounded-full focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all duration-300"
                                       placeholder="Votre message..." autocomplete="off">
                                <button type="submit" id="send-button"
                                        class="ml-2 bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white px-6 py-2 rounded-full transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg flex-shrink-0">
                                    Envoyer
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="h-full flex items-center justify-center first-load-animate" data-animation="scaleIn">
                        <div class="text-center text-gray-500">
                            <div class="text-6xl mb-4">💬</div>
                            <h3 class="text-xl font-medium text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 mb-2">Vos messages</h3>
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
    <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300 transition-all duration-300 transform hover:scale-110">&times;</button>
    <img id="modalImage" src="" alt="Image agrandie" class="max-h-screen max-w-screen p-4">
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animer les éléments au premier chargement uniquement
    animateFirstLoad();
    
    // ===== VARIABLES GLOBALES =====
    const container = document.getElementById('messages-container');
    const form = document.getElementById('message-form');
    const input = document.getElementById('message-input');
    const button = document.getElementById('send-button');
    const emptyMsg = document.getElementById('empty-message');
    const imageInput = document.getElementById('image-input');
    const imagePreview = document.getElementById('image-preview');
    const imagePreviewContainer = document.getElementById('image-preview-container');
    const removeImageBtn = document.getElementById('remove-image');
    const conversationId = {{ $conversation->id ?? 0 }};
    
    let lastMessageId = {{ $messages->last()->id ?? 0 }};

    // ===== SCROLL EN BAS AU CHARGEMENT =====
    if (container) container.scrollTop = container.scrollHeight;

    // ===== PRÉVISUALISATION D'IMAGE =====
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
    
    // ===== SUPPRIMER LA PRÉVISUALISATION =====
    if (removeImageBtn) {
        removeImageBtn.addEventListener('click', function() {
            imageInput.value = '';
            imagePreviewContainer.classList.add('hidden');
        });
    }

    // ===== NAVIGATION AJAX ENTRE CONVERSATIONS =====
    document.querySelectorAll('.conversation-sidebar-item').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const url = this.getAttribute('href');
            const conversationId = this.dataset.conversationId;
            
            history.pushState({}, '', url);
            loadConversation(conversationId);
        });
    });

    window.addEventListener('popstate', function() {
        const path = window.location.pathname;
        const match = path.match(/\/chat\/(\d+)/);
        if (match) {
            loadConversation(match[1]);
        }
    });

    // ===== ENVOI DU FORMULAIRE EN AJAX =====
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const content = input.value.trim();
            const imageFile = imageInput.files[0];
            
            if (!content && !imageFile) return;

            button.disabled = true;
            button.innerHTML = '<span class="mr-2"><i class="fas fa-spinner fa-spin"></i></span> Envoi...';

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
                    msgDiv.className = 'flex justify-end message-item';
                    msgDiv.dataset.messageId = data.message.id;
                    
                    const time = new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
                    
                    let messageContent = '';
                    if (data.message.type === 'image') {
                        messageContent = `
                            <div>
                                ${content ? `<div class="mb-2">${content}</div>` : ''}
                                <img src="/storage/${data.message.media}" 
                                     alt="Photo" 
                                     class="max-w-full max-h-64 rounded-lg cursor-pointer hover:opacity-90 transition border-2 border-white"
                                     onclick="openImageModal('/storage/${data.message.media}')">
                            </div>
                        `;
                    } else {
                        messageContent = `<div>${content}</div>`;
                    }
                    
                    msgDiv.innerHTML = `
                        <div class="bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-lg p-3 max-w-xs lg:max-w-md shadow-md">
                            <div class="flex justify-end mb-1">
                                <span class="text-xs font-medium">Vous</span>
                            </div>
                            ${messageContent}
                            <div class="text-xs text-gray-200 mt-1 text-left message-time">${time}</div>
                        </div>
                    `;

                    container.appendChild(msgDiv);
                    
                    lastMessageId = data.message.id;
                    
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
                button.innerHTML = '<span class="mr-2">Envoyer</span> →';
                input.focus();
            });
        });
    }

    // ===== RAFRAÎCHIR LES NOUVEAUX MESSAGES =====
    if (container) {
        setInterval(refreshMessages, 3000);
        setInterval(refreshSidebar, 5000);
    }

    function animateFirstLoad() {
        const elements = document.querySelectorAll('.first-load-animate');
        elements.forEach((el, index) => {
            const animation = el.dataset.animation || 'fadeInUp';
            el.style.animation = `${animation} 0.6s ease-out forwards`;
            el.style.animationDelay = `${index * 0.1}s`;
        });
    }

    function loadConversation(conversationId) {
        const chatArea = document.querySelector('.flex-1.flex-col.h-full');
        if (!chatArea) return;
        
        chatArea.innerHTML = `
            <div class="flex-1 flex items-center justify-center">
                <div class="text-center">
                    <div class="text-4xl mb-4 animate-spin">⏳</div>
                    <p class="text-gray-500">Chargement de la conversation...</p>
                </div>
            </div>
        `;

        document.querySelectorAll('.conversation-sidebar-item').forEach(item => {
            item.classList.remove('bg-gradient-to-r', 'from-green-100', 'to-blue-100', 'border-l-4', 'border-l-green-600');
            if (item.dataset.conversationId == conversationId) {
                item.classList.add('bg-gradient-to-r', 'from-green-100', 'to-blue-100', 'border-l-4', 'border-l-green-600');
            }
        });

        fetch(`/chat/${conversationId}/load`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                chatArea.innerHTML = data.html;
                markMessagesAsSeen(conversationId);
            } else {
                chatArea.innerHTML = `
                    <div class="flex-1 flex items-center justify-center">
                        <div class="text-center text-red-500">
                            <div class="text-4xl mb-4">❌</div>
                            <p>Erreur lors du chargement de la conversation</p>
                        </div>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            chatArea.innerHTML = `
                <div class="flex-1 flex items-center justify-center">
                    <div class="text-center text-red-500">
                        <div class="text-4xl mb-4">❌</div>
                        <p>Erreur de connexion</p>
                    </div>
                </div>
            `;
        });
    }

    function refreshMessages() {
        if (!container || !conversationId) return;
        
        fetch(`/chat/${conversationId}/messages?after=${lastMessageId}`, {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.messages && data.messages.length > 0) {
                data.messages.forEach(message => {
                    addMessageToContainer(message);
                    lastMessageId = message.id;
                });
                container.scrollTop = container.scrollHeight;
            }
        })
        .catch(error => console.error('Erreur refresh messages:', error));
    }

    function refreshSidebar() {
        if (!conversationId) return;
        
        fetch('/chat/conversations', {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateSidebarUnreadCounts(data.conversations);
            }
        })
        .catch(error => console.error('Erreur refresh sidebar:', error));
    }

    function addMessageToContainer(message) {
        const isMine = message.user_id === {{ auth()->id() }};
        const time = new Date(message.created_at).toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
        
        const msgDiv = document.createElement('div');
        msgDiv.className = isMine ? 'flex justify-end message-item' : 'flex message-item';
        msgDiv.dataset.messageId = message.id;
        
        let content = '';
        if (message.type === 'text') {
            content = `<p>${escapeHtml(message.content)}</p>`;
        } else if (message.type === 'image') {
            content = `
                <div>
                    ${message.content ? `<p class="mb-2">${escapeHtml(message.content)}</p>` : ''}
                    <img src="/storage/${message.media}" 
                         alt="Photo" 
                         class="max-w-full max-h-64 rounded-lg cursor-pointer hover:opacity-90 transition"
                         onclick="openImageModal('/storage/${message.media}')">
                </div>
            `;
        }
        
        if (isMine) {
            msgDiv.innerHTML = `
                <div class="bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-lg p-3 max-w-xs lg:max-w-md shadow-md">
                    <div class="flex justify-end mb-1">
                        <span class="text-xs font-medium">Vous</span>
                    </div>
                    ${content}
                    <div class="text-xs text-gray-200 mt-1 text-left message-time">${time}</div>
                </div>
            `;
        } else {
            msgDiv.innerHTML = `
                <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600 mr-2 flex-shrink-0">
                    <img src="${message.user.avatar_url}" 
                         alt="${escapeHtml(message.user.name)}" 
                         class="w-8 h-8 rounded-full object-cover border-2 border-white">
                </div>
                <div class="ml-3 max-w-xs lg:max-w-md">
                    <p class="text-xs text-gray-600 font-medium mb-1">${escapeHtml(message.user.name)}</p>
                    <div class="bg-white rounded-lg p-3 shadow-sm">
                        ${content}
                        <p class="text-xs text-gray-500 mt-1 message-time">${time}</p>
                    </div>
                </div>
            `;
        }
        
        container.appendChild(msgDiv);
    }

    function updateSidebarUnreadCounts(conversations) {
        conversations.forEach(conv => {
            const sidebarItem = document.querySelector(`.conversation-sidebar-item[data-conversation-id="${conv.id}"]`);
            if (sidebarItem && conv.id != conversationId) {
                const badgeEl = sidebarItem.querySelector('.sidebar-unread-badge');
                if (conv.unread_count > 0) {
                    if (badgeEl) {
                        badgeEl.querySelector('span').textContent = conv.unread_count;
                    } else {
                        const badge = document.createElement('div');
                        badge.className = 'ml-2 flex-shrink-0 sidebar-unread-badge';
                        badge.innerHTML = `
                            <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-gradient-to-r from-green-500 to-blue-500 rounded-full shadow-md">
                                ${conv.unread_count}
                            </span>
                        `;
                        sidebarItem.appendChild(badge);
                    }
                } else if (badgeEl) {
                    badgeEl.remove();
                }
            }
        });
    }

    function markMessagesAsSeen(conversationId) {
        fetch(`/chat/${conversationId}/mark-seen`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const sidebarItem = document.querySelector(`.conversation-sidebar-item[data-conversation-id="${conversationId}"]`);
                if (sidebarItem) {
                    const badge = sidebarItem.querySelector('.sidebar-unread-badge');
                    if (badge) badge.remove();
                }
            }
        })
        .catch(error => console.error('Erreur mark seen:', error));
    }

    function escapeHtml(unsafe) {
        if (!unsafe) return '';
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
});

// ===== MODAL POUR LES IMAGES =====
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

    /* Animations - uniquement au premier chargement */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes fadeInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Badge de notification amélioré */
    .unread-badge span,
    .sidebar-unread-badge span {
        background: linear-gradient(135deg, #10b981 0%, #3b82f6 100%);
        box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3), 0 2px 4px -1px rgba(59, 130, 246, 0.2);
        transition: all 0.3s ease;
    }

    .unread-badge span:hover,
    .sidebar-unread-badge span:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 10px -1px rgba(16, 185, 129, 0.4), 0 4px 6px -1px rgba(59, 130, 246, 0.3);
    }
</style>
@endpush