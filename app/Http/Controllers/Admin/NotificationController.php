<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Auth;

class NotificationController extends Controller
{
    /**
     * Get latest notifications for the navbar.
     */
    public function getLatest()
    {
        $notifications = Notification::forUser(Auth::user())
            ->unread()
            ->latest()
            ->limit(10)
            ->get();

        $unreadCount = Notification::forUser(Auth::user())
            ->unread()
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount
        ]);
    }

    /**
     * Mark a notification as read.
     */
    public function markAsRead(Request $request, $id)
    {
        $notification = Notification::forUser(Auth::user())
            ->where('id', $id)
            ->first();

        if ($notification) {
            $notification->update(['is_read' => true]);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        Notification::forUser(Auth::user())
            ->unread()
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    /**
     * List all notifications (for a dedicated page).
     */
    public function index()
    {
        $notifications = Notification::forUser(Auth::user())
            ->latest()
            ->paginate(20);

        return view('admin.notifications.index', compact('notifications'));
    }
}
