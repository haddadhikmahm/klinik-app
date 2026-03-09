<?php

namespace App\Models;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'employee_id',
        'attendance_date',
        'check_in',
        'check_out',
        'status',
        'working_hours',
        'notes',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'working_hours' => 'decimal:2',
    ];

    /**
     * Get the employee for this attendance.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Calculate working hours from check_in and check_out
     */
    public function calculateWorkingHours(): void
    {
        if ($this->check_in && $this->check_out) {
            $checkIn = \Carbon\Carbon::createFromTimeString($this->check_in);
            $checkOut = \Carbon\Carbon::createFromTimeString($this->check_out);
            $this->working_hours = round($checkOut->diffInMinutes($checkIn) / 60, 2);
            $this->save();
        }
    }

    /**
     * Check in
     */
    public function checkIn(): void
    {
        $this->update([
            'check_in' => now()->toTimeString(),
            'status' => 'present',
        ]);
    }

    /**
     * Check out
     */
    public function checkOut(): void
    {
        $this->update(['check_out' => now()->toTimeString()]);
        $this->calculateWorkingHours();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logUnguarded()->logOnlyDirty();
    }
}
