<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['notifications' => [], 'unread_count' => 0, 'total_unread' => 0]);
        }
        $query = DB::table('notifications')
            ->where('notifiable_type', get_class($user))
            ->where('notifiable_id', $user->getKey())
            ->orderByDesc('created_at');

        if ($request->boolean('unread')) {
            $query->whereNull('read_at');
        }

        $notifications = $query->take(50)->get();

        $unreadCount = DB::table('notifications')
            ->where('notifiable_type', get_class($user))
            ->where('notifiable_id', $user->getKey())
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => (int) $unreadCount,
            'total_unread' => (int) $unreadCount,
        ]);
    }

    public function markRead(Request $request, string $id): JsonResponse
    {
        $user = auth()->user();

        $affected = DB::table('notifications')
            ->where('id', $id)
            ->where('notifiable_type', get_class($user))
            ->where('notifiable_id', $user->getKey())
            ->update(['read_at' => now()]);

        if ($affected === 0) {
            return response()->json(['error' => 'Not found'], 404);
        }

        return response()->json(['ok' => true]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $user = auth()->user();

        DB::table('notifications')
            ->where('notifiable_type', get_class($user))
            ->where('notifiable_id', $user->getKey())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    public function deleteNotification(string $id): JsonResponse
    {
        $user = auth()->user();

        $affected = DB::table('notifications')
            ->where('id', $id)
            ->where('notifiable_type', get_class($user))
            ->where('notifiable_id', $user->getKey())
            ->delete();

        if ($affected === 0) {
            return response()->json(['error' => 'Not found'], 404);
        }

        return response()->json(['ok' => true]);
    }

    public function unreadBadge(): JsonResponse
    {
        $user = auth()->user();

        $unreadCount = DB::table('notifications')
            ->where('notifiable_type', get_class($user))
            ->where('notifiable_id', $user->getKey())
            ->whereNull('read_at')
            ->count();

        return response()->json(['unread_count' => (int) $unreadCount]);
    }
}
