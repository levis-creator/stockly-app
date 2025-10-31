<?php

namespace App\Domain\Observers;

use App\Domain\ActivityLog\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogObserver
{
    public function created(Model $model): void
    {
        $this->logActivity($model, 'created');
    }

    public function updated(Model $model): void
    {
        $this->logActivity($model, 'updated');
    }

    public function deleted(Model $model): void
    {
        $this->logActivity($model, 'deleted');
    }

    private function logActivity(Model $model, string $action): void
    {
        // Skip logging for ActivityLog model itself to prevent infinite loops
        if ($model instanceof ActivityLog) {
            return;
        }
        
        // Get the authenticated user ID based on the current guard
        $userId = null;
        
        if (Auth::guard('admin')->check()) {
            // For admin actions, we don't log user_id since admins aren't in the users table
            $userId = null;
        } elseif (Auth::check()) {
            // For regular user actions, use the user ID
            $userId = Auth::id();
        }
        
        ActivityLog::create([
            'user_id' => $userId,
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'description' => $this->generateDescription($model, $action),
        ]);
    }

    private function generateDescription(Model $model, string $action): string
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
