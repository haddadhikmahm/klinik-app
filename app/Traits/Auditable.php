<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

/**
 * Auditable Trait
 * Automatically logs all changes to models
 */
trait Auditable
{
    /**
     * Boot the trait
     */
    public static function bootAuditable()
    {
        static::created(function ($model) {
            $model->logActivity('created', $model->getAttributes());
        });

        static::updated(function ($model) {
            $changes = $model->getChanges();
            $model->logActivity('updated', [
                'before' => $model->getOriginal(),
                'after' => $changes,
            ]);
        });

        static::deleted(function ($model) {
            $model->logActivity('deleted', $model->getAttributes());
        });
    }

    /**
     * Log an activity
     */
    public function logActivity(string $event, array $properties = []): void
    {
        ActivityLog::create([
            'log_name' => 'default',
            'description' => class_basename($this) . ' ' . $event,
            'causer_id' => Auth::id(),
            'subject_type' => self::class,
            'subject_id' => $this->id,
            'event' => $event,
            'properties' => $properties,
        ]);
    }

    /**
     * Get all activity logs for this model
     */
    public function activityLogs()
    {
        return ActivityLog::where('subject_type', self::class)
            ->where('subject_id', $this->id)
            ->latest('logged_at')
            ->get();
    }
}
