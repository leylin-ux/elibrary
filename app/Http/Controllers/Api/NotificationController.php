<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Retrieve notifications for the Android App.
     * GET /api/notifications
     */
    public function index(Request $request): JsonResponse
    {
        $query = AdminNotification::query();
        $user = $this->resolveUser($request);

        if ($user) {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereNull('user_id');
            });
        } else {
            $query->whereNull('user_id');
        }

        $notifications = $query->orderBy('created_at', 'desc')->take(50)->get();

        $formatted = $notifications->map(fn($item) => [
            'id' => (int) $item->id,
            'book_id' => $item->book_id ? (int) $item->book_id : 0,
            'title' => (string) $item->title,
            'message' => (string) $item->message,
            'type' => (string) $item->type,
            'is_read' => (bool) $item->is_read,
            'created_at' => $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '',
        ]);

        return response()->json($formatted);
    }

    /**
     * Mark all notifications as read for current user
     * POST /api/notifications/mark-read
     */
    public function markAllRead(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        $query = AdminNotification::where('is_read', false);

        if ($user) {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereNull('user_id');
            });
        }

        $query->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'បានសម្គាល់ថាអានរួចរាល់',
        ]);
    }

    private function resolveUser(Request $request): ?User
    {
        $token = $request->bearerToken() ?: $request->input('token');
        if ($token) {
            $user = User::where('remember_token', $token)->first();
            if ($user) return $user;
        }
        if ($request->filled('user_id') && (int) $request->input('user_id') > 0) {
            return User::find((int) $request->input('user_id'));
        }
        if ($request->header('X-User-Id') && (int) $request->header('X-User-Id') > 0) {
            return User::find((int) $request->header('X-User-Id'));
        }
        return null;
    }
}
