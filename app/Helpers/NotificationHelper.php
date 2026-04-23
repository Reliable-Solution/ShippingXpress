<?php

namespace App\Helpers;

use App\Models\Notification;
use Illuminate\Support\Facades\Log;

class NotificationHelper
{
    /**
     * Send a notification to a specific user or as an admin-only alert.
     *
     * @param int|null $userId Target user ID (null for broadcast/admin-only)
     * @param string $title
     * @param string|null $message
     * @param string $type wallet, order, ticket, system
     * @param string|null $link
     * @param bool $isAdminOnly
     * @return Notification
     */
    public static function send($userId, $title, $message = null, $type = 'system', $link = null, $isAdminOnly = false)
    {
        try {
            $notification = Notification::create([
                'user_id' => $userId,
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'link' => $link,
                'is_read' => false,
                'is_admin_only' => $isAdminOnly
            ]);
            Log::info("Notification created: ID " . $notification->id);
            return $notification;
        } catch (\Exception $e) {
            
            Log::error("Failed to create notification: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Helper to send an admin-only notification.
     */
    public static function sendAdmin($title, $message = null, $type = 'system', $link = null)
    {
        return self::send(null, $title, $message, $type, $link, true);
    }
}
