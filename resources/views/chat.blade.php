@extends('layouts.app')

@section('title', 'Messages')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-3 h-[calc(100vh-200px)]">
            <!-- Liste des conversations -->
            <div class="border-r border-gray-200 bg-gray-50 overflow-y-auto">
                <div class="p-4 border-b border-gray-200 bg-white sticky top-0 z-10">
                    <h2 class="font-bold text-lg">Messages</h2>
                </div>
                
                <div class="divide-y divide-gray-200">
                    @forelse($conversations as $conversation)
                        @php
                            $other = $conversation->participants->where('id', '!=', auth()->id())->first();
                            $hasUnread = isset($conversation->unread_count) && $conversation->unread_count > 0;
                        @endphp
                        
                        <a href="{{ route('chat.show', $conversation) }}" 
                           class="flex items-center p-4 hover:bg-white transition relative {{ $hasUnread ? 'bg-blue-50' : '' }}">
                            <div class="relative">
                                <img src="{{ $other->avatar_url }}" 
                                     alt="{{ $other->name }}" 
                                     class="w-12 h-12 rounded-full object-cover">
                                @if($other->is_online)
                                    <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
                                @endif
                            </div>
                            
                            <div class="ml-3 flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-medium truncate">{{ $other->name }}</h3>
                                    @if($conversation->lastMessage)
                                        <span class="text-xs text-gray-500 ml-2 flex-shrink-0">
                                            {{ $conversation->lastMessage->created_at->diffForHumans(null, true) }}
                                        </span>
                                    @endif
                                </div>
                                
                                @if($conversation->lastMessage)
                                    <p class="text-sm {{ $hasUnread ? 'text-gray-900 font-semibold' : 'text-gray-600' }} truncate">
                                        @if($conversation->lastMessage->user_id == auth()->id())
                                            <span class="text-gray-400">Vous :</span>
                                        @endif
                                        @if($conversation->lastMessage->type == 'image')
                                            <span class="text-gray-500"><i class="fas fa-image mr-1"></i> Photo</span>
                                        @else
                                            {{ $conversation->lastMessage->content }}
                                        @endif
                                    </p>
                                @endif
                            </div>
                            
                            @if($hasUnread)
                                <div class="ml-2 flex-shrink-0">
                                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1 text-xs font-bold text-white bg-red-500 rounded-full">
                                        {{ $conversation->unread_count }}
                                    </span>
                                </div>
                            @endif
                        </a>
                    @empty
                        <div class="p-8 text-center text-gray-500">
                            <div class="text-4xl mb-4">💬</div>
                            <p>Aucune conversation</p>
                            <p class="text-sm mt-2">Commencez à discuter avec vos amis</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Zone vide -->
            <div class="col-span-2 flex items-center justify-center p-8 bg-gray-50">
                <div class="text-center text-gray-500">
                    <div class="text-6xl mb-4">💬</div>
                    <h3 class="text-xl font-medium mb-2">Vos messages</h3>
                    <p>Sélectionnez une conversation pour commencer à discuter</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection