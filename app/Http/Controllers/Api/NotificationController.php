<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $notifications = $user->notifications()->latest()->paginate(15);
        $unreadCount = $user->notifications()->where('is_read', false)->count();

        return response()->json([
            'status' => true,
            'message' => 'Notifications retrieved successfully',
            'data' => [
                'notifications' => $notifications,
                'unread_count' => $unreadCount,
            ],
        ], 200);
    }


    public function markAsRead(Request $request,Notification $notification)
    {
       if ($notification->user_id !== $request->user()->id) {
        return response()->json([
           'status' => false,
          'message' => 'You are not authorized to update this notification.',
           ] , 403);
        }

        $notification->update(['is_read' => true]);

        return response()->json([
            'status' => true,
            'message' => 'Notification marked as read successfully',
            'data' => $notification,
        ], 200);
    }


    public function markAllAsRead(Request $request)
    {
        $user = $request->user();
        $user->notifications()->where('is_read', false)->update(['is_read' => true]);

        return response()->json([
            'status' => true,
            'message' => 'All notifications marked as read successfully',
        ], 200);
    }
}
