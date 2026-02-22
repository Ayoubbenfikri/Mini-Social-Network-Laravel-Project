<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use App\Models\Friend;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show($user = null)
    {
        $user = $user ? User::findOrFail($user) : auth()->user();
        
        $posts = Post::where('user_id', $user->id)
            ->with(['likes', 'comments'])
            ->latest()
            ->paginate(10);
        
        $friendsCount = Friend::where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('friend_id', $user->id);
            })->where('status', 'accepted')
            ->count();
        
        $isFriend = auth()->id() != $user->id ? 
            Friend::areFriends(auth()->id(), $user->id) : null;
        
        $pendingRequest = null;
        if (auth()->id() != $user->id && !$isFriend) {
            $pendingRequest = Friend::where('user_id', $user->id)
                ->where('friend_id', auth()->id())
                ->where('status', 'pending')
                ->first();
        }
        
        return view('profile', compact('user', 'posts', 'friendsCount', 'isFriend', 'pendingRequest'));
    }

    public function edit()
    {
        return view('profile-edit');
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
        ]);
        
        $user->update($data);
        
        return back()->with('success', 'Profil mis à jour avec succès');
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|max:2048'
        ]);
        
        $user = auth()->user();
        
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }
        
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);
        
        return back()->with('success', 'Photo de profil mise à jour');
    }

    public function uploadCover(Request $request)
    {
        $request->validate([
            'cover' => 'required|image|max:2048'
        ]);
        
        $user = auth()->user();
        
        if ($user->cover) {
            Storage::disk('public')->delete($user->cover);
        }
        
        $path = $request->file('cover')->store('covers', 'public');
        $user->update(['cover' => $path]);
        
        return back()->with('success', 'Photo de couverture mise à jour');
    }
}