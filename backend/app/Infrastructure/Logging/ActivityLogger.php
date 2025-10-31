<?php

namespace App\Infrastructure\Logging;

use App\Domain\ActivityLog\Models\ActivityLog;
use App\Domain\ActivityLog\Models\Notification;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    public function log(string $action, Model $model, ?string $description = null): ActivityLog
    {
        return ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'description' => $description ?? $this->generateDescription($action, $model),
        ]);
    }

    public function logCreated(Model $model, ?string $description = null): ActivityLog
    {
        return $this->log('created', $model, $description);
    }

    public function logUpdated(Model $model, ?string $description = null): ActivityLog
    {
        return $this->log('updated', $model, $description);
    }

    public function logDeleted(Model $model, ?string $description = null): ActivityLog
    {
        return $this->log('deleted', $model, $description);
    }

    public function createNotification(string $userId, string $type, string $message): Notification
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'message' => $message,
        ]);
    }

    public function createLowStockNotification(string $userId, string $productName): Notification
    {
        return $this->createNotification(
            $userId,
            'low_stock',
            "Product '{$productName}' is running low on stock"
        );
    }

    public function createSaleNotification(string $userId, float $amount): Notification
    {
        return $this->createNotification(
            $userId,
            'sale_completed',
            "Sale completed for amount: " . number_format($amount, 2)
        );
    }

    private function generateDescription(string $action, Model $model): string
    {
        $modelName = class_basename($model);
        
        return match($action) {
            'created' => "Created {$modelName} with ID: {$model->id}",
            'updated' => "Updated {$modelName} with ID: {$model->id}",
            'deleted' => "Deleted {$modelName} with ID: {$model->id}",
            default => "{$action} {$modelName} with ID: {$model->id}",
        };
    }
}
