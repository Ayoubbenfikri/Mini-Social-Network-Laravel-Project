<?php

namespace App\Http\Controllers;

use App\Models\User;  // ← Ajoute cette ligne
use App\Models\Post;
use App\Models\Friend;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Récupérer tous les amis (des deux côtés)
        $friends = $user->getAllFriends();
        
        // Récupérer les IDs des amis
        $friendIds = $friends->pluck('id')->toArray();
        
        // Inclure l'utilisateur lui-même pour voir ses propres posts
        $userIds = array_merge([$user->id], $friendIds);
        
        // Récupérer les posts des amis et de l'utilisateur
        $posts = Post::with(['user', 'likes', 'comments.user'])
            ->whereIn('user_id', $userIds)
            ->latest()
            ->paginate(10);
        
        // Récupérer les suggestions d'amis (utilisateurs qui ne sont pas amis)
        $friendsIds = $friends->pluck('id')->toArray();
        $pendingIds = Friend::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->pluck('friend_id')
            ->toArray();
        $receivedIds = Friend::where('friend_id', auth()->id())
            ->where('status', 'pending')
            ->pluck('user_id')
            ->toArray();
        
        $excludeIds = array_merge([auth()->id()], $friendsIds, $pendingIds, $receivedIds);
        
        $suggestedFriends = User::whereNotIn('id', $excludeIds)
            ->inRandomOrder()
            ->limit(5)
            ->get();
        
        return view('home', compact('posts', 'suggestedFriends'));
    }
}
