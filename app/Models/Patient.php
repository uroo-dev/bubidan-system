<?php

namespace App\Models;

use Database\Factories\PatientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'patient_number',
    'nik_encrypted',
    'nik_hash',
    'full_name',
    'gender',
    'birth_date',
    'phone',
    'address',
    'blood_type',
    'allergies',
    'medical_history',
    'mother_id',
    'guardian_name',
    'birth_weight',
    'birth_length',
    'gestational_age_at_birth',
])]
#[Hidden(['nik_encrypted', 'nik_hash'])]
class Patient extends Model
{
    /** @use HasFactory<PatientFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'birth_weight' => 'decimal:2',
            'birth_length' => 'decimal:2',
            'gestational_age_at_birth' => 'integer',
        ];
    }

    /**
     * @return HasMany<Visit, $this>
     */
    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    /**
     * @return HasMany<Pregnancy, $this>
     */
    public function pregnancies(): HasMany
    {
        return $this->hasMany(Pregnancy::class);
    }

    /**
     * @return HasMany<Immunization, $this>
     */
    public function immunizations(): HasMany
    {
        return $this->hasMany(Immunization::class);
    }

    /**
     * @return BelongsTo<Patient, $this>
     */
    public function mother(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'mother_id');
    }

    /**
     * @return HasMany<Patient, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(Patient::class, 'mother_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate a sequential medical record number formatted as RM-YYYY-00001.
     */
    public static function generateNumber(): string
    {
        $year = now()->year;
        $last = static::whereYear('created_at', $year)->count() + 1;

        return 'RM-'.$year.'-'.str_pad((string) $last, 5, '0', STR_PAD_LEFT);
    }
}
