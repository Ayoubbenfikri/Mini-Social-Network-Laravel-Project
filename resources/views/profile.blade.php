@extends('layouts.app')

@section('title', 'Profil de ' . $user->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
    <!-- Cover Image avec animation -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-6 animate-fade-in-up">
        <div class="h-64 bg-gradient-to-r from-green-600 to-blue-600 relative">
            @if($user->cover)
                <img src="{{ asset('storage/' . $user->cover) }}" 
                     alt="Cover" 
                     class="w-full h-full object-cover">
            @endif
            
            <!-- Avatar avec animation -->
            <div class="absolute -bottom-16 left-8 animate-scale-in">
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-green-600 to-blue-600 rounded-full blur-md opacity-75 animate-pulse"></div>
                    <img src="{{ $user->avatar_url }}" 
                         alt="{{ $user->name }}" 
                         class="relative w-32 h-32 rounded-full border-4 border-white shadow-lg object-cover">
                    @if(auth()->id() == $user->id)
                        <a href="{{ route('profile.edit') }}" 
                           class="absolute bottom-0 right-0 bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white rounded-full w-8 h-8 flex items-center justify-center transition-all duration-300 transform hover:scale-110">
                            <i class="fas fa-pencil-alt text-sm"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Profile Info -->
        <div class="pt-20 pb-6 px-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 animate-fade-in-left">{{ $user->name }}</h1>
                    <p class="text-gray-600 mt-1 animate-fade-in-left delay-100">{{ $user->email }}</p>
                    @if($user->city)
                        <p class="text-gray-500 text-sm mt-1 animate-fade-in-left delay-200">
                            <i class="fas fa-map-marker-alt mr-1 text-green-600"></i> {{ $user->city }}
                        </p>
                    @endif
                    @if($user->bio)
                        <p class="text-gray-700 mt-3 whitespace-pre-line animate-fade-in-left delay-300">{{ $user->bio }}</p>
                    @endif
                </div>
                
                @if(auth()->id() == $user->id)
                    <a href="{{ route('profile.edit') }}" 
                       class="bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white px-6 py-2 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg animate-fade-in-right">
                        Modifier le profil
                    </a>
                @else
                    <div class="friend-action animate-fade-in-right" data-user-id="{{ $user->id }}">
                        @if($isFriend)
                            <form action="{{ route('friends.remove', $user) }}" method="POST" class="remove-friend-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg">
                                    Supprimer l'ami
                                </button>
                            </form>
                        @elseif($receivedRequest)
                            <div class="flex space-x-2">
                                <button class="accept-request bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white px-6 py-2 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                        data-user-id="{{ $user->id }}">
                                    Accepter
                                </button>
                                <button class="reject-request bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                        data-user-id="{{ $user->id }}">
                                    Refuser
                                </button>
                            </div>
                        @elseif($sentRequest)
                            <button class="cancel-request-btn bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-2 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                    data-user-id="{{ $user->id }}">
                                <i class="fas fa-times mr-1"></i> Annuler la demande
                            </button>
                        @else
                            <button class="add-friend-btn bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white px-6 py-2 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                    data-user-id="{{ $user->id }}">
                                Ajouter en ami
                            </button>
                        @endif
                    </div>
                @endif
            </div>
            
            <!-- Stats avec animations -->
            <div class="flex space-x-8 mt-6">
                <div class="text-center animate-fade-in-up delay-200">
                    <div class="font-bold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">{{ $posts->total() }}</div>
                    <div class="text-sm text-gray-600">Publications</div>
                </div>
                <div class="text-center animate-fade-in-up delay-400">
                    <div class="font-bold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">{{ $user->getFriendsCount() }}</div>
                    <div class="text-sm text-gray-600">Amis</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Publications avec animations -->
    <div class="bg-white rounded-lg shadow-sm p-6 animate-fade-in-up">
        <h2 class="text-xl font-bold mb-6 text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Publications</h2>
        
        @forelse($posts as $index => $post)
            <div class="border-b last:border-0 pb-6 mb-6 {{ $index == 0 ? 'animate-scale-in' : 'animate-fade-in-up' }} delay-{{ min($index * 100, 800) }}">
                <!-- En-tête du post avec boutons d'action -->
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center">
                        <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600 mr-3">
                            <img src="{{ $post->user->avatar_url }}" 
                                 alt="{{ $post->user->name }}" 
                                 class="w-10 h-10 rounded-full object-cover border-2 border-white">
                        </div>
                        <div class="ml-3">
                            <a href="{{ route('profile', $post->user) }}" class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-500 hover:to-blue-500 transition-all duration-300">
                                {{ $post->user->name }}
                            </a>
                            <div class="flex items-center text-xs text-gray-500">
                                <span>{{ $post->time_ago }}</span>
                                <span class="mx-2">•</span>
                                @if($post->privacy == 'public')
                                    <i class="fas fa-globe text-green-600"></i>
                                @elseif($post->privacy == 'friends')
                                    <i class="fas fa-user-friends text-blue-600"></i>
                                @else
                                    <i class="fas fa-lock text-gray-600"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Boutons Modifier/Supprimer (seulement pour le propriétaire) -->
                    @if(auth()->id() == $user->id)
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="text-gray-500 hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r hover:from-green-600 hover:to-blue-600 p-2 transition-all duration-300">
                            <i class="fas fa-ellipsis-h text-xl"></i>
                        </button>
                        <div x-show="open" @click.away="open = false" 
                             class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10 border-t-4 border-transparent border-t-green-600">
                            <a href="{{ route('posts.edit', $post) }}" class="block px-4 py-2 text-gray-700 hover:text-green-600 hover:bg-green-50 transition">
                                <i class="fas fa-edit ml-2"></i> Modifier
                            </a>
                          <form action="{{ route('posts.destroy', $post) }}" method="POST" class="delete-post-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="block w-full text-right px-4 py-2 text-red-600 hover:bg-red-50 transition">
                                    <i class="fas fa-trash ml-2"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif
                </div>
                
                <!-- Contenu du post -->
                <p class="text-gray-800 mb-3 whitespace-pre-line">{{ $post->content }}</p>
                
                @if($post->image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $post->image) }}" 
                             alt="Post image" 
                             class="rounded-lg max-h-96 w-full object-cover cursor-pointer hover:opacity-90 transition"
                             onclick="openImageModal('{{ asset('storage/' . $post->image) }}')">
                    </div>
                @endif
                
                @if($post->video)
                    <div class="mb-3">
                        <video controls class="rounded-lg max-h-96 w-full bg-black">
                            <source src="{{ asset('storage/' . $post->video) }}" type="video/mp4">
                            Votre navigateur ne supporte pas la lecture de vidéos.
                        </video>
                    </div>
                @endif
                
                <!-- Statistiques -->
                <div class="flex items-center text-sm text-gray-500">
                    <i class="fas fa-heart text-red-500 mr-1"></i>
                    <span class="mr-4">{{ $post->likes->count() }} j'aime</span>
                    <i class="fas fa-comment mr-1 text-green-600"></i>
                    <span>{{ $post->comments->count() }} commentaires</span>
                </div>
                
                <!-- Lien vers la publication -->
                <div class="mt-2">
                  
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center py-8 animate-scale-in">Aucune publication pour le moment</p>
        @endforelse
        
        <div class="mt-4">
            {{ $posts->links() }}
        </div>
    </div>
</div>

<!-- Modal pour afficher les images en grand -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden items-center justify-center" onclick="closeImageModal()">
    <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300">&times;</button>
    <img id="modalImage" src="" alt="Image agrandie" class="max-h-screen max-w-screen p-4">
</div>
@endsection

@push('scripts')
<script>
    // ===== GESTION DES DEMANDES D'AMIS (AJAX) =====
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        // Ajouter un ami
        document.querySelectorAll('.add-friend-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const actionDiv = this.closest('.friend-action');
                const userId = actionDiv.dataset.userId;
                const originalText = this.innerHTML;
                
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi...';
                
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
                            <button class="cancel-request-btn bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-2 rounded-lg transition"
                                    data-user-id="${userId}">
                                <i class="fas fa-times mr-1"></i> Annuler la demande
                            </button>
                        `;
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
        
        // Annuler une demande
        document.querySelectorAll('.cancel-request-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const actionDiv = this.closest('.friend-action');
                const userId = actionDiv.dataset.userId;
                const originalText = this.innerHTML;
                
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Annulation...';
                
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
                            <button class="add-friend-btn bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white px-6 py-2 rounded-lg transition"
                                    data-user-id="${userId}">
                                Ajouter en ami
                            </button>
                        `;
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
        
        // Accepter une demande
        document.querySelectorAll('.accept-request').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const actionDiv = this.closest('.friend-action');
                const userId = actionDiv.dataset.userId;
                const originalText = this.innerHTML;
                
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Acceptation...';
                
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
                        actionDiv.innerHTML = `
                            <form action="/friends/${userId}/remove" method="POST" class="remove-friend-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition">
                                    Supprimer l'ami
                                </button>
                            </form>
                        `;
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
        
        // Refuser une demande
        document.querySelectorAll('.reject-request').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const actionDiv = this.closest('.friend-action');
                const userId = actionDiv.dataset.userId;
                const originalText = this.innerHTML;
                
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Refus...';
                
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
                            <button class="add-friend-btn bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white px-6 py-2 rounded-lg transition"
                                    data-user-id="${userId}">
                                Ajouter en ami
                            </button>
                        `;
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
    });

    // ===== MODAL POUR LES IMAGES =====
    function openImageModal(src) {
        document.getElementById('modalImage').src = src;
        document.getElementById('imageModal').classList.remove('hidden');
        document.getElementById('imageModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeImageModal() {
        document.getElementById('imageModal').classList.add('hidden');
        document.getElementById('imageModal').classList.remove('flex');
        document.body.style.overflow = 'auto';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageModal();
        }
    });
</script>

<style>
    #imageModal {
        transition: opacity 0.3s ease;
    }

    /* Animations */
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

    /* Classes d'animation */
    .animate-fade-in-up {
        animation: fadeInUp 0.8s ease-out forwards;
    }

    .animate-fade-in-left {
        animation: fadeInLeft 0.8s ease-out forwards;
    }

    .animate-fade-in-right {
        animation: fadeInRight 0.8s ease-out forwards;
    }

    .animate-scale-in {
        animation: scaleIn 0.6s ease-out forwards;
    }

    /* Délais d'animation */
    .delay-100 {
        animation-delay: 0.1s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .delay-200 {
        animation-delay: 0.2s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .delay-300 {
        animation-delay: 0.3s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .delay-400 {
        animation-delay: 0.4s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .delay-500 {
        animation-delay: 0.5s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .delay-600 {
        animation-delay: 0.6s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .delay-700 {
        animation-delay: 0.7s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .delay-800 {
        animation-delay: 0.8s;
        opacity: 0;
        animation-fill-mode: forwards;
    }
</style>
@endpush