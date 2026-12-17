<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_code',
        'name',
        'phone',
        'age',
        'gender',
        'blood_group',
        'address',
    ];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }

    /**
     * Generate the next sequential patient code (e.g., HMS-2026-0011).
     */
    public static function generatePatientCode(): string
    {
        $year = now()->format('Y');
        $lastId = (int) static::max('id') + 1;

        return sprintf('HMS-%s-%04d', $year, $lastId);
    }
}
