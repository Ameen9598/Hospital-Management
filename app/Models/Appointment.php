<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_date',
        'slot_time',
        'token_number',
        'status',
        'visit_type',
        'notes',
    ];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function prescription(): HasOne
    {
        return $this->hasOne(Prescription::class);
    }

    public function bill(): HasOne
    {
        return $this->hasOne(Bill::class);
    }

    public function getFormattedTokenAttribute(): string
    {
        return sprintf('T-%03d', $this->token_number);
    }

    /**
     * Compute next sequential token number for a given date.
     */
    public static function nextTokenForDate(string $date): int
    {
        return DB::transaction(function () use ($date) {
            $max = static::whereDate('appointment_date', $date)
                ->lockForUpdate()
                ->max('token_number');

            return ((int) $max) + 1;
        });
    }
}
