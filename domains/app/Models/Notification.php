<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Notifications\NewNotification;

class Notification extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_read' => 'boolean',
        'data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRecent($query, $limit = 20)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    // Add appends to include computed attributes
    protected $appends = ['metadata'];

    // Accessor for metadata - includes triggering user info with avatar
    public function getMetadataAttribute()
    {
        $data = $this->data ?? [];

        // If we have a triggering user ID, get their info
        if (isset($data['triggered_by_user_id'])) {
            $user = User::find($data['triggered_by_user_id']);
            if ($user) {
                $data['user_name'] = $user->name;
                $data['user_avatar'] = $user->avatar;

                if ($user->avatar && !str_starts_with($user->avatar, 'http') && !str_starts_with($user->avatar, '/')) {
                    $data['user_avatar'] = '/storage/' . $user->avatar;
                }
            }
        }

        // Fallback: if user_name is already set, use it
        if (!isset($data['user_name']) && isset($data['user'])) {
            $data['user_name'] = $data['user'];
        }

        return $data;
    }

    // Helper to create notification AND send push
    public static function notify($userId, $type, $title, $message = null, $link = null, $data = null)
    {
        // Save to database
        $notification = self::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
            'data' => $data,
        ]);

        // Send Web Push notification (async via try-catch to prevent blocking)
        try {
            $user = User::find($userId);
            if ($user && $user->pushSubscriptions()->count() > 0) {
                $user->notify(new NewNotification($title, $message, $link));
            }
        } catch (\Exception $e) {
            \Log::warning('Push notification failed: ' . $e->getMessage());
        }

        return $notification;
    }
}
