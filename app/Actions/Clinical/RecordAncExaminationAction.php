<?php

namespace App\Actions\Clinical;

use App\Models\AncExamination;
use App\Models\AuditLog;

/**
 * Record ANC examination with automatic risk flag computation.
 */
class RecordAncExaminationAction
{
    /**
     * Execute the action.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): AncExamination
    {
        $exam = AncExamination::create([
            'visit_id' => $data['visit_id'],
            'pregnancy_id' => $data['pregnancy_id'],
            'lila_cm' => $data['lila_cm'] ?? null,
            'fundal_height' => $data['fundal_height'] ?? null,
            'fetal_heart_rate' => $data['fetal_heart_rate'] ?? null,
            'presentation' => $data['presentation'] ?? null,
            'hb' => $data['hb'] ?? null,
            'urine_protein' => $data['urine_protein'] ?? null,
            'hiv_result' => $data['hiv_result'] ?? null,
            'syphilis_result' => $data['syphilis_result'] ?? null,
            'hbsag_result' => $data['hbsag_result'] ?? null,
            'iron_tablets' => $data['iron_tablets'] ?? null,
            'td_dose' => $data['td_dose'] ?? null,
            'assessment' => $data['assessment'] ?? null,
            'plan' => $data['plan'] ?? null,
        ]);

        // Hitung penanda risiko otomatis
        $riskFlags = $exam->hitungRisiko();
        $exam->update(['risk_flags' => $riskFlags]);

        AuditLog::catat(
            'create',
            $exam,
            [],
            [
                'visit_id' => $exam->visit_id,
                'pregnancy_id' => $exam->pregnancy_id,
                'lila_cm' => $exam->lila_cm,
                'fundal_height' => $exam->fundal_height,
                'fetal_heart_rate' => $exam->fetal_heart_rate,
                'presentation' => $exam->presentation,
                'hb' => $exam->hb,
                'urine_protein' => $exam->urine_protein,
                'hiv_result' => $exam->hiv_result,
                'syphilis_result' => $exam->syphilis_result,
                'hbsag_result' => $exam->hbsag_result,
                'iron_tablets' => $exam->iron_tablets,
                'td_dose' => $exam->td_dose,
                'assessment' => $exam->assessment,
                'plan' => $exam->plan,
                'risk_flags' => $exam->risk_flags,
            ],
            'Pemeriksaan ANC'
        );

        return $exam->fresh();
    }
}
