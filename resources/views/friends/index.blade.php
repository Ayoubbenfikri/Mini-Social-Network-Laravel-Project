@extends('layouts.app')

@section('title', 'Mes amis')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <!-- Header avec onglets -->
        <div class="border-b border-gray-200">
            <div class="flex">
                <a href="{{ route('friends') }}" 
                   class="px-6 py-4 text-blue-600 border-b-2 border-blue-600 font-medium">
                    Mes amis
                </a>
                <a href="{{ route('friends.requests') }}" 
                   class="px-6 py-4 text-gray-500 hover:text-gray-700 font-medium">
                    Demandes reçues
                    @if(auth()->user()->friendRequests()->count() > 0)
                        <span class="ml-2 bg-red-500 text-white text-xs rounded-full px-2 py-1">
                            {{ auth()->user()->friendRequests()->count() }}
                        </span>
                    @endif
                </a>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="p-6">
            <h1 class="text-2xl font-bold mb-6">Mes amis ({{ $friends->total() }})</h1>
            
            <!-- Liste des amis -->
            <div id="friends-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                @forelse($friends as $friend)
                    <div class="friend-card border rounded-lg p-4 hover:shadow-md transition" data-id="{{ $friend->id }}">
                        <div class="flex items-center">
                            <img src="{{ $friend->avatar_url }}" 
                                 alt="{{ $friend->name }}" 
                                 class="w-16 h-16 rounded-full object-cover">
                            <div class="ml-4 flex-1">
                                <a href="{{ route('profile', $friend) }}" class="font-bold hover:text-blue-600">
                                    {{ $friend->name }}
                                </a>
                                <p class="text-sm text-gray-500">Ami</p>
                            </div>
                        </div>
                        
                        <div class="mt-4 flex justify-between">
                            <a href="{{ route('chat.start', $friend) }}" 
                               class="text-blue-600 hover:text-blue-700 text-sm">
                                <i class="fas fa-comment mr-1"></i> Message
                            </a>
                            
                            <button class="remove-friend-btn text-red-600 hover:text-red-700 text-sm"
                                    data-user-id="{{ $friend->id }}">
                                <i class="fas fa-user-minus mr-1"></i> Supprimer
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="text-gray-400 mb-4">
                            <i class="fas fa-user-friends text-6xl"></i>
                        </div>
                        <h3 class="text-xl font-medium text-gray-700 mb-2">Aucun ami pour le moment</h3>
                        <p class="text-gray-500 mb-6">Commencez à ajouter des amis pour voir leur contenu</p>
                    </div>
                @endforelse
            </div>
            
            <!-- Pagination des amis -->
            @if($friends->hasPages())
                <div class="mt-6 mb-8">
                    {{ $friends->links() }}
                </div>
            @endif

            <!-- SECTION SUGGESTIONS D'AMIS -->
            @if(isset($suggestedFriends) && $suggestedFriends->count() > 0)
            <div class="mt-8 pt-8 border-t border-gray-200">
                <h2 class="text-xl font-bold mb-6 flex items-center">
                    <i class="fas fa-user-friends text-blue-600 mr-2"></i>
                    Suggestions d'amis
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="suggestions-container">
                    @foreach($suggestedFriends as $suggested)
                    <div class="suggest-card border rounded-lg p-4 hover:shadow-md transition" id="suggest-{{ $suggested->id }}">
                        <div class="flex items-center">
                            <img src="{{ $suggested->avatar_url }}" 
                                 alt="{{ $suggested->name }}" 
                                 class="w-16 h-16 rounded-full object-cover">
                            <div class="ml-4 flex-1">
                                <a href="{{ route('profile', $suggested) }}" class="font-bold hover:text-blue-600">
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
                                    <!-- Demande déjà envoyée -->
                                    <div class="text-center">
                                        <span class="inline-block bg-yellow-100 text-yellow-800 px-4 py-2 rounded-lg text-sm w-full">
                                            <i class="fas fa-clock mr-1"></i> En attente
                                        </span>
                                        <button class="cancel-suggest-btn text-red-600 hover:text-red-700 text-xs mt-2 w-full"
                                                data-user-id="{{ $suggested->id }}">
                                            <i class="fas fa-times mr-1"></i> Annuler la demande
                                        </button>
                                    </div>
                                @elseif($receivedRequest)
                                    <!-- Demande reçue -->
                                    <div class="text-center">
                                        <span class="inline-block bg-blue-100 text-blue-800 px-4 py-2 rounded-lg text-sm w-full">
                                            <i class="fas fa-user-plus mr-1"></i> Demande reçue
                                        </span>
                                        <div class="flex space-x-2 mt-2">
                                            <button class="accept-request-btn bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs flex-1"
                                                    data-user-id="{{ $suggested->id }}">
                                                Accepter
                                            </button>
                                            <button class="reject-request-btn bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs flex-1"
                                                    data-user-id="{{ $suggested->id }}">
                                                Refuser
                                            </button>
                                        </div>
                                    </div>
                                @else
                                    <!-- Aucune relation -->
                                    <button class="add-suggest-btn bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm w-full transition"
                                            data-user-id="{{ $suggested->id }}">
                                        <i class="fas fa-user-plus mr-1"></i> Ajouter en ami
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
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        // ===== SUPPRIMER UN AMI =====
        document.querySelectorAll('.remove-friend-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                if (!confirm('Êtes-vous sûr de vouloir supprimer cet ami ?')) return;
                
                const userId = this.dataset.userId;
                const friendCard = this.closest('.friend-card');
                const originalText = this.innerHTML;
                
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                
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
                            
                            // Vérifier s'il reste des amis
                            const container = document.getElementById('friends-container');
                            if (container.children.length === 0) {
                                container.innerHTML = `
                                    <div class="col-span-full text-center py-12">
                                        <div class="text-gray-400 mb-4">
                                            <i class="fas fa-user-friends text-6xl"></i>
                                        </div>
                                        <h3 class="text-xl font-medium text-gray-700 mb-2">Aucun ami pour le moment</h3>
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
        
        // ===== GESTION DES SUGGESTIONS D'AMIS =====
        // Utiliser la délégation d'événements pour capturer tous les clics
        document.addEventListener('click', function(e) {
            
            // === AJOUTER UN AMI ===
            if (e.target.closest('.add-suggest-btn')) {
                e.preventDefault();
                const btn = e.target.closest('.add-suggest-btn');
                const actionDiv = btn.closest('.friend-action');
                const userId = actionDiv.dataset.userId;
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi...';
                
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
                        // Remplacer par le statut "En attente" + bouton annuler
                        actionDiv.innerHTML = `
                            <div class="text-center">
                                <span class="inline-block bg-yellow-100 text-yellow-800 px-4 py-2 rounded-lg text-sm w-full">
                                    <i class="fas fa-clock mr-1"></i> En attente
                                </span>
                                <button class="cancel-suggest-btn text-red-600 hover:text-red-700 text-xs mt-2 w-full"
                                        data-user-id="${userId}">
                                    <i class="fas fa-times mr-1"></i> Annuler la demande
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
            
            // === ANNULER UNE DEMANDE ===
            if (e.target.closest('.cancel-suggest-btn')) {
                e.preventDefault();
                const btn = e.target.closest('.cancel-suggest-btn');
                const actionDiv = btn.closest('.friend-action');
                const userId = actionDiv.dataset.userId;
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Annulation...';
                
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
                        // Remplacer par le bouton d'ajout
                        actionDiv.innerHTML = `
                            <button class="add-suggest-btn bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm w-full transition"
                                    data-user-id="${userId}">
                                <i class="fas fa-user-plus mr-1"></i> Ajouter en ami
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
            
            // === ACCEPTER UNE DEMANDE ===
            if (e.target.closest('.accept-request-btn')) {
                e.preventDefault();
                const btn = e.target.closest('.accept-request-btn');
                const actionDiv = btn.closest('.friend-action');
                const userId = actionDiv.dataset.userId;
                const suggestCard = btn.closest('.suggest-card');
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                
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
                        // Faire disparaître la suggestion avec animation
                        suggestCard.style.transition = 'all 0.3s ease';
                        suggestCard.style.opacity = '0';
                        suggestCard.style.transform = 'scale(0.8)';
                        
                        setTimeout(() => {
                            suggestCard.remove();
                            
                            // Vérifier s'il reste des suggestions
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
            
            // === REFUSER UNE DEMANDE ===
            if (e.target.closest('.reject-request-btn')) {
                e.preventDefault();
                const btn = e.target.closest('.reject-request-btn');
                const actionDiv = btn.closest('.friend-action');
                const userId = actionDiv.dataset.userId;
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                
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
                        // Remplacer par le bouton d'ajout
                        actionDiv.innerHTML = `
                            <button class="add-suggest-btn bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm w-full transition"
                                    data-user-id="${userId}">
                                <i class="fas fa-user-plus mr-1"></i> Ajouter en ami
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
    });
</script>
@endpush