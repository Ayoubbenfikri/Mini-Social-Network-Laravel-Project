@extends('layouts.app')

@section('title', 'Mes amis')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-sm overflow-hidden first-load-animate" data-animation="fadeInUp">
        <!-- Header avec onglets -->
        <div class="border-b border-gray-200">
            <div class="flex">
                <a href="{{ route('friends') }}" 
                   class="px-6 py-4 text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 border-b-2 border-green-600 font-medium transition-all duration-300 hover:from-green-500 hover:to-blue-500">
                    Mes amis
                </a>
                <a href="{{ route('friends.requests') }}" 
                   class="px-6 py-4 text-gray-500 hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r hover:from-green-600 hover:to-blue-600 font-medium transition-all duration-300">
                    Demandes reçues
                    @if(auth()->user()->friendRequests()->count() > 0)
                        <span class="ml-2 bg-gradient-to-r from-green-500 to-blue-500 text-white text-xs rounded-full px-2 py-1 shadow-md">
                            {{ auth()->user()->friendRequests()->count() }}
                        </span>
                    @endif
                </a>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="p-6">
            <h1 class="text-2xl font-bold mb-6 text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 first-load-animate" data-animation="fadeInLeft">Mes amis ({{ $friends->total() }})</h1>
            
            <!-- Liste des amis -->
            <div id="friends-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                @forelse($friends as $index => $friend)
                    <div class="friend-card border border-gray-200 rounded-lg p-4 hover:shadow-lg transition-all duration-300 transform hover:scale-105 first-load-animate" 
                         data-animation="fadeInUp" 
                         style="animation-delay: {{ $index * 0.1 }}s"
                         data-id="{{ $friend->id }}">
                        <div class="flex items-center">
                            <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600">
                                <img src="{{ $friend->avatar_url }}" 
                                     alt="{{ $friend->name }}" 
                                     class="w-16 h-16 rounded-full object-cover border-2 border-white">
                            </div>
                            <div class="ml-4 flex-1">
                                <a href="{{ route('profile', $friend) }}" class="font-bold text-gray-800 hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r hover:from-green-600 hover:to-blue-600 transition-all duration-300">
                                    {{ $friend->name }}
                                </a>
                                <p class="text-sm text-gray-500">Ami</p>
                            </div>
                        </div>
                        
                        <div class="mt-4 flex justify-between">
                            <a href="{{ route('chat.start', $friend) }}" 
                               class="text-gray-600 hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r hover:from-green-600 hover:to-blue-600 text-sm transition-all duration-300 flex items-center">
                                <span class="mr-1 text-green-600">💬</span> Message
                            </a>
                            
                            <button class="remove-friend-btn text-gray-600 hover:text-red-600 text-sm transition-all duration-300 flex items-center"
                                    data-user-id="{{ $friend->id }}">
                                <span class="mr-1">🗑️</span> Supprimer
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 first-load-animate" data-animation="scaleIn">
                        <div class="text-gray-400 mb-4 text-6xl animate-float">👥</div>
                        <h3 class="text-xl font-medium text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 mb-2">Aucun ami pour le moment</h3>
                        <p class="text-gray-500 mb-6">Commencez à ajouter des amis pour voir leur contenu</p>
                    </div>
                @endforelse
            </div>
            
            <!-- Pagination -->
            @if($friends->hasPages())
                <div class="mt-6 mb-8">
                    {{ $friends->links() }}
                </div>
            @endif

            <!-- Suggestions d'amis -->
            @if(isset($suggestedFriends) && $suggestedFriends->count() > 0)
            <div class="mt-8 pt-8 border-t border-gray-200 first-load-animate" data-animation="fadeInUp">
                <h2 class="text-xl font-bold mb-6 flex items-center text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">
                    <span class="mr-2 text-green-600">👥</span>
                    Suggestions d'amis
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="suggestions-container">
                    @foreach($suggestedFriends as $index => $suggested)
                    <div class="suggest-card border border-gray-200 rounded-lg p-4 hover:shadow-lg transition-all duration-300 transform hover:scale-105 first-load-animate" 
                         data-animation="fadeInUp" 
                         style="animation-delay: {{ $index * 0.1 }}s"
                         id="suggest-{{ $suggested->id }}">
                        <div class="flex items-center">
                            <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600">
                                <img src="{{ $suggested->avatar_url }}" 
                                     alt="{{ $suggested->name }}" 
                                     class="w-16 h-16 rounded-full object-cover border-2 border-white">
                            </div>
                            <div class="ml-4 flex-1">
                                <a href="{{ route('profile', $suggested) }}" class="font-bold text-gray-800 hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r hover:from-green-600 hover:to-blue-600 transition-all duration-300">
                                    {{ $suggested->name }}
                                </a>
                                <p class="text-sm text-gray-500">{{ $suggested->friends()->count() }} amis communs</p>
                            </div>
                        </div>
                        
                        <div class="mt-4 flex justify-center">
                            <div class="friend-action w-full" data-user-id="{{ $suggested->id }}">
                                @php
                                    $sentRequest = \App\Models\Friend::where('user_id', auth()->id())
                                                        ->where('friend_id', $suggested->id)
                                                        ->where('status', 'pending')
                                                        ->first();
                                    $receivedRequest = \App\Models\Friend::where('user_id', $suggested->id)
                                                        ->where('friend_id', auth()->id())
                                                        ->where('status', 'pending')
                                                        ->first();
                                @endphp
                                
                                @if($sentRequest)
                                    <div class="text-center">
                                        <span class="inline-block bg-gradient-to-r from-yellow-400 to-yellow-500 text-white px-4 py-2 rounded-lg text-sm w-full shadow-md">
                                            <span class="mr-1 animate-pulse">⏳</span> En attente
                                        </span>
                                        <button class="cancel-suggest-btn text-red-600 hover:text-red-700 text-xs mt-2 w-full transition-all duration-300 hover:scale-105"
                                                data-user-id="{{ $suggested->id }}">
                                            <span class="mr-1">✕</span> Annuler
                                        </button>
                                    </div>
                                @elseif($receivedRequest)
                                    <div class="text-center">
                                        <span class="inline-block bg-gradient-to-r from-blue-400 to-blue-500 text-white px-4 py-2 rounded-lg text-sm w-full shadow-md">
                                            <span class="mr-1">📨</span> Demande reçue
                                        </span>
                                        <div class="flex space-x-2 mt-2">
                                            <button class="accept-request-btn bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-3 py-1 rounded text-xs flex-1 transition-all duration-300 transform hover:scale-105 shadow-md"
                                                    data-user-id="{{ $suggested->id }}">
                                                ✓ Accepter
                                            </button>
                                            <button class="reject-request-btn bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-3 py-1 rounded text-xs flex-1 transition-all duration-300 transform hover:scale-105 shadow-md"
                                                    data-user-id="{{ $suggested->id }}">
                                                ✕ Refuser
                                            </button>
                                        </div>
                                    </div>
                                @else
                                    <button class="add-suggest-btn bg-gradient-to-r from-green-500 to-blue-500 hover:from-green-600 hover:to-blue-600 text-white px-4 py-2 rounded-lg text-sm w-full transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                            data-user-id="{{ $suggested->id }}">
                                        <span class="mr-1">➕</span> Ajouter
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animer les éléments au premier chargement
        animateFirstLoad();
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        // Supprimer un ami
        document.querySelectorAll('.remove-friend-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                if (!confirm('Êtes-vous sûr de vouloir supprimer cet ami ?')) return;
                
                const userId = this.dataset.userId;
                const friendCard = this.closest('.friend-card');
                const originalText = this.innerHTML;
                
                this.disabled = true;
                this.innerHTML = '<span class="mr-1 animate-spin inline-block">⏳</span>';
                
                fetch(`/friends/${userId}/remove`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        friendCard.style.transition = 'all 0.3s ease';
                        friendCard.style.opacity = '0';
                        friendCard.style.transform = 'scale(0.8)';
                        
                        setTimeout(() => {
                            friendCard.remove();
                            
                            const container = document.getElementById('friends-container');
                            if (container.children.length === 0) {
                                container.innerHTML = `
                                    <div class="col-span-full text-center py-12">
                                        <div class="text-gray-400 mb-4 text-6xl">👥</div>
                                        <h3 class="text-xl font-medium text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 mb-2">Aucun ami pour le moment</h3>
                                        <p class="text-gray-500 mb-6">Commencez à ajouter des amis pour voir leur contenu</p>
                                    </div>
                                `;
                            }
                        }, 300);
                    } else {
                        alert('Erreur: ' + data.message);
                        this.disabled = false;
                        this.innerHTML = originalText;
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur de connexion');
                    this.disabled = false;
                    this.innerHTML = originalText;
                });
            });
        });
        
        // Gestion des suggestions
        document.addEventListener('click', function(e) {
            
            // Ajouter un ami
            if (e.target.closest('.add-suggest-btn')) {
                e.preventDefault();
                const btn = e.target.closest('.add-suggest-btn');
                const actionDiv = btn.closest('.friend-action');
                const userId = actionDiv.dataset.userId;
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = '<span class="mr-1 animate-spin inline-block">⏳</span> Envoi...';
                
                fetch(`/friends/${userId}/add`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        actionDiv.innerHTML = `
                            <div class="text-center">
                                <span class="inline-block bg-gradient-to-r from-yellow-400 to-yellow-500 text-white px-4 py-2 rounded-lg text-sm w-full shadow-md">
                                    <span class="mr-1 animate-pulse">⏳</span> En attente
                                </span>
                                <button class="cancel-suggest-btn text-red-600 hover:text-red-700 text-xs mt-2 w-full transition-all duration-300 hover:scale-105"
                                        data-user-id="${userId}">
                                    <span class="mr-1">✕</span> Annuler
                                </button>
                            </div>
                        `;
                    } else {
                        alert('Erreur: ' + data.message);
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur de connexion');
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
            }
            
            // Annuler une demande
            if (e.target.closest('.cancel-suggest-btn')) {
                e.preventDefault();
                const btn = e.target.closest('.cancel-suggest-btn');
                const actionDiv = btn.closest('.friend-action');
                const userId = actionDiv.dataset.userId;
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = '<span class="mr-1 animate-spin inline-block">⏳</span> Annulation...';
                
                fetch(`/friends/${userId}/reject`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        actionDiv.innerHTML = `
                            <button class="add-suggest-btn bg-gradient-to-r from-green-500 to-blue-500 hover:from-green-600 hover:to-blue-600 text-white px-4 py-2 rounded-lg text-sm w-full transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                    data-user-id="${userId}">
                                <span class="mr-1">➕</span> Ajouter
                            </button>
                        `;
                    } else {
                        alert('Erreur: ' + data.message);
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur de connexion');
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
            }
            
            // Accepter une demande
            if (e.target.closest('.accept-request-btn')) {
                e.preventDefault();
                const btn = e.target.closest('.accept-request-btn');
                const actionDiv = btn.closest('.friend-action');
                const userId = actionDiv.dataset.userId;
                const suggestCard = btn.closest('.suggest-card');
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = '<span class="mr-1 animate-spin inline-block">⏳</span>';
                
                fetch(`/friends/${userId}/accept`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        suggestCard.style.transition = 'all 0.3s ease';
                        suggestCard.style.opacity = '0';
                        suggestCard.style.transform = 'scale(0.8)';
                        
                        setTimeout(() => {
                            suggestCard.remove();
                            
                            const container = document.getElementById('suggestions-container');
                            if (container && container.children.length === 0) {
                                container.innerHTML = '<p class="text-gray-500 text-center py-4">Aucune suggestion pour le moment</p>';
                            }
                        }, 300);
                    } else {
                        alert('Erreur: ' + data.message);
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur de connexion');
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
            }
            
            // Refuser une demande
            if (e.target.closest('.reject-request-btn')) {
                e.preventDefault();
                const btn = e.target.closest('.reject-request-btn');
                const actionDiv = btn.closest('.friend-action');
                const userId = actionDiv.dataset.userId;
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = '<span class="mr-1 animate-spin inline-block">⏳</span>';
                
                fetch(`/friends/${userId}/reject`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        actionDiv.innerHTML = `
                            <button class="add-suggest-btn bg-gradient-to-r from-green-500 to-blue-500 hover:from-green-600 hover:to-blue-600 text-white px-4 py-2 rounded-lg text-sm w-full transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                    data-user-id="${userId}">
                                <span class="mr-1">➕</span> Ajouter
                            </button>
                        `;
                    } else {
                        alert('Erreur: ' + data.message);
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur de connexion');
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
            }
        });
        
        function animateFirstLoad() {
            const elements = document.querySelectorAll('.first-load-animate');
            elements.forEach((el, index) => {
                const animation = el.dataset.animation || 'fadeInUp';
                el.style.animation = `${animation} 0.6s ease-out forwards`;
                if (!el.style.animationDelay) {
                    el.style.animationDelay = `${index * 0.1}s`;
                }
            });
        }
    });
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

    @keyframes float {
        0% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-10px);
        }
        100% {
            transform: translateY(0px);
        }
    }

    /* Classes d'animation */
    .first-load-animate {
        opacity: 0;
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out forwards;
    }

    .animate-fade-in-left {
        animation: fadeInLeft 0.6s ease-out forwards;
    }

    .animate-fade-in-right {
        animation: fadeInRight 0.6s ease-out forwards;
    }

    .animate-scale-in {
        animation: scaleIn 0.6s ease-out forwards;
    }

    .animate-float {
        animation: float 3s ease-in-out infinite;
    }

    /* Effets de survol */
    .hover\:scale-105:hover {
        transform: scale(1.05);
    }

    .hover\:shadow-lg:hover {
        box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.2), 0 8px 10px -6px rgba(59, 130, 246, 0.2);
    }

    /* Délais d'animation */
    .delay-100 { animation-delay: 0.1s; }
    .delay-200 { animation-delay: 0.2s; }
    .delay-300 { animation-delay: 0.3s; }
    .delay-400 { animation-delay: 0.4s; }
    .delay-500 { animation-delay: 0.5s; }
    .delay-600 { animation-delay: 0.6s; }
    .delay-700 { animation-delay: 0.7s; }
    .delay-800 { animation-delay: 0.8s; }
</style>
@endpush