<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MedicalRecord extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'appointment_id',
        'complaints',
        'diagnosis',
        'doctor_advice',
        'requires_sick_note',
    ];

    protected $casts = [
        'requires_sick_note' => 'boolean',
        'diagnosis' => 'encrypted',
        'doctor_advice' => 'encrypted',
        'complaints' => 'encrypted',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['appointment_id', 'complaints', 'diagnosis', 'doctor_advice', 'requires_sick_note'])
            ->logOnlyDirty();
    }

    /**
     * Get the appointment that owns this medical record.
     */
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    /**
     * Get the prescriptions for this medical record.
     */
    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    /**
     * Get the sick note if exists.
     */
    public function sickNote()
    {
        return $this->hasOne(SickNote::class);
    }

    /**
     * Get activity logs for this record
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class, 'subject_id')
            ->where('subject_type', self::class);
    }
}
