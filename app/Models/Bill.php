<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'bill_number',
        'appointment_id',
        'patient_id',
        'consultation_fee',
        'medicine_charges',
        'other_charges',
        'discount',
        'total_amount',
        'payment_mode',
        'payment_status',
        'billed_at',
    ];

    protected $casts = [
        'consultation_fee' => 'decimal:2',
        'medicine_charges' => 'decimal:2',
        'other_charges' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'billed_at' => 'datetime',
    ];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BillItem::class);
    }

    public static function generateBillNumber(): string
    {
        $year = now()->format('Y');
        $lastId = (int) static::max('id') + 1;

        return sprintf('INV-%s-%04d', $year, $lastId);
    }
}
