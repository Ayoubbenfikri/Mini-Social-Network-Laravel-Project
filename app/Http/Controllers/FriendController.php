<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Friend;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;

class FriendController extends Controller
{
   
 
/**
 * Affiche la liste des amis avec suggestions
 */
public function index()
{
    $user = auth()->user();
    
    // Récupérer tous les amis
    $allFriends = $user->getAllFriends();
    
    // Pagination des amis
    $currentPage = request()->get('page', 1);
    $perPage = 20;
    $friends = new \Illuminate\Pagination\LengthAwarePaginator(
        $allFriends->forPage($currentPage, $perPage),
        $allFriends->count(),
        $perPage,
        $currentPage,
        ['path' => request()->url()]
    );
    
    // Récupérer les IDs des amis
    $friendsIds = $allFriends->pluck('id')->toArray();
    
    // Récupérer les IDs des demandes envoyées en attente
    $sentPendingIds = Friend::where('user_id', auth()->id())
        ->where('status', 'pending')
        ->pluck('friend_id')
        ->toArray();
    
    // Récupérer les IDs des demandes reçues en attente
    $receivedPendingIds = Friend::where('friend_id', auth()->id())
        ->where('status', 'pending')
        ->pluck('user_id')
        ->toArray();
    
    // Exclure : moi-même, mes amis, mes demandes envoyées, mes demandes reçues
    $excludeIds = array_merge(
        [auth()->id()], 
        $friendsIds, 
        $sentPendingIds, 
        $receivedPendingIds
    );
    
    // Récupérer les suggestions (exclure tout ce qui est lié)
    $suggestedFriends = User::whereNotIn('id', $excludeIds)
        ->inRandomOrder()
        ->limit(10)
        ->get();
    
    return view('friends.index', compact('friends', 'suggestedFriends'));
}
  /**
 * Affiche les demandes d'amitié reçues
 */
public function requests()
{
    $requests = Friend::where('friend_id', auth()->id())
        ->where('status', 'pending')
        ->with('user')
        ->paginate(20);
    
    return view('friends.requests', compact('requests'));
}
    /**
     * Envoie une demande d'amitié
     */
    public function add(Request $request, User $user)
    {
        try {
            if ($user->id == auth()->id()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Vous ne pouvez pas vous ajouter vous-même'
                ]);
            }

            // Vérifier si une relation existe déjà
            $existing = Friend::where(function($q) use ($user) {
                    $q->where('user_id', auth()->id())
                      ->where('friend_id', $user->id);
                })->orWhere(function($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->where('friend_id', auth()->id());
                })->first();

            if ($existing) {
                if ($existing->status == 'accepted') {
                    return response()->json([
                        'success' => false, 
                        'message' => 'Vous êtes déjà amis'
                    ]);
                } elseif ($existing->status == 'pending') {
                    if ($existing->user_id == auth()->id()) {
                        return response()->json([
                            'success' => false, 
                            'message' => 'Demande déjà envoyée'
                        ]);
                    } else {
                        return response()->json([
                            'success' => false, 
                            'message' => 'Cet utilisateur vous a déjà envoyé une demande'
                        ]);
                    }
                }
            }

            // Créer la demande
            Friend::create([
                'user_id' => auth()->id(),
                'friend_id' => $user->id,
                'status' => 'pending'
            ]);

            return response()->json([
                'success' => true, 
                'message' => 'Demande d\'ami envoyée'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Accepte une demande d'amitié
     */
    public function accept(Request $request, User $user)
    {
        try {
            $friendRequest = Friend::where('user_id', $user->id)
                ->where('friend_id', auth()->id())
                ->where('status', 'pending')
                ->first();

            if (!$friendRequest) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Demande non trouvée'
                ], 404);
            }

            $friendRequest->update(['status' => 'accepted']);

            // Vérifier s'il existe déjà une conversation
            $conversation = Conversation::where('type', 'private')
                ->whereHas('participants', function($q) {
                    $q->where('user_id', auth()->id());
                })
                ->whereHas('participants', function($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->first();

            // Si aucune conversation n'existe, en créer une nouvelle
            if (!$conversation) {
                $conversation = Conversation::create(['type' => 'private']);
                $conversation->participants()->attach([auth()->id(), $user->id]);
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true, 
                    'message' => 'Demande acceptée'
                ]);
            }
            
            return back()->with('success', 'Demande acceptée');
            
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Erreur: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Refuse/Annule une demande
     */
    public function reject(Request $request, User $user)
    {
        try {
            $friendRequest = Friend::where(function($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->where('friend_id', auth()->id())
                      ->where('status', 'pending');
                })->orWhere(function($q) use ($user) {
                    $q->where('user_id', auth()->id())
                      ->where('friend_id', $user->id)
                      ->where('status', 'pending');
                })->first();

            if ($friendRequest) {
                $friendRequest->delete();
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true, 
                    'message' => 'Demande annulée'
                ]);
            }
            return back()->with('success', 'Demande annulée');
            
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Erreur: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Supprime un ami
     */
    public function remove(Request $request, User $user)
    {
        try {
            // Chercher la relation d'amitié
            $friendship = Friend::where(function($q) use ($user) {
                    $q->where('user_id', auth()->id())
                      ->where('friend_id', $user->id);
                })->orWhere(function($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->where('friend_id', auth()->id());
                })->first();

            if ($friendship) {
                $friendship->delete();
            }
            
            // Chercher la conversation entre ces deux utilisateurs
            $conversation = Conversation::where('type', 'private')
                ->whereHas('participants', function($q) {
                    $q->where('user_id', auth()->id());
                })
                ->whereHas('participants', function($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->first();
            
            if ($conversation) {
                // Supprimer les messages
                Message::where('conversation_id', $conversation->id)->delete();
                // Supprimer la conversation
                $conversation->delete();
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true, 
                    'message' => 'Ami supprimé'
                ]);
            }
            return back()->with('success', 'Ami supprimé');
            
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Erreur: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }
}