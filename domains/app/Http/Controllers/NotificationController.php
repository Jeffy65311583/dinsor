<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $allowedTypes = ['doc_updated', 'mentioned', 'member_added', 'permission_changed', 'test'];

        $notifications = Notification::where('user_id', $request->user()->id)
            ->whereIn('type', $allowedTypes)
            ->recent(50)
            ->get();

        return response()->json($notifications);
    }

    public function unreadCount(Request $request)
    {
        $allowedTypes = ['doc_updated', 'mentioned', 'member_added', 'permission_changed', 'test'];

        $count = Notification::where('user_id', $request->user()->id)
            ->whereIn('type', $allowedTypes)
            ->unread()
            ->count();

        return response()->json(['count' => $count]);
    }

    // Mark as read
    public function markAsRead(Request $request, $id)
    {
        $notification = Notification::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $notification->update(['is_read' => true]);

        return response()->json(['message' => 'Marked as read']);
    }

    // Mark all as read
    public function markAllAsRead(Request $request)
    {
        Notification::where('user_id', $request->user()->id)
            ->unread()
            ->update(['is_read' => true]);

        return response()->json(['message' => 'All marked as read']);
    }

    // Delete notification
    public function destroy(Request $request, $id)
    {
        $notification = Notification::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $notification->delete();

        return response()->json(['message' => 'Deleted']);
    }

    // Send a test push notification to the current user
    public function sendTestPush(Request $request)
    {
        $user = $request->user();

        // Create notification (this will also trigger push via Notification::notify)
        Notification::notify(
            $user->id,
            'test',
            '🎉 ทดสอบ Push Notification!',
            'ถ้าคุณเห็นแจ้งเตือนนี้ แสดงว่าระบบทำงานได้ถูกต้อง',
            '/dashboard',
            [
                'triggered_by_user_id' => $user->id,
                'user_name' => $user->name,
                'user_avatar' => $user->avatar
            ]
        );

        return response()->json([
            'message' => 'Test notification sent!',
            'subscriptions' => $user->pushSubscriptions()->count()
        ]);
    }
}
