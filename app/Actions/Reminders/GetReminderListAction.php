<?php

namespace App\Actions\Reminders;

use App\Enums\ServiceType;
use App\Models\Visit;

/**
 * Get list of patients who need reminders.
 *
 * Includes patients with next_visit_date today, within 3 days, or overdue,
 * who have not been reminded yet (reminded_at is null) and whose visit status is not selesai.
 *
 * @return list<array<string, mixed>>
 */
class GetReminderListAction
{
    /**
     * Execute the action.
     *
     * @return list<array<string, mixed>>
     */
    public function execute(): array
    {
        $visits = Visit::with(['patient'])
            ->whereNull('reminded_at')
            ->where('status', '!=', Visit::STATUS_SELESAI)
            ->where(function ($query): void {
                $query->where('next_visit_date', '<=', now()->addDays(3)->toDateString())
                    ->orWhere('next_visit_date', '<', now()->toDateString());
            })
            ->orderBy('next_visit_date', 'asc')
            ->get();

        return $visits->map(function (Visit $visit): array {
            $patient = $visit->patient;

            return [
                'visit_id' => $visit->id,
                'patient_id' => $patient->id,
                'patient_name' => $patient->full_name,
                'patient_number' => $patient->patient_number,
                'phone' => $patient->phone,
                'next_visit_date' => $visit->next_visit_date?->format('d M Y'),
                'service_type' => ServiceType::tryFrom($visit->service_type)?->label() ?? $visit->service_type,
                'is_overdue' => $visit->next_visit_date < now()->toDateString(),
                'days_until_visit' => $visit->next_visit_date?->diffInDays(now()),
                'wa_url' => 'https://wa.me/'.preg_replace('/[^0-9]/', '', $patient->phone),
            ];
        })->all();
    }
}
