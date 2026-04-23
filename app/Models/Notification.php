<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'link',
        'is_read',
        'is_admin_only'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_admin_only' => 'boolean',
    ];

    /**
     * Get the user that owns the Notification
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include unread notifications.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope a query to only include notifications for a specific user or admin.
     */
    public function scopeForUser($query, $user)
    {
        if ($user->type == 0) { // Admin
            return $query->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('user_id', null)
                  ->orWhere('is_admin_only', true);
            });
        }

        return $query->where('user_id', $user->id);
    }
}
