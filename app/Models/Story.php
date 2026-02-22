<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    protected $fillable = [
        'user_id', 'media', 'type', 'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function views() {
        return $this->hasMany(StoryView::class);
    }

    public function isViewedBy($user_id) {
        return $this->views()->where('user_id', $user_id)->exists();
    }
}