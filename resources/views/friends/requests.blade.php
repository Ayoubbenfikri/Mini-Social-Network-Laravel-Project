@extends('layouts.app')

@section('title', 'Demandes d\'amitié')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <!-- Header avec onglets -->
        <div class="border-b border-gray-200">
            <div class="flex">
                <a href="{{ route('friends') }}" 
                   class="px-6 py-4 text-gray-500 hover:text-gray-700 font-medium">
                    Mes amis
                </a>
                <a href="{{ route('friends.requests') }}" 
                   class="px-6 py-4 text-blue-600 border-b-2 border-blue-600 font-medium">
                    Demandes reçues
                </a>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="p-6">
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
            @if($requests->hasPages())
                <div class="mt-4">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const requestsContainer = document.getElementById('requests-container');
        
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
    });
</script>
@endpush
@endsection