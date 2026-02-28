@extends('layouts.app')

@section('title', 'Messages')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-3 h-[calc(100vh-200px)]">
            <!-- Liste des conversations -->
            <div class="border-r border-gray-200 bg-gray-50 overflow-y-auto first-load-animate" data-animation="fadeInLeft">
                <div class="p-4 border-b border-gray-200 bg-white sticky top-0 z-10">
                    <h2 class="font-bold text-lg text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Messages</h2>
                </div>
                
                <div class="divide-y divide-gray-200" id="conversations-list">
                    @forelse($conversations as $index => $conversation)
                        @php
                            $other = $conversation->participants->where('id', '!=', auth()->id())->first();
                            $hasUnread = isset($conversation->unread_count) && $conversation->unread_count > 0;
                        @endphp
                        
                        <a href="{{ route('chat.show', $conversation) }}" 
                           class="flex items-center p-4 hover:bg-gradient-to-r hover:from-green-50 hover:to-blue-50 transition-all duration-300 relative {{ $hasUnread ? 'bg-gradient-to-r from-green-50 to-blue-50' : '' }} conversation-item"
                           data-conversation-id="{{ $conversation->id }}">
                            <div class="relative">
                                <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600">
                                    <img src="{{ $other->avatar_url }}" 
                                         alt="{{ $other->name }}" 
                                         class="w-12 h-12 rounded-full object-cover border-2 border-white">
                                </div>
                                @if($other->is_online)
                                    <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
                                @endif
                            </div>
                            
                            <div class="ml-3 flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-medium truncate {{ $hasUnread ? 'text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600' : 'text-gray-700' }}">{{ $other->name }}</h3>
                                    @if($conversation->lastMessage)
                                        <span class="text-xs text-gray-500 ml-2 flex-shrink-0 last-message-time">
                                            {{ $conversation->lastMessage->created_at->diffForHumans(null, true) }}
                                        </span>
                                    @endif
                                </div>
                                
                                @if($conversation->lastMessage)
                                    <p class="text-sm {{ $hasUnread ? 'text-gray-900 font-semibold' : 'text-gray-600' }} truncate last-message-preview">
                                        @if($conversation->lastMessage->user_id == auth()->id())
                                            <span class="text-gray-400">Vous :</span>
                                        @endif
                                        @if($conversation->lastMessage->type == 'image')
                                            <span class="text-gray-500"><i class="fas fa-image mr-1 text-green-600"></i> Photo</span>
                                        @else
                                            {{ $conversation->lastMessage->content }}
                                        @endif
                                    </p>
                                @endif
                            </div>
                            
                            @if($hasUnread)
                                <div class="ml-2 flex-shrink-0 unread-badge">
                                    <span class="inline-flex items-center justify-center min-w-[22px] h-5 px-1.5 text-xs font-bold text-white bg-gradient-to-r from-green-500 to-blue-500 rounded-full shadow-md">
                                        {{ $conversation->unread_count }}
                                    </span>
                                </div>
                            @endif
                        </a>
                    @empty
                        <div class="p-8 text-center text-gray-500 first-load-animate" data-animation="scaleIn" id="no-conversations">
                            <div class="text-4xl mb-4">💬</div>
                            <p>Aucune conversation</p>
                            <p class="text-sm mt-2">Commencez à discuter avec vos amis</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Zone vide -->
            <div class="col-span-2 flex items-center justify-center p-8 bg-gray-50 first-load-animate" data-animation="fadeInRight">
                <div class="text-center text-gray-500">
                    <div class="text-6xl mb-4">💬</div>
                    <h3 class="text-xl font-medium text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 mb-2">Vos messages</h3>
                    <p>Sélectionnez une conversation pour commencer à discuter</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animer les éléments au premier chargement uniquement
        animateFirstLoad();
        
        // Rafraîchir les conversations toutes les 5 secondes (sans animation)
        const conversationsList = document.getElementById('conversations-list');
        if (conversationsList) {
            setInterval(refreshConversations, 5000);
        }
    });

    function animateFirstLoad() {
        const elements = document.querySelectorAll('.first-load-animate');
        elements.forEach((el, index) => {
            const animation = el.dataset.animation || 'fadeInUp';
            el.style.animation = `${animation} 0.6s ease-out forwards`;
            el.style.animationDelay = `${index * 0.1}s`;
        });
    }

    function refreshConversations() {
        fetch('/chat/conversations', {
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
                updateConversationsList(data.conversations);
            }
        })
        .catch(error => console.error('Erreur refresh conversations:', error));
    }

    function updateConversationsList(conversations) {
        const conversationsList = document.getElementById('conversations-list');
        if (!conversationsList) return;

        if (conversations.length === 0) {
            if (!document.getElementById('no-conversations')) {
                conversationsList.innerHTML = `
                    <div class="p-8 text-center text-gray-500" id="no-conversations">
                        <div class="text-4xl mb-4">💬</div>
                        <p>Aucune conversation</p>
                        <p class="text-sm mt-2">Commencez à discuter avec vos amis</p>
                    </div>
                `;
            }
            return;
        }

        let html = '';
        conversations.forEach((conv, index) => {
            const other = conv.participants.find(p => p.id != {{ auth()->id() }});
            const hasUnread = conv.unread_count > 0;
            const lastMessage = conv.last_message;
            
            html += `
                <a href="/chat/${conv.id}" 
                   class="flex items-center p-4 hover:bg-gradient-to-r hover:from-green-50 hover:to-blue-50 transition-all duration-300 relative ${hasUnread ? 'bg-gradient-to-r from-green-50 to-blue-50' : ''} conversation-item"
                   data-conversation-id="${conv.id}">
                    <div class="relative">
                        <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600">
                            <img src="${other.avatar_url}" 
                                 alt="${other.name}" 
                                 class="w-12 h-12 rounded-full object-cover border-2 border-white">
                        </div>
                        ${other.is_online ? '<span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>' : ''}
                    </div>
                    
                    <div class="ml-3 flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <h3 class="font-medium truncate ${hasUnread ? 'text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600' : 'text-gray-700'}">${other.name}</h3>
                            ${lastMessage ? `<span class="text-xs text-gray-500 ml-2 flex-shrink-0 last-message-time">${timeAgo(lastMessage.created_at)}</span>` : ''}
                        </div>
                        
                        ${lastMessage ? `
                            <p class="text-sm ${hasUnread ? 'text-gray-900 font-semibold' : 'text-gray-600'} truncate last-message-preview">
                                ${lastMessage.user_id == {{ auth()->id() }} ? '<span class="text-gray-400">Vous :</span>' : ''}
                                ${lastMessage.type == 'image' ? '<span class="text-gray-500"><i class="fas fa-image mr-1 text-green-600"></i> Photo</span>' : escapeHtml(lastMessage.content)}
                            </p>
                        ` : ''}
                    </div>
                    
                    ${hasUnread ? `
                        <div class="ml-2 flex-shrink-0 unread-badge">
                            <span class="inline-flex items-center justify-center min-w-[22px] h-5 px-1.5 text-xs font-bold text-white bg-gradient-to-r from-green-500 to-blue-500 rounded-full shadow-md">
                                ${conv.unread_count}
                            </span>
                        </div>
                    ` : ''}
                </a>
            `;
        });

        conversationsList.innerHTML = html;
    }

    function timeAgo(timestamp) {
        const date = new Date(timestamp);
        const now = new Date();
        const diff = Math.floor((now - date) / 1000);
        
        if (diff < 60) return 'à l\'instant';
        if (diff < 3600) return Math.floor(diff / 60) + 'm';
        if (diff < 86400) return Math.floor(diff / 3600) + 'h';
        return Math.floor(diff / 86400) + 'j';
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
</script>

<style>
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
    .unread-badge span {
        background: linear-gradient(135deg, #10b981 0%, #3b82f6 100%);
        box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3), 0 2px 4px -1px rgba(59, 130, 246, 0.2);
        transition: all 0.3s ease;
    }

    .unread-badge span:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 10px -1px rgba(16, 185, 129, 0.4), 0 4px 6px -1px rgba(59, 130, 246, 0.3);
    }

    /* Style pour les avatars */
    .rounded-full {
        border-radius: 9999px;
    }
    
    .object-cover {
        object-fit: cover;
    }
</style>
@endpush