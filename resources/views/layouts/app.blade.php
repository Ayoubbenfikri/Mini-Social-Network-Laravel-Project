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
    </style>
    
    @stack('styles')
</head>
<body>
    <div id="app">
        <!-- Navbar -->
        <div class="app-navbar">
            <div class="h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-full">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600 hover:text-blue-700">
                            IstaLink
                        </a>
                    </div>

                    <!-- Search Bar -->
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

                    <!-- Right Menu -->
                    <div class="flex items-center space-x-4">
                        @auth
                            <a href="{{ route('friends.requests') }}" class="text-gray-600 hover:text-gray-800 relative">
                                <i class="fas fa-user-friends text-xl"></i>
                                @if(auth()->user()->friendRequests()->count() > 0)
                                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-4 w-4">
                                        {{ auth()->user()->friendRequests()->count() }}
                                    </span>
                                @endif
                            </a>

                         

                            <a href="{{ route('chat') }}" class="text-gray-600 hover:text-gray-800 relative">
                                <i class="fas fa-envelope text-xl"></i>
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
                                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-4 w-4">
                                        {{ $totalUnread > 9 ? '9+' : $totalUnread }}
                                    </span>
                                @endif
                            </a>

                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="flex items-center space-x-2">
                                    <img src="{{ auth()->user()->avatar_url }}" 
                                         alt="Avatar" 
                                         class="w-8 h-8 rounded-full object-cover border-2 border-blue-500">
                                    <span class="text-gray-700">{{ auth()->user()->name }}</span>
                                    <i class="fas fa-chevron-down text-xs text-gray-500"></i>
                                </button>

                                <div x-show="open" @click.away="open = false" 
                                     class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-[1001]">
                                    <a href="{{ route('profile') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-user mr-2"></i> Mon profil
                                    </a>
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-cog mr-2"></i> Paramètres
                                    </a>
                                    <a href="{{ route('friends') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-users mr-2"></i> Mes amis
                                    </a>
                                    <hr class="my-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                            <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endauth

                        @guest
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('login') }}" class="px-4 py-2 text-blue-600 hover:text-blue-700">Connexion</a>
                                <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Inscription</a>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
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
        // Recherche en direct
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