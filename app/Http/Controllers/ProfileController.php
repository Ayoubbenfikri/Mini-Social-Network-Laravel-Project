<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use App\Models\Friend;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Affiche le profil d'un utilisateur
     */
    public function show($user = null)
    {
        $user = $user ? User::findOrFail($user) : auth()->user();
        
        // Récupérer les posts de l'utilisateur
        $posts = Post::where('user_id', $user->id)
            ->with(['likes', 'comments.user'])
            ->latest()
            ->paginate(10);
        
        // Compter les amis
        $friendsCount = Friend::where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('friend_id', $user->id);
            })->where('status', 'accepted')
            ->count();
        
        // Vérifier les relations
        $isFriend = false;
        $sentRequest = null;
        $receivedRequest = null;
        
        if (auth()->id() != $user->id) {
            // Vérifier si c'est un ami
            $isFriend = Friend::areFriends(auth()->id(), $user->id);
            
            // Vérifier les demandes envoyées
            $sentRequest = Friend::where('user_id', auth()->id())
                ->where('friend_id', $user->id)
                ->where('status', 'pending')
                ->first();
            
            // Vérifier les demandes reçues
            $receivedRequest = Friend::where('user_id', $user->id)
                ->where('friend_id', auth()->id())
                ->where('status', 'pending')
                ->first();
        }
        
        return view('profile', compact('user', 'posts', 'friendsCount', 'isFriend', 'sentRequest', 'receivedRequest'));
    }

    /**
     * Affiche le formulaire d'édition du profil
     */
    public function edit()
    {
        return view('profile-edit');
    }

    /**
     * Met à jour les informations du profil
     */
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
        
        return redirect()->route('profile')->with('success', 'Profil mis à jour avec succès');
    }

    /**
     * Upload de la photo de profil
     */
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        $user = auth()->user();
        
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }
        
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);
        
        return redirect()->route('profile.edit')->with('success', 'Photo de profil mise à jour');
    }

    /**
     * Upload de la photo de couverture
     */
    public function uploadCover(Request $request)
    {
        $request->validate([
            'cover' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        $user = auth()->user();
        
        if ($user->cover) {
            Storage::disk('public')->delete($user->cover);
        }
        
        $path = $request->file('cover')->store('covers', 'public');
        $user->update(['cover' => $path]);
        
        return redirect()->route('profile.edit')->with('success', 'Photo de couverture mise à jour');
    }

    /**
     * Supprime la photo de profil
     */
    public function deleteAvatar(Request $request)
    {
        $user = auth()->user();
        
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->update(['avatar' => null]);
        }
        
        return redirect()->route('profile.edit')->with('success', 'Photo de profil supprimée');
    }

    /**
     * Supprime la photo de couverture
     */
    public function deleteCover(Request $request)
    {
        $user = auth()->user();
        
        if ($user->cover) {
            Storage::disk('public')->delete($user->cover);
            $user->update(['cover' => null]);
        }
        
        return redirect()->route('profile.edit')->with('success', 'Photo de couverture supprimée');
    }
}