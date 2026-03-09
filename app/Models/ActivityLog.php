<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    protected $table = 'activity_logs';

    protected $fillable = [
        'log_name',
        'description',
        'causer_id',
        'subject_type',
        'subject_id',
        'event',
        'properties',
        'logged_at',
    ];

    protected $casts = [
        'properties' => 'json',
        'logged_at' => 'datetime',
    ];

    /**
     * Get the user that caused the activity.
     */
    public function causer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'causer_id');
    }

    /**
     * Get the subject of the activity polymorphically.
     */
    public function subject()
    {
        return $this->morphTo('subject');
    }
}
