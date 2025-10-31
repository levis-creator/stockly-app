<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Application\ActivityLog\Services\ActivityLogService;
use App\Http\Controllers\Controller;
use App\Interfaces\Http\Resources\NotificationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(
        private ActivityLogService $activityLogService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $notifications = $this->activityLogService->getNotifications($user->id);

        return response()->json([
            'success' => true,
            'data' => NotificationResource::collection($notifications),
            'message' => 'Notifications retrieved successfully',
        ]);
    }

    public function unread(Request $request): JsonResponse
    {
        $user = $request->user();
        $notifications = $this->activityLogService->getUnreadNotifications($user->id);

        return response()->json([
            'success' => true,
            'data' => NotificationResource::collection($notifications),
            'message' => 'Unread notifications retrieved successfully',
        ]);
    }

    public function markAsRead(string $id): JsonResponse
    {
        $marked = $this->activityLogService->markNotificationAsRead($id);

        if (!$marked) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read',
        ]);
    }
}
