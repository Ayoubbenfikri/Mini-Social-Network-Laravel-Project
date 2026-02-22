<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /**
     * Affiche la liste des conversations
     */
    public function index()
    {
        $conversations = auth()->user()->conversations()
            ->with(['participants', 'lastMessage'])
            ->withCount('messages')
            ->get();
        
        return view('chat', compact('conversations'));
    }

    /**
     * Affiche une conversation spécifique
     */
    public function show(Conversation $conversation)
    {
        // Vérifier si l'utilisateur est participant
        if (!$conversation->participants()->where('user_id', auth()->id())->exists()) {
            abort(403, 'Vous n\'êtes pas autorisé à voir cette conversation');
        }
        
        $messages = $conversation->messages()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->paginate(50);
        
        return view('chat-show', compact('conversation', 'messages'));
    }

    /**
     * Envoie un message dans une conversation
     */
    public function send(Request $request, Conversation $conversation)
    {
        try {
            // Vérifier si l'utilisateur est participant
            if (!$conversation->participants()->where('user_id', auth()->id())->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé'
                ], 403);
            }

            // Validation
            if ($request->hasFile('image')) {
                $request->validate([
                    'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
                ]);
            } else {
                $request->validate([
                    'content' => 'required|string|max:5000',
                ]);
            }

            // Créer le message
            $message = new Message();
            $message->conversation_id = $conversation->id;
            $message->user_id = auth()->id();
            
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('chat', 'public');
                $message->media = $path;
                $message->type = 'image';
                $message->content = $request->content ?? '';
            } else {
                $message->content = $request->content;
                $message->type = 'text';
            }
            
            $message->save();

            // Charger la relation user
            $message->load('user');

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation: ' . $e->getMessage()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Erreur chat send: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Démarre une nouvelle conversation avec un utilisateur
     */
    public function start(User $user)
    {
        if ($user->id == auth()->id()) {
            return redirect()->route('chat')->with('error', 'Vous ne pouvez pas chatter avec vous-même');
        }

        // Chercher une conversation existante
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
            $conversation = Conversation::create([
                'type' => 'private'
            ]);
            
            $conversation->participants()->attach([auth()->id(), $user->id]);
        }

        return redirect()->route('chat.show', $conversation);
    }

    /**
     * Récupère les nouveaux messages (pour l'auto-refresh)
     */
    public function getNewMessages(Request $request, Conversation $conversation)
    {
        try {
            $afterId = $request->get('after', 0);
            
            $messages = $conversation->messages()
                ->with('user')
                ->where('id', '>', $afterId)
                ->orderBy('created_at', 'asc')
                ->get();
            
            return response()->json([
                'success' => true,
                'messages' => $messages
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}