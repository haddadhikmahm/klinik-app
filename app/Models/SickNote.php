<?php

namespace App\Models;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SickNote extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'medical_record_id',
        'note_number',
        'start_date',
        'end_date',
        'duration_days',
        'notes',
        'printed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'printed_at' => 'datetime',
    ];

    /**
     * Get the medical record for this sick note.
     */
    public function medicalRecord(): BelongsTo
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    /**
     * Mark as printed
     */
    public function markAsPrinted(): void
    {
        $this->update(['printed_at' => now()]);
    }

    /**
     * Check if note is still valid
     */
    public function isValid(): bool
    {
        return now()->lessThanOrEqualTo($this->end_date);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logUnguarded()->logOnlyDirty();
    }
}
