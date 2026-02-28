@extends('layouts.app')

@section('title', 'Demandes d\'amitié')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-sm overflow-hidden first-load-animate" data-animation="fadeInUp">
        <!-- Header avec onglets -->
        <div class="border-b border-gray-200">
            <div class="flex">
                <a href="{{ route('friends') }}" 
                   class="px-6 py-4 text-gray-500 hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r hover:from-green-600 hover:to-blue-600 font-medium transition-all duration-300">
                    Mes amis
                </a>
                <a href="{{ route('friends.requests') }}" 
                   class="px-6 py-4 text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 border-b-2 border-green-600 font-medium">
                    Demandes reçues
                </a>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="p-6">
            <h1 class="text-2xl font-bold mb-6 text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 first-load-animate" data-animation="fadeInLeft">Demandes d'amitié</h1>
            
            <div id="requests-container">
                @forelse($requests as $index => $request)
                    <div class="flex items-center justify-between border-b border-gray-200 py-4 first-load-animate" 
                         data-animation="fadeInRight" 
                         style="animation-delay: {{ $index * 0.1 }}s"
                         id="request-{{ $request->user->id }}">
                        <div class="flex items-center">
                            <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600">
                                <img src="{{ $request->user->avatar_url }}" 
                                     alt="{{ $request->user->name }}" 
                                     class="w-12 h-12 rounded-full object-cover border-2 border-white">
                            </div>
                            <div class="ml-4">
                                <a href="{{ route('profile', $request->user) }}" class="font-bold text-gray-800 hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r hover:from-green-600 hover:to-blue-600 transition-all duration-300">
                                    {{ $request->user->name }}
                                </a>
                                <p class="text-sm text-gray-500">Demande reçue il y a {{ $request->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        
                        <div class="flex space-x-2">
                            <button class="accept-request bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-4 py-2 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                    data-user-id="{{ $request->user->id }}">
                                ✓ Accepter
                            </button>
                            
                            <button class="reject-request bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-4 py-2 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                    data-user-id="{{ $request->user->id }}">
                                ✕ Refuser
                            </button>
                        </div>
                    </div>
                @empty
                    <div id="no-requests" class="text-gray-500 text-center py-12 first-load-animate" data-animation="scaleIn">
                        <div class="text-6xl mb-4 animate-float">👥</div>
                        <p class="text-xl mb-2 text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Aucune demande d'amitié</p>
                        <p class="text-gray-400">Vous n'avez pas de demandes en attente pour le moment</p>
                    </div>
                @endforelse
            </div>
            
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
        // Animer les éléments au premier chargement
        animateFirstLoad();
        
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
                this.innerHTML = '<span class="mr-2 animate-spin inline-block">⏳</span>';
                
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
                                        <div class="text-6xl mb-4 animate-float">👥</div>
                                        <p class="text-xl mb-2 text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Aucune demande d'amitié</p>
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
                this.innerHTML = '<span class="mr-2 animate-spin inline-block">⏳</span>';
                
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
                                        <div class="text-6xl mb-4 animate-float">👥</div>
                                        <p class="text-xl mb-2 text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Aucune demande d'amitié</p>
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

    .animate-spin {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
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
@endsection