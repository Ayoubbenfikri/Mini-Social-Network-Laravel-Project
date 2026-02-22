<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Friend;
use Illuminate\Http\Request;

class FriendController extends Controller
{
    /**
     * Affiche la liste des amis
     */
    public function index()
    {
        $friends = auth()->user()->friends()->paginate(20);
        return view('friends.index', compact('friends'));
    }

    /**
     * Affiche les demandes d'amitié reçues
     */
   /**
 * Affiche les demandes d'amitié reçues avec suggestions
 */
public function requests()
{
    $requests = Friend::where('friend_id', auth()->id())
        ->where('status', 'pending')
        ->with('user')
        ->paginate(20);
    
    // Récupérer les suggestions d'amis (utilisateurs qui ne sont pas amis et pas en attente)
    $friendsIds = auth()->user()->friends()->pluck('friend_id')->toArray();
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
        ->limit(10)
        ->get();
    
    return view('friends.requests', compact('requests', 'suggestedFriends'));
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

            // Vérifier si une demande existe déjà
            $existing = Friend::where(function($q) use ($user) {
                    $q->where('user_id', auth()->id())
                      ->where('friend_id', $user->id);
                })->orWhere(function($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->where('friend_id', auth()->id());
                })->first();

            if ($existing) {
                if ($existing->status == 'pending') {
                    $message = 'Demande déjà en attente';
                } elseif ($existing->status == 'accepted') {
                    $message = 'Vous êtes déjà amis';
                } else {
                    $message = 'Demande déjà existante';
                }
                
                return response()->json([
                    'success' => false, 
                    'message' => $message
                ]);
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
                'message' => 'Erreur serveur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Accepte une demande d'amitié
     */
    public function accept(Request $request, User $user)
    {
        try {
            // Vérifier si la demande existe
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

            // Accepter la demande
            $friendRequest->update(['status' => 'accepted']);

            // Retourner une réponse JSON pour AJAX
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true, 
                    'message' => 'Demande acceptée'
                ]);
            }

            // Sinon, redirection normale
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
     * Refuse/Annule une demande d'amitié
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