@extends('layouts.app')

@section('title', 'Mes amis')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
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
            
            @if($friends->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($friends as $friend)
                        <div class="border rounded-lg p-4 hover:shadow-md transition">
                            <div class="flex items-center">
                                <img src="{{ $friend->avatar_url }}" 
                                     alt="{{ $friend->name }}" 
                                     class="w-16 h-16 rounded-full object-cover">
                                <div class="ml-4 flex-1">
                                    <a href="{{ route('profile', $friend) }}" class="font-bold hover:text-blue-600">
                                        {{ $friend->name }}
                                    </a>
                                    <p class="text-sm text-gray-500">Amis depuis {{ $friend->pivot->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            
                            <div class="mt-4 flex justify-between">
                                <a href="{{ route('chat.start', $friend) }}" 
                                   class="text-blue-600 hover:text-blue-700 text-sm">
                                    <i class="fas fa-comment mr-1"></i> Message
                                </a>
                                
                                <form action="{{ route('friends.remove', $friend) }}" method="POST" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet ami ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 text-sm">
                                        <i class="fas fa-user-minus mr-1"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="mt-6">
                    {{ $friends->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-gray-400 mb-4">
                        <i class="fas fa-user-friends text-6xl"></i>
                    </div>
                    <h3 class="text-xl font-medium text-gray-700 mb-2">Aucun ami pour le moment</h3>
                    <p class="text-gray-500 mb-6">Commencez à ajouter des amis pour voir leur contenu</p>
                    <a href="{{ route('home') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg inline-block">
                        Découvrir des personnes
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection