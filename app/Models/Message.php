<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'conversation_id', 'user_id', 'content', 'type', 'media', 'is_seen'
    ];

    protected $casts = [
        'is_seen' => 'boolean',
        'created_at' => 'datetime',
    ];

    // Ne pas utiliser 'with' ici pour éviter les problèmes de cache
    // protected $with = ['user'];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withDefault([
            'name' => 'Utilisateur inconnu',
            'email' => 'inconnu@email.com',
            'avatar' => null
        ]);
    }

    public function markAsSeen()
    {
        $this->update(['is_seen' => true]);
    }

    /**
     * Scope pour compter les messages non lus
     */
    public function scopeUnreadInConversation($query, $conversationId, $userId)
    {
        return $query->where('conversation_id', $conversationId)
                     ->where('user_id', '!=', $userId)
                     ->where('is_seen', false);
    }
}