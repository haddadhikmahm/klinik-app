<?php

namespace App\Models;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'appointment_id',
        'consultation_fee',
        'total_medicine_cost',
        'grand_total',
        'amount_paid',
        'change',
        'payment_method',
        'payment_status',
        'paid_at',
        'receipt_number',
        'notes',
    ];

    protected $casts = [
        'consultation_fee' => 'decimal:2',
        'total_medicine_cost' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'change' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    /**
     * Get the appointment for this transaction.
     */
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    /**
     * Generate unique receipt number
     */
    public static function generateReceiptNumber(): string
    {
        return 'RCP-' . now()->format('YmdHis') . '-' . random_int(1000, 9999);
    }

    /**
     * Calculate change
     */
    public function calculateChange(): void
    {
        $this->change = $this->amount_paid - $this->grand_total;
        $this->save();
    }

    /**
     * Mark as paid
     */
    public function markAsPaid(): void
    {
        $this->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        // Update appointment status to done
        $this->appointment->update(['status' => 'done', 'completed_at' => now()]);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logUnguarded()->logOnlyDirty();
    }
}
