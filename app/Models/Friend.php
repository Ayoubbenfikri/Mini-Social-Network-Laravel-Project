<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Friend extends Model
{
    protected $table = 'friends';
    
    protected $fillable = [
        'user_id', 'friend_id', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function friend()
    {
        return $this->belongsTo(User::class, 'friend_id');
    }

    public static function areFriends($userId, $friendId)
    {
        return self::where(function($q) use ($userId, $friendId) {
                $q->where('user_id', $userId)
                  ->where('friend_id', $friendId);
            })->orWhere(function($q) use ($userId, $friendId) {
                $q->where('user_id', $friendId)
                  ->where('friend_id', $userId);
            })->where('status', 'accepted')
            ->exists();
    }
}