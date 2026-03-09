<?php

namespace App\Models;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Appointment extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'queue_number',
        'status',
        'appointment_date',
        'consulted_at',
        'completed_at',
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'consulted_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the patient for this appointment.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the doctor for this appointment.
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /**
     * Get the medical record for this appointment.
     */
    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class);
    }

    /**
     * Get the transaction for this appointment.
     */
    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

    /**
     * Generate next queue number for today
     */
    public static function getNextQueueNumber(string $date): int
    {
        return static::where('appointment_date', $date)->max('queue_number') + 1;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logUnguarded()->logOnlyDirty();
    }
}
