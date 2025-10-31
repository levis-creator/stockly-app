<?php

namespace App\Application\ActivityLog\Services;

use App\Domain\ActivityLog\Models\ActivityLog;
use App\Domain\ActivityLog\Models\Notification;
use Illuminate\Database\Eloquent\Collection;

class ActivityLogService
{
    public function logActivity(string $action, string $modelType, string $modelId, ?string $description = null): ActivityLog
    {
        return ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'description' => $description,
        ]);
    }

    public function getActivityLogs(string $userId = null): Collection
    {
        $query = ActivityLog::with(['user']);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function createNotification(string $userId, string $type, string $message): Notification
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'message' => $message,
        ]);
    }

    public function getNotifications(string $userId): Collection
    {
        return Notification::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getUnreadNotifications(string $userId): Collection
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function markNotificationAsRead(string $notificationId): bool
    {
        $notification = Notification::find($notificationId);
        if ($notification) {
            $notification->markAsRead();
            return true;
        }
        return false;
    }
}
