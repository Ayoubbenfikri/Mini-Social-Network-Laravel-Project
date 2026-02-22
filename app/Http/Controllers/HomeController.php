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
        $friends = auth()->user()->friends()->pluck('friend_id')->push(auth()->id());
        
        $posts = Post::with(['user', 'likes', 'comments.user'])
            ->whereIn('user_id', $friends)
            ->latest()
            ->paginate(10);
        
        $suggestedFriends = User::whereNotIn('id', $friends)  // ← Ligne 20
            ->inRandomOrder()
            ->limit(5)
            ->get();
        
        return view('home', compact('posts', 'suggestedFriends'));
    }
}