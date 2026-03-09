<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'ip_address',
        'user_agent',
        'success',
        'failure_reason',
        'attempted_at',
    ];

    protected $casts = [
        'success' => 'boolean',
        'attempted_at' => 'datetime',
    ];

    /**
     * Get the user who attempted to login.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    /**
     * Get recent failed attempts from same IP
     */
    public static function recentFailedAttempts($ipAddress, $minutes = 60)
    {
        return static::where('ip_address', $ipAddress)
            ->where('success', false)
            ->where('attempted_at', '>=', now()->subMinutes($minutes))
            ->count();
    }

    /**
     * Check if IP should be rate limited
     */
    public static function isIpRateLimited($ipAddress, $maxAttempts = 5, $minutes = 15)
    {
        return static::recentFailedAttempts($ipAddress, $minutes) >= $maxAttempts;
    }
}
