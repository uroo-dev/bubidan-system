<?php

namespace App\Actions\Reports;

use App\Models\AncExamination;
use App\Models\Immunization;
use App\Models\Referral;
use App\Models\Visit;

/**
 * Generate clinical report data.
 */
class GenerateClinicalReportAction
{
    /**
     * Execute the action.
     *
     * @return array<string, mixed>
     */
    public function execute(string $startDate, string $endDate): array
    {
        $ancVisits = Visit::whereBetween('visit_date', [$startDate, $endDate])
            ->where('service_type', Visit::SERVICE_ANC)
            ->get();

        $ancK1 = $ancVisits->where('queue_number', 1)->count();
        $ancK4 = $ancVisits->where('queue_number', 4)->count();
        $ancK6 = $ancVisits->where('queue_number', 6)->count();

        $riskCases = AncExamination::whereHas('visit', function ($q) use ($startDate, $endDate): void {
            $q->whereBetween('visit_date', [$startDate, $endDate]);
        })->whereNotNull('risk_flags')
            ->whereRaw("risk_flags != '[]' AND risk_flags != 'null'")
            ->count();

        $kbByMethod = Visit::whereBetween('visit_date', [$startDate, $endDate])
            ->where('service_type', Visit::SERVICE_KB)
            ->whereNotNull('kb_method')
            ->get()
            ->groupBy('kb_method')
            ->map(fn ($group) => $group->count())
            ->all();

        $immunizationCount = Immunization::whereBetween('given_date', [$startDate, $endDate])->count();
        $referralCount = Referral::whereBetween('referred_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])->count();

        return [
            'anc_k1' => $ancK1,
            'anc_k4' => $ancK4,
            'anc_k6' => $ancK6,
            'risk_cases' => $riskCases,
            'kb_by_method' => $kbByMethod,
            'immunization_count' => $immunizationCount,
            'referral_count' => $referralCount,
        ];
    }
}
