<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = [
        'type', 'name', 'avatar'
    ];

    protected $with = ['participants', 'lastMessage'];

    public function participants()
    {
        return $this->belongsToMany(User::class, 'conversation_participants')
                    ->withTimestamps();
    }

   public function messages()
{
    return $this->hasMany(Message::class)->orderBy('created_at', 'asc');
}

    public function lastMessage()
    {
        return $this->hasOne(Message::class)->latest();
    }

    public static function between($userId1, $userId2)
    {
        return self::where('type', 'private')
            ->whereHas('participants', function($q) use ($userId1) {
                $q->where('user_id', $userId1);
            })
            ->whereHas('participants', function($q) use ($userId2) {
                $q->where('user_id', $userId2);
            })
            ->first();
    }
}