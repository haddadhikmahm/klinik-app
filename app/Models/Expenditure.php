<?php

namespace App\Models;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expenditure extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'category',
        'description',
        'amount',
        'expenditure_date',
        'supplier_id',
        'reference_number',
        'payment_status',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expenditure_date' => 'date',
    ];

    /**
     * Get the supplier for this expenditure.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Mark as paid
     */
    public function markAsPaid(): void
    {
        $this->update(['payment_status' => 'paid']);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logUnguarded()->logOnlyDirty();
    }
}
