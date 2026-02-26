<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'bio', 'avatar', 'cover', 'city', 'birth_date'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'birth_date' => 'date',
            'password' => 'hashed',
        ];
    }

    /**
     * Récupère les amis (statut accepté dans les deux sens)
     */

 /**
 * Récupère le NOMBRE d'amis (des deux côtés)
 */
public function friends()
{
    return $this->belongsToMany(User::class, 'friends', 'user_id', 'friend_id')
        ->wherePivot('status', 'accepted')
        ->withTimestamps();
}

/**
 * Récupère la LISTE des amis (des deux côtés)
 */
public function getFriendsList()
{
    $friends = collect();
    
    // Amis où l'utilisateur est user_id
    $friends1 = Friend::where('user_id', $this->id)
        ->where('status', 'accepted')
        ->with('friend')
        ->get()
        ->pluck('friend');
    
    // Amis où l'utilisateur est friend_id
    $friends2 = Friend::where('friend_id', $this->id)
        ->where('status', 'accepted')
        ->with('user')
        ->get()
        ->pluck('user');
    
    return $friends1->merge($friends2);
}

/**
 * Compte le nombre total d'amis (des deux côtés)
 */
public function getFriendsCount()
{
    $count = Friend::where(function($q) {
            $q->where('user_id', $this->id)
              ->orWhere('friend_id', $this->id);
        })
        ->where('status', 'accepted')
        ->count();
    
    return $count;
}
 
    /**
 * Récupère tous les amis (des deux côtés)
 */
public function getAllFriends()
{
    // Amis où l'utilisateur est user_id
    $asUser = Friend::where('user_id', $this->id)
        ->where('status', 'accepted')
        ->with('friend')
        ->get()
        ->pluck('friend');
    
    // Amis où l'utilisateur est friend_id
    $asFriend = Friend::where('friend_id', $this->id)
        ->where('status', 'accepted')
        ->with('user')
        ->get()
        ->pluck('user');
    
    return $asUser->merge($asFriend);
}
        /**
     * Récupère les demandes d'amitié reçues
     */
    public function friendRequests()
    {
        return $this->hasMany(Friend::class, 'friend_id')
            ->where('status', 'pending');
    }

    /**
     * Récupère les demandes d'amitié envoyées
     */
    public function sentRequests()
    {
        return $this->hasMany(Friend::class, 'user_id')
            ->where('status', 'pending');
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants')
            ->withTimestamps();
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function getAvatarUrlAttribute()
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=7F9CF5&background=EBF4FF';
    }

    public function getCoverUrlAttribute()
    {
        return $this->cover ? asset('storage/' . $this->cover) : 'https://images.unsplash.com/photo-1579546929518-9e396f3cc809';
    }
}