<?php

namespace App\Actions\Portal;

use App\Models\Patient;
use App\Models\Visit;

/**
 * Gather read-only data for the patient portal dashboard.
 */
class GetDashboardDataAction
{
    /**
     * Execute the action.
     *
     * @return array<string, mixed>
     */
    public function execute(int $patientId): array
    {
        $patient = Patient::find($patientId);

        if (! $patient) {
            return [];
        }

        $latestPregnancy = $patient->pregnancies()->latest()->first();
        $latestVisit = $patient->visits()->latest()->first();
        $latestAncExam = $latestPregnancy?->ancExaminations()->latest()->first();

        $nextVisit = $patient->visits()
            ->where('next_visit_date', '>=', now()->toDateString())
            ->where('status', '!=', Visit::STATUS_SELESAI)
            ->orderBy('next_visit_date', 'asc')
            ->first();

        $invoices = $patient->visits()
            ->whereHas('invoice')
            ->with('invoice')
            ->get()
            ->pluck('invoice')
            ->filter();

        $immunizations = $patient->immunizations()->orderBy('given_date', 'desc')->get();

        $kbVisit = $patient->visits()
            ->where('service_type', Visit::SERVICE_KB)
            ->whereNotNull('kb_method')
            ->latest()
            ->first();

        return [
            'patient' => $patient,
            'pregnancy' => $latestPregnancy,
            'latest_visit' => $latestVisit,
            'latest_anc_exam' => $latestAncExam,
            'next_visit' => $nextVisit,
            'invoices' => $invoices,
            'immunizations' => $immunizations,
            'kb_visit' => $kbVisit,
            'gestational_age' => $latestPregnancy?->lmp_date
                ? $latestPregnancy->lmp_date->diffInDays(now()) / 7
                : null,
            'due_date' => $latestPregnancy?->due_date,
        ];
    }
}
