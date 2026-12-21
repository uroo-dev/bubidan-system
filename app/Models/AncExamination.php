<?php

namespace App\Models;

use Database\Factories\AncExaminationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'visit_id',
    'pregnancy_id',
    'lila_cm',
    'fundal_height',
    'fetal_heart_rate',
    'presentation',
    'hb',
    'urine_protein',
    'hiv_result',
    'syphilis_result',
    'hbsag_result',
    'iron_tablets',
    'td_dose',
    'assessment',
    'plan',
    'risk_flags',
])]
class AncExamination extends Model
{
    /** @use HasFactory<AncExaminationFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'lila_cm' => 'decimal:1',
            'fundal_height' => 'decimal:1',
            'fetal_heart_rate' => 'integer',
            'hb' => 'decimal:1',
            'iron_tablets' => 'integer',
            'risk_flags' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Visit, $this>
     */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * @return BelongsTo<Pregnancy, $this>
     */
    public function pregnancy(): BelongsTo
    {
        return $this->belongsTo(Pregnancy::class);
    }

    /**
     * Hitung penanda risiko dari data ANC + visit + patient.
     * Mengembalikan array string (mis. ["Anemia", "Usia berisiko"]).
     *
     * @return list<string>
     */
    public function hitungRisiko(): array
    {
        $flags = [];
        $visit = $this->visit;
        $patient = $visit?->patient;

        $hipertensi = $visit !== null && (($visit->systolic ?? 0) >= 140 || ($visit->diastolic ?? 0) >= 90);
        if ($hipertensi) {
            $flags[] = 'Tekanan darah tinggi';
        }

        if ($hipertensi && strtolower((string) $this->urine_protein) === 'positif') {
            $flags[] = 'Waspada preeklamsia';
        }

        if ($this->lila_cm !== null && (float) $this->lila_cm < 23.5) {
            $flags[] = 'Risiko kurang energi kronis';
        }

        if ($this->hb !== null && (float) $this->hb < 11) {
            $flags[] = 'Anemia';
        }

        if ($patient?->birth_date !== null) {
            $umur = $patient->birth_date->age;
            if ($umur < 20 || $umur > 35) {
                $flags[] = 'Usia berisiko';
            }
        }

        if ($this->pregnancy !== null && $this->pregnancy->height_cm !== null && (float) $this->pregnancy->height_cm < 145) {
            $flags[] = 'Tinggi badan berisiko';
        }

        if ($this->fetal_heart_rate !== null && ($this->fetal_heart_rate < 120 || $this->fetal_heart_rate > 160)) {
            $flags[] = 'Periksa ulang janin';
        }

        foreach (['hiv_result', 'syphilis_result', 'hbsag_result'] as $field) {
            if (strtolower((string) $this->{$field}) === 'reaktif') {
                $flags[] = 'Perlu rujukan';
                break;
            }
        }

        return array_values(array_unique($flags));
    }
}
