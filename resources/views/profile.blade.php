@extends('layouts.app')

@section('title', 'Profil de ' . $user->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Cover Image -->
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="h-64 bg-gradient-to-r from-blue-500 to-purple-600 relative">
            @if($user->cover)
                <img src="{{ asset('storage/' . $user->cover) }}" alt="Cover" class="w-full h-full object-cover">
            @endif
            
            <!-- Avatar -->
            <div class="absolute -bottom-16 left-8">
                <div class="relative">
                    <img src="{{ $user->avatar_url }}" 
                         alt="{{ $user->name }}" 
                         class="w-32 h-32 rounded-full border-4 border-white shadow-lg object-cover">
                </div>
            </div>
        </div>
        
        <!-- Profile Info -->
        <div class="pt-20 pb-6 px-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
                    <p class="text-gray-600 mt-1">{{ $user->email }}</p>
                    @if($user->bio)
                        <p class="text-gray-700 mt-3">{{ $user->bio }}</p>
                    @endif
                </div>
                
                @if(auth()->id() == $user->id)
                    <a href="{{ route('profile.edit') }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                        Modifier le profil
                    </a>
                @else
                    @if($isFriend)
                        <form action="{{ route('friends.remove', $user) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition">
                                Supprimer l'ami
                            </button>
                        </form>
                    @elseif($pendingRequest)
                        <form action="{{ route('friends.accept', $user) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition">
                                Accepter la demande
                            </button>
                        </form>
                        <form action="{{ route('friends.reject', $user) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition">
                                Refuser
                            </button>
                        </form>
                    @else
                        <form action="{{ route('friends.add', $user) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                                Ajouter en ami
                            </button>
                        </form>
                    @endif
                @endif
            </div>
            
            <!-- Stats -->
            <div class="flex space-x-8 mt-6">
                <div class="text-center">
                    <div class="font-bold text-xl">{{ $user->posts()->count() }}</div>
                    <div class="text-gray-600 text-sm">Publications</div>
                </div>
                <div class="text-center">
                    <div class="font-bold text-xl">{{ $friendsCount }}</div>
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
                <p class="text-gray-800">{{ $post->content }}</p>
                <span class="text-sm text-gray-500">{{ $post->time_ago }}</span>
            </div>
        @empty
            <p class="text-gray-500 text-center py-8">Aucune publication pour le moment</p>
        @endforelse
        
        <div class="mt-4">
            {{ $posts->links() }}
        </div>
    </div>
</div>
@endsection