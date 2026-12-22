<?php

namespace App\Actions\Referrals;

use App\Enums\ServiceType;
use App\Models\AuditLog;
use App\Models\Referral;
use App\Models\Visit;

/**
 * Create a new referral with auto-filled patient identity, vital signs, and risk flags.
 */
class CreateReferralAction
{
    /**
     * Execute the action.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Referral
    {
        $visit = Visit::find($data['visit_id']);

        $referral = Referral::create([
            'visit_id' => $data['visit_id'],
            'destination' => $data['destination'],
            'reason' => $data['reason'],
            'findings' => $data['findings'] ?? null,
            'action_taken' => $data['action_taken'] ?? null,
            'referred_at' => now(),
            'status' => Referral::STATUS_TERKIRIM,
            'feedback' => null,
        ]);

        AuditLog::catat(
            'create',
            $referral,
            [],
            [
                'visit_id' => $referral->visit_id,
                'destination' => $referral->destination,
                'reason' => $referral->reason,
                'findings' => $referral->findings,
                'action_taken' => $referral->action_taken,
                'referred_at' => $referral->referred_at,
                'status' => $referral->status,
            ],
            'Pembuatan rujukan'
        );

        return $referral->fresh();
    }

    /**
     * Get auto-filled referral data from visit, patient, and ANC examination.
     *
     * @return array<string, mixed>
     */
    public static function autoFill(int $visitId): array
    {
        $visit = Visit::with(['patient', 'ancExam'])->find($visitId);

        if (! $visit) {
            return [];
        }

        $patient = $visit->patient;
        $ancExam = $visit->ancExam;

        $findings = [];
        if ($visit->systolic && $visit->diastolic) {
            $findings[] = "TD: {$visit->systolic}/{$visit->diastolic} mmHg";
        }
        if ($visit->weight) {
            $findings[] = "BB: {$visit->weight} kg";
        }
        if ($ancExam?->hb) {
            $findings[] = "Hb: {$ancExam->hb} g/dL";
        }
        if ($ancExam?->lila_cm) {
            $findings[] = "LiLA: {$ancExam->lila_cm} cm";
        }
        if ($ancExam?->risk_flags && count($ancExam->risk_flags) > 0) {
            $findings[] = 'Penanda risiko: '.implode(', ', $ancExam->risk_flags);
        }

        return [
            'patient_name' => $patient?->full_name,
            'patient_number' => $patient?->patient_number,
            'visit_date' => $visit->visit_date?->format('d M Y'),
            'service_type' => ServiceType::tryFrom($visit->service_type)?->label() ?? $visit->service_type,
            'findings' => implode("\n", $findings),
            'risk_flags' => $ancExam?->risk_flags ?? [],
            'allergies' => $patient?->allergies,
        ];
    }
}
