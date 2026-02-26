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
    /**
 * Affiche le profil d'un utilisateur
 */
public function show($user = null)
{
    $user = $user ? User::findOrFail($user) : auth()->user();
    
    // Vérifier si l'utilisateur connecté peut voir les posts de ce profil
    $isFriend = false;
    if (auth()->id() != $user->id) {
        $isFriend = Friend::areFriends(auth()->id(), $user->id);
    }
    
    // Récupérer les posts selon les règles de confidentialité
    $postsQuery = Post::where('user_id', $user->id)
        ->with(['likes', 'comments.user']);
    
    // Si ce n'est pas le propriétaire du profil
    if (auth()->id() != $user->id) {
        $postsQuery->where(function($query) use ($isFriend) {
            // Posts publics : tout le monde peut les voir
            $query->where('privacy', 'public');
            
            // Posts "amis" : seulement si on est ami
            if ($isFriend) {
                $query->orWhere('privacy', 'friends');
            }
            // Les posts "privés" ne sont pas inclus
        });
    }
    // Si c'est le propriétaire, il voit tous ses posts
    
    $posts = $postsQuery->latest()->paginate(10);
    
    // Compter les amis
    $friendsCount = $user->getFriendsCount();
    
    // Vérifier les relations (pour les boutons d'action)
    $sentRequest = null;
    $receivedRequest = null;
    
    if (auth()->id() != $user->id) {
        $sentRequest = Friend::where('user_id', auth()->id())
            ->where('friend_id', $user->id)
            ->where('status', 'pending')
            ->first();
        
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