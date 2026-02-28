<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Flink - @yield('title', 'Accueil')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            height: 100%;
            width: 100%;
            overflow: hidden;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f3f4f6;
        }
        
        #app {
            display: flex;
            flex-direction: column;
            height: 100vh;
            width: 100vw;
            overflow: hidden;
        }
        
        .app-navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 64px;
            background-color: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        .app-main {
            margin-top: 64px;
            height: calc(100vh - 64px);
            overflow-y: auto;
            flex: 1;
        }
        
        .app-main::-webkit-scrollbar {
            width: 8px;
        }
        
        .app-main::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .app-main::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        
        #search-results {
            max-height: 400px;
            overflow-y: auto;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border-radius: 0.5rem;
            z-index: 1001;
        }

        /* Styles pour les badges avec dégradé */
        .badge-gradient {
            background: linear-gradient(135deg, #10b981 0%, #3b82f6 100%);
        }

        /* Effet de survol pour les liens */
        .hover-gradient {
            transition: all 0.3s ease;
        }

        .hover-gradient:hover {
            background: linear-gradient(135deg, #10b981 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Animation pour les boutons */
        .btn-gradient {
            background: linear-gradient(135deg, #10b981 0%, #3b82f6 100%);
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            background: linear-gradient(135deg, #059669 0%, #2563eb 100%);
            transform: scale(1.05);
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3), 0 4px 6px -2px rgba(59, 130, 246, 0.2);
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div id="app">
        <!-- Navbar -->
        <div class="app-navbar">
            <div class="h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-full">
                    <!-- Logo avec dégradé -->
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="text-2xl md:text-3xl font-bold">
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-500 hover:to-blue-500 transition-all duration-300">
                                Flink
                            </span>
                        </a>
                    </div>

                    <!-- Search Bar (inchangé) -->
                    <div class="flex-1 max-w-lg mx-8 relative">
                        <div class="relative">
                            <input type="text" 
                                   id="search-input"
                                   placeholder="Rechercher sur Flink..." 
                                   class="w-full bg-gray-100 rounded-full py-2 px-4 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   autocomplete="off">
                            <i class="fas fa-search absolute right-3 top-3 text-gray-400"></i>
                        </div>
                        <div id="search-results" class="absolute top-full left-0 right-0 mt-2 bg-white rounded-lg shadow-lg hidden"></div>
                    </div>

                    <!-- Right Menu avec dégradés -->
                    <div class="flex items-center space-x-4">
                        @auth
                            <!-- Demandes d'amis avec dégradé au survol -->
                            <a href="{{ route('friends') }}" class="text-gray-600 hover:bg-green-50 transition relative group">
                                <i class="fas fa-user-friends text-xl group-hover:scale-110 transition-transform"></i>
                                @if(auth()->user()->friendRequests()->count() > 0)
                                    <span class="absolute -top-1 -right-1 badge-gradient text-white text-xs rounded-full h-4 w-4 flex items-center justify-center">
                                        {{ auth()->user()->friendRequests()->count() }}
                                    </span>
                                @endif
                            </a>

                            <!-- Messages avec dégradé au survol -->
                            <a href="{{ route('chat') }}" class="text-gray-600 hover:bg-green-50 transition relative group">
                                <i class="fas fa-envelope text-xl group-hover:scale-110 transition-transform"></i>
                                @php
                                    $totalUnread = 0;
                                    $conversations = auth()->user()->conversations()->get();
                                    foreach($conversations as $conv) {
                                        $totalUnread += \App\Models\Message::where('conversation_id', $conv->id)
                                            ->where('user_id', '!=', auth()->id())
                                            ->where('is_seen', false)
                                            ->count();
                                    }
                                @endphp
                                @if($totalUnread > 0)
                                    <span class="absolute -top-1 -right-1 badge-gradient text-white text-xs rounded-full h-4 w-4 flex items-center justify-center">
                                        {{ $totalUnread > 9 ? '9+' : $totalUnread }}
                                    </span>
                                @endif
                            </a>

                            <!-- Profile Dropdown avec dégradé -->
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="flex items-center space-x-2 group">
                                    <div class="p-0.5 rounded-full bg-gradient-to-r from-green-600 to-blue-600">
                                        <img src="{{ auth()->user()->avatar_url }}" 
                                             alt="Avatar" 
                                             class="w-7 h-7 rounded-full object-cover border-2 border-white">
                                    </div>
                                    <span class="text-gray-700 group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-green-600 group-hover:to-blue-600 transition-all duration-300">
                                        {{ auth()->user()->name }}
                                    </span>
                                    <i class="fas fa-chevron-down text-xs text-gray-500 group-hover:text-green-600"></i>
                                </button>

                                <div x-show="open" @click.away="open = false" 
                                     class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-[1001] border-t-4 border-transparent border-t-green-600">
                                    <a href="{{ route('profile') }}" class="block px-4 py-2 text-gray-700 hover:text-green-600 hover:bg-green-50 transition">
                                        <i class="fas fa-user mr-2"></i> Mon profil
                                    </a>
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:text-green-600 hover:bg-green-50 transition">
                                        <i class="fas fa-cog mr-2"></i> Paramètres
                                    </a>
                                    <a href="{{ route('friends') }}" class="block px-4 py-2 text-gray-700 hover:text-green-600 hover:bg-green-50 transition">
                                        <i class="fas fa-users mr-2"></i> Mes amis
                                    </a>
                                    <hr class="my-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 transition">
                                            <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endauth

                        @guest
                            <!-- Boutons pour les invités avec dégradé -->
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('login') }}" 
                                   class="px-5 py-2 text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600 font-medium hover:from-green-500 hover:to-blue-500 transition-all duration-300 border-2 border-transparent hover:border-blue-200 rounded-lg">
                                    Connexion
                                </a>
                                <a href="{{ route('register') }}" 
                                   class="px-5 py-2 btn-gradient text-white font-medium rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg">
                                    Inscription
                                </a>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content (inchangé) -->
        <main class="app-main">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        {{ session('error') }}
                    </div>
                @endif
            </div>

            @yield('content')
        </main>
    </div>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        // Recherche en direct (inchangé)
        const searchInput = document.getElementById('search-input');
        const searchResults = document.getElementById('search-results');
        let searchTimeout;

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.trim();
                
                clearTimeout(searchTimeout);
                
                if (query.length < 2) {
                    searchResults.classList.add('hidden');
                    return;
                }
                
                searchTimeout = setTimeout(() => {
                    fetch(`/search/ajax?q=${encodeURIComponent(query)}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Erreur serveur');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success && data.results.users.length > 0) {
                            let html = '<div class="p-2 bg-gray-100 font-bold">Utilisateurs</div>';
                            
                            data.results.users.forEach(user => {
                                html += `
                                    <a href="${user.url}" class="flex items-center p-3 hover:bg-gray-50 border-b">
                                        <img src="${user.avatar}" class="w-8 h-8 rounded-full mr-3 object-cover">
                                        <div>
                                            <div class="font-medium">${user.name}</div>
                                            <div class="text-xs text-gray-500">${user.email}</div>
                                        </div>
                                    </a>
                                `;
                            });
                            
                            searchResults.innerHTML = html;
                            searchResults.classList.remove('hidden');
                        } else {
                            searchResults.innerHTML = '<div class="p-4 text-center text-gray-500">Aucun utilisateur trouvé</div>';
                            searchResults.classList.remove('hidden');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        searchResults.innerHTML = '<div class="p-4 text-center text-red-500">Erreur de recherche</div>';
                        searchResults.classList.remove('hidden');
                    });
                }, 500);
            });
            
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                    searchResults.classList.add('hidden');
                }
            });
        }
    </script>
    
    @stack('scripts')
</body>
</html>