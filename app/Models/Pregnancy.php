<?php

namespace App\Models;

use Database\Factories\PregnancyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'patient_id',
    'gravida',
    'para',
    'abortus',
    'lmp_date',
    'due_date',
    'height_cm',
    'status',
])]
class Pregnancy extends Model
{
    /** @use HasFactory<PregnancyFactory> */
    use HasFactory;

    public const STATUS_AKTIF = 'aktif';

    public const STATUS_SELESAI = 'selesai';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gravida' => 'integer',
            'para' => 'integer',
            'abortus' => 'integer',
            'lmp_date' => 'date',
            'due_date' => 'date',
            'height_cm' => 'decimal:1',
        ];
    }

    /**
     * @return BelongsTo<Patient, $this>
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * @return HasMany<AncExamination, $this>
     */
    public function ancExaminations(): HasMany
    {
        return $this->hasMany(AncExamination::class);
    }
}
