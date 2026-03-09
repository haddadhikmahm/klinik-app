<?php

namespace App\Models;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'nik',
        'name',
        'date_of_birth',
        'gender',
        'address',
        'phone',
        'email',
        'occupation',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Get the appointments for this patient.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Get the medical records for this patient.
     */
    public function medicalRecords(): HasMany
    {
        return $this->hasManyThrough(MedicalRecord::class, Appointment::class);
    }

    /**
     * Get patient age
     */
    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->age;
    }

    /**
     * Get latest appointment
     */
    public function latestAppointment()
    {
        return $this->appointments()->latest('appointment_date')->first();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logUnguarded()->logOnlyDirty();
    }
}
