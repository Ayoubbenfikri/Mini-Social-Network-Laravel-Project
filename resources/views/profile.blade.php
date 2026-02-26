@extends('layouts.app')

@section('title', 'Profil de ' . $user->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
    <!-- Cover Image -->
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="h-64 bg-gradient-to-r from-blue-500 to-purple-600 relative">
            @if($user->cover)
                <img src="{{ asset('storage/' . $user->cover) }}" 
                     alt="Cover" 
                     class="w-full h-full object-cover">
            @endif
            
            <!-- Avatar -->
            <div class="absolute -bottom-16 left-8">
                <div class="relative">
                    <img src="{{ $user->avatar_url }}" 
                         alt="{{ $user->name }}" 
                         class="w-32 h-32 rounded-full border-4 border-white shadow-lg object-cover">
                    @if(auth()->id() == $user->id)
                        <a href="{{ route('profile.edit') }}" 
                           class="absolute bottom-0 right-0 bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center hover:bg-blue-700 transition">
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
                    <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
                    <p class="text-gray-600 mt-1">{{ $user->email }}</p>
                    @if($user->city)
                        <p class="text-gray-500 text-sm mt-1">
                            <i class="fas fa-map-marker-alt mr-1"></i> {{ $user->city }}
                        </p>
                    @endif
                    @if($user->bio)
                        <p class="text-gray-700 mt-3 whitespace-pre-line">{{ $user->bio }}</p>
                    @endif
                </div>
                
                @if(auth()->id() == $user->id)
                    <a href="{{ route('profile.edit') }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                        Modifier le profil
                    </a>
                @else
                    <div class="friend-action" data-user-id="{{ $user->id }}">
                        @if($isFriend)
                            <form action="{{ route('friends.remove', $user) }}" method="POST" class="remove-friend-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition">
                                    Supprimer l'ami
                                </button>
                            </form>
                        @elseif($receivedRequest)
                            <div class="flex space-x-2">
                                <button class="accept-request bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition"
                                        data-user-id="{{ $user->id }}">
                                    Accepter
                                </button>
                                <button class="reject-request bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition"
                                        data-user-id="{{ $user->id }}">
                                    Refuser
                                </button>
                            </div>
                        @elseif($sentRequest)
                            <button class="cancel-request-btn bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-2 rounded-lg transition"
                                    data-user-id="{{ $user->id }}">
                                <i class="fas fa-times mr-1"></i> Annuler la demande
                            </button>
                        @else
                            <button class="add-friend-btn bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition"
                                    data-user-id="{{ $user->id }}">
                                Ajouter en ami
                            </button>
                        @endif
                    </div>
                @endif
            </div>
            
            <!-- Stats -->
            <div class="flex space-x-8 mt-6">
                <div class="text-center">
                    <div class="font-bold text-xl">{{ $posts->total() }}</div>
                    <div class="text-gray-600 text-sm">Publications</div>
                </div>
                <div class="text-center">
                    <div class="font-bold">{{ $user->getFriendsCount() }}</div>
                    <div class="text-gray-600 text-sm">Amis</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Publications -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-6">Publications</h2>
        
        @forelse($posts as $post)
            <div class="border-b last:border-0 pb-6 mb-6">
                <div class="flex items-center mb-3">
                    <img src="{{ $post->user->avatar_url }}" 
                         alt="{{ $post->user->name }}" 
                         class="w-10 h-10 rounded-full object-cover">
                    <div class="ml-3">
                        <a href="{{ route('profile', $post->user) }}" class="font-bold hover:text-blue-600">
                            {{ $post->user->name }}
                        </a>
                        <p class="text-xs text-gray-500">{{ $post->time_ago }}</p>
                    </div>
                </div>
                
                <p class="text-gray-800 mb-3 whitespace-pre-line">{{ $post->content }}</p>
                
                @if($post->image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $post->image) }}" 
                             alt="Post image" 
                             class="rounded-lg max-h-96 w-full object-cover cursor-pointer hover:opacity-95 transition"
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
                
                <div class="flex items-center text-sm text-gray-500">
                    <i class="fas fa-heart text-red-500 mr-1"></i>
                    <span class="mr-4">{{ $post->likes->count() }} j'aime</span>
                    <i class="fas fa-comment mr-1"></i>
                    <span>{{ $post->comments->count() }} commentaires</span>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center py-8">Aucune publication pour le moment</p>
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
                            <button class="add-friend-btn bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition"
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
                            <button class="add-friend-btn bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition"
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
</style>
@endpush