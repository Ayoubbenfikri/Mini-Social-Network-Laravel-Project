@extends('layouts.app')

@section('title', 'Demandes d\'amitié')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Demandes d'amitié -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h1 class="text-2xl font-bold mb-6">Demandes d'amitié</h1>
        
        <div id="requests-container">
            @forelse($requests as $request)
                <div class="flex items-center justify-between border-b py-4" id="request-{{ $request->user->id }}">
                    <div class="flex items-center">
                        <img src="{{ $request->user->avatar_url }}" 
                             alt="{{ $request->user->name }}" 
                             class="w-12 h-12 rounded-full object-cover">
                        <div class="ml-4">
                            <a href="{{ route('profile', $request->user) }}" class="font-bold hover:text-blue-600">
                                {{ $request->user->name }}
                            </a>
                            <p class="text-sm text-gray-500">Demande reçue il y a {{ $request->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    
                    <div class="flex space-x-2">
                        <button class="accept-request bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition"
                                data-user-id="{{ $request->user->id }}">
                            Accepter
                        </button>
                        
                        <button class="reject-request bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition"
                                data-user-id="{{ $request->user->id }}">
                            Refuser
                        </button>
                    </div>
                </div>
            @empty
                <div id="no-requests" class="text-gray-500 text-center py-12">
                    <div class="text-6xl mb-4">👥</div>
                    <p class="text-xl mb-2">Aucune demande d'amitié</p>
                    <p class="text-gray-400">Vous n'avez pas de demandes en attente pour le moment</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Suggestions d'amis -->
    @if(isset($suggestedFriends) && $suggestedFriends->count() > 0)
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-6 flex items-center">
            <i class="fas fa-user-friends text-blue-600 mr-2"></i>
            Suggestions d'amis
        </h2>
        
        <div class="space-y-4">
            @foreach($suggestedFriends as $suggested)
            <div class="flex items-center justify-between border-b pb-4 last:border-0 last:pb-0" id="suggest-{{ $suggested->id }}">
                <div class="flex items-center">
                    <img src="{{ $suggested->avatar_url }}" 
                         alt="{{ $suggested->name }}" 
                         class="w-12 h-12 rounded-full object-cover">
                    <div class="ml-4">
                        <a href="{{ route('profile', $suggested) }}" class="font-bold hover:text-blue-600">
                            {{ $suggested->name }}
                        </a>
                        <p class="text-sm text-gray-500">{{ $suggested->friends()->count() }} amis communs</p>
                    </div>
                </div>
                
                <div class="friend-action" data-user-id="{{ $suggested->id }}">
                    @php
                        // Vérifier l'état de la relation
                        $sentRequest = \App\Models\Friend::where('user_id', auth()->id())
                                            ->where('friend_id', $suggested->id)
                                            ->where('status', 'pending')
                                            ->first();
                    @endphp
                    
                    @if($sentRequest)
                        <button class="cancel-suggest-btn text-yellow-600 hover:text-yellow-700 text-sm" 
                                data-user-id="{{ $suggested->id }}"
                                title="Annuler la demande">
                            <i class="fas fa-times"></i> Annuler
                        </button>
                    @else
                        <button class="add-suggest-btn text-blue-600 hover:text-blue-700 text-sm" 
                                data-user-id="{{ $suggested->id }}"
                                title="Ajouter en ami">
                            <i class="fas fa-user-plus"></i> Ajouter
                        </button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const requestsContainer = document.getElementById('requests-container');
        
        // ===== GESTION DES DEMANDES D'AMITIÉ =====
        
        // Accepter une demande
        document.querySelectorAll('.accept-request').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const userId = this.dataset.userId;
                const requestDiv = document.getElementById(`request-${userId}`);
                const originalText = this.innerHTML;
                
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                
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
                        requestDiv.style.transition = 'all 0.3s ease';
                        requestDiv.style.opacity = '0';
                        requestDiv.style.transform = 'translateX(20px)';
                        
                        setTimeout(() => {
                            requestDiv.remove();
                            
                            if (requestsContainer.children.length === 0) {
                                requestsContainer.innerHTML = `
                                    <div id="no-requests" class="text-gray-500 text-center py-12">
                                        <div class="text-6xl mb-4">👥</div>
                                        <p class="text-xl mb-2">Aucune demande d'amitié</p>
                                        <p class="text-gray-400">Vous n'avez pas de demandes en attente pour le moment</p>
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
        
        // Refuser une demande
        document.querySelectorAll('.reject-request').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const userId = this.dataset.userId;
                const requestDiv = document.getElementById(`request-${userId}`);
                const originalText = this.innerHTML;
                
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                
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
                        requestDiv.style.transition = 'all 0.3s ease';
                        requestDiv.style.opacity = '0';
                        requestDiv.style.transform = 'translateX(-20px)';
                        
                        setTimeout(() => {
                            requestDiv.remove();
                            
                            if (requestsContainer.children.length === 0) {
                                requestsContainer.innerHTML = `
                                    <div id="no-requests" class="text-gray-500 text-center py-12">
                                        <div class="text-6xl mb-4">👥</div>
                                        <p class="text-xl mb-2">Aucune demande d'amitié</p>
                                        <p class="text-gray-400">Vous n'avez pas de demandes en attente pour le moment</p>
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
        
        // Ajouter un ami depuis les suggestions
        document.querySelectorAll('.add-suggest-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const userId = this.dataset.userId;
                const actionDiv = this.closest('.friend-action');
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
                            <button class="cancel-suggest-btn text-yellow-600 hover:text-yellow-700 text-sm" 
                                    data-user-id="${userId}"
                                    title="Annuler la demande">
                                <i class="fas fa-times"></i> Annuler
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
        
        // Annuler une demande depuis les suggestions
        document.querySelectorAll('.cancel-suggest-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const userId = this.dataset.userId;
                const actionDiv = this.closest('.friend-action');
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
                            <button class="add-suggest-btn text-blue-600 hover:text-blue-700 text-sm" 
                                    data-user-id="${userId}"
                                    title="Ajouter en ami">
                                <i class="fas fa-user-plus"></i> Ajouter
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
</script>
@endpush