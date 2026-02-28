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
        
        // Ajouter le compteur de messages non lus
        foreach ($conversations as $conversation) {
            $conversation->unread_count = Message::where('conversation_id', $conversation->id)
                ->where('user_id', '!=', auth()->id())
                ->where('is_seen', false)
                ->count();
        }
        
        return view('chat', compact('conversations'));
    }


/**
 * Charge une conversation en AJAX
 */
public function load(Conversation $conversation)
{
    if (!$conversation->participants()->where('user_id', auth()->id())->exists()) {
        return response()->json(['success' => false, 'message' => 'Non autorisé'], 403);
    }
    
    $messages = $conversation->messages()
        ->with('user')
        ->orderBy('created_at', 'asc')
        ->paginate(50);
    
    $other = $conversation->participants->where('id', '!=', auth()->id())->first();
    
    $html = view('partials.chat-content', compact('conversation', 'messages', 'other'))->render();
    
    return response()->json([
        'success' => true,
        'html' => $html,
        'conversation_id' => $conversation->id
    ]);
}

/**
 * Marque les messages comme lus
 */
public function markSeen(Conversation $conversation)
{
    if (!$conversation->participants()->where('user_id', auth()->id())->exists()) {
        return response()->json(['success'->false], 403);
    }
    
    Message::where('conversation_id', $conversation->id)
        ->where('user_id', '!=', auth()->id())
        ->where('is_seen', false)
        ->update(['is_seen' => true]);
    
    return response()->json(['success' => true]);
}


    /**
     * Marque tous les messages d'une conversation comme lus
     */
    private function markMessagesAsSeen(Conversation $conversation)
    {
        Message::where('conversation_id', $conversation->id)
            ->where('user_id', '!=', auth()->id())
            ->where('is_seen', false)
            ->update(['is_seen' => true]);
    }

    /**
     * Affiche une conversation spécifique
     */
    /**
 * Affiche une conversation spécifique
 */
public function show(Conversation $conversation)
{
    // Vérifier si l'utilisateur est participant
    if (!$conversation->participants()->where('user_id', auth()->id())->exists()) {
        abort(403, 'Vous n\'êtes pas autorisé à voir cette conversation');
    }
    
    // Marquer les messages comme lus
    $this->markMessagesAsSeen($conversation);
    
    // Récupérer UNIQUEMENT les messages de CETTE conversation
    $messages = Message::where('conversation_id', $conversation->id)
        ->with('user')
        ->orderBy('created_at', 'asc')
        ->paginate(50);
    
    // Récupérer l'autre participant
    $other = $conversation->participants->where('id', '!=', auth()->id())->first();
    
    // Debug : voir ce qu'on récupère
    \Log::info('=== CONVERSATION SHOW ===');
    \Log::info('Conversation ID: ' . $conversation->id);
    \Log::info('Nombre de messages: ' . $messages->count());
    \Log::info('Participants: ' . $conversation->participants->pluck('id')->implode(','));
    
    return view('chat-show', compact('conversation', 'messages', 'other'));
}
    /**
     * Envoie un message dans une conversation
     */
    public function send(Request $request, Conversation $conversation)
    {
        try {
            // Debug
            \Log::info('=== ENVOI DE MESSAGE ===');
            \Log::info('Utilisateur ID: ' . auth()->id());
            \Log::info('Conversation ID: ' . $conversation->id);
            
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
                $content = $request->content ?? '';
            } else {
                $request->validate([
                    'content' => 'required|string|max:5000',
                ]);
                $content = $request->content;
            }

            // Créer le message
            $message = new Message();
            $message->conversation_id = $conversation->id;
            $message->user_id = auth()->id();
            $message->content = $content;
            $message->is_seen = false;

            // Gérer l'upload d'image
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('chat', 'public');
                $message->media = $path;
                $message->type = 'image';
            } else {
                $message->type = 'text';
            }

            $message->save();
            
            // Recharger le message avec l'utilisateur
            $message = Message::with('user')->find($message->id);
            
            \Log::info('Message créé:', [
                'id' => $message->id,
                'user_id' => $message->user_id,
                'user_name' => $message->user->name,
                'content' => $message->content
            ]);

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Erreur chat send: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Démarre une nouvelle conversation avec un utilisateur
     */
    /**
 * Démarre une nouvelle conversation avec un utilisateur
 */
public function start(User $user)
{
    if ($user->id == auth()->id()) {
        return redirect()->route('chat')->with('error', 'Vous ne pouvez pas chatter avec vous-même');
    }

    // Chercher une conversation existante entre les DEUX utilisateurs
    $conversation = Conversation::where('type', 'private')
        ->whereHas('participants', function($q) {
            $q->where('user_id', auth()->id());
        })
        ->whereHas('participants', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->first();

    if (!$conversation) {
        $conversation = Conversation::create(['type' => 'private']);
        $conversation->participants()->attach([auth()->id(), $user->id]);
    }

    return redirect()->route('chat.show', $conversation);
}

    /**
     * Récupère les nouveaux messages (pour l'auto-refresh)
     */
  /**
 * Récupère les nouveaux messages (pour l'auto-refresh)
 */
public function getNewMessages(Request $request, Conversation $conversation)
{
    try {
        $afterId = $request->get('after', 0);
        
        // FORCER le filtrage par conversation_id
        $messages = Message::where('conversation_id', $conversation->id)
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