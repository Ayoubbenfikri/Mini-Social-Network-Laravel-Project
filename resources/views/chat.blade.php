@extends('layouts.app')

@section('title', 'Messages')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-3 h-[calc(100vh-200px)]">
            <!-- Liste des conversations -->
            <div class="border-l">
                <div class="p-4 border-b">
                    <h2 class="font-bold text-lg">Messages</h2>
                </div>
                
                <div class="overflow-y-auto h-full">
                    @forelse($conversations as $conversation)
                        @php
                            $other = $conversation->participants->where('id', '!=', auth()->id())->first();
                        @endphp
                        <a href="{{ route('chat.show', $conversation) }}" 
                           class="flex items-center p-4 hover:bg-gray-50 border-b">
                            <img src="{{ $other->avatar_url }}" 
                                 alt="{{ $other->name }}" 
                                 class="w-12 h-12 rounded-full object-cover">
                            <div class="mr-3 flex-1">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-medium">{{ $other->name }}</h3>
                                    @if($conversation->lastMessage)
                                        <span class="text-xs text-gray-500">
                                            {{ $conversation->lastMessage->created_at->diffForHumans() }}
                                        </span>
                                    @endif
                                </div>
                                @if($conversation->lastMessage)
                                    <p class="text-sm text-gray-600 truncate">
                                        {{ $conversation->lastMessage->content }}
                                    </p>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="p-8 text-center text-gray-500">
                            <i class="fas fa-comments text-4xl mb-4"></i>
                            <p>Aucune conversation</p>
                            <p class="text-sm mt-2">Commencez à discuter avec vos amis</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Zone vide (quand aucune conversation n'est sélectionnée) -->
            <div class="col-span-2 flex items-center justify-center p-8">
                <div class="text-center text-gray-500">
                    <i class="fas fa-comment-dots text-6xl mb-4"></i>
                    <h3 class="text-xl font-medium mb-2">Vos messages</h3>
                    <p>Sélectionnez une conversation pour commencer à discuter</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection