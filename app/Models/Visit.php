<?php

namespace App\Models;

use Database\Factories\VisitFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'patient_id',
    'user_id',
    'visit_date',
    'queue_number',
    'service_type',
    'status',
    'complaint',
    'weight',
    'height',
    'systolic',
    'diastolic',
    'temperature',
    'kb_method',
    'notes',
    'next_visit_date',
    'reminded_at',
])]
class Visit extends Model
{
    /** @use HasFactory<VisitFactory> */
    use HasFactory;

    public const SERVICE_ANC = 'anc';

    public const SERVICE_KB = 'kb';

    public const SERVICE_IMUNISASI = 'imunisasi';

    public const SERVICE_ANAK = 'periksa_anak';

    public const SERVICE_UMUM = 'umum';

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DILAYANI = 'dilayani';

    public const STATUS_SELESAI = 'selesai';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'next_visit_date' => 'date',
            'reminded_at' => 'datetime',
            'queue_number' => 'integer',
            'weight' => 'decimal:2',
            'height' => 'decimal:1',
            'systolic' => 'integer',
            'diastolic' => 'integer',
            'temperature' => 'decimal:1',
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
     * @return BelongsTo<User, $this>
     */
    public function bidan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return HasOne<AncExamination, $this>
     */
    public function ancExam(): HasOne
    {
        return $this->hasOne(AncExamination::class);
    }

    /**
     * @return HasOne<Invoice, $this>
     */
    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    /**
     * @return HasMany<Referral, $this>
     */
    public function referrals(): HasMany
    {
        return $this->hasMany(Referral::class);
    }

    /**
     * @return HasMany<Immunization, $this>
     */
    public function immunizations(): HasMany
    {
        return $this->hasMany(Immunization::class);
    }
}
