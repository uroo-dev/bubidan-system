<?php

namespace App\Actions\Visits;

use App\Enums\ServiceType;
use App\Models\AuditLog;
use App\Models\Visit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Create a new visit with automatic daily queue number.
 */
class CreateVisitAction
{
    /**
     * Execute the action.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Visit
    {
        $serviceType = $data['service_type'] ?? ServiceType::UMUM->value;
        $visitDate = $data['visit_date'] ?? now()->toDateString();

        // Generate nomor antrean otomatis per hari per jenis layanan
        $queueNumber = $this->generateQueueNumber($serviceType, $visitDate);

        $visit = Visit::create([
            'patient_id' => $data['patient_id'],
            'user_id' => Auth::id(),
            'visit_date' => $visitDate,
            'queue_number' => $queueNumber,
            'service_type' => $serviceType,
            'status' => Visit::STATUS_MENUNGGU,
            'complaint' => $data['complaint'] ?? null,
            'weight' => $data['weight'] ?? null,
            'height' => $data['height'] ?? null,
            'systolic' => $data['systolic'] ?? null,
            'diastolic' => $data['diastolic'] ?? null,
            'temperature' => $data['temperature'] ?? null,
            'kb_method' => $data['kb_method'] ?? null,
            'notes' => $data['notes'] ?? null,
            'next_visit_date' => $data['next_visit_date'] ?? null,
        ]);

        AuditLog::catat(
            'create',
            $visit,
            [],
            $this->auditNewValues($visit),
            'Pendaftaran kunjungan pasien'
        );

        return $visit;
    }

    /**
     * Generate daily queue number per service type.
     */
    private function generateQueueNumber(string $serviceType, string $visitDate): int
    {
        $max = DB::table('visits')
            ->where('service_type', $serviceType)
            ->where('visit_date', $visitDate)
            ->max('queue_number');

        return (int) $max + 1;
    }

    /**
     * Get audit new values.
     *
     * @return array<string, mixed>
     */
    private function auditNewValues(Visit $visit): array
    {
        return [
            'patient_id' => $visit->patient_id,
            'user_id' => $visit->user_id,
            'visit_date' => $visit->visit_date?->toDateString(),
            'queue_number' => $visit->queue_number,
            'service_type' => $visit->service_type,
            'status' => $visit->status,
            'complaint' => $visit->complaint,
            'weight' => $visit->weight,
            'height' => $visit->height,
            'systolic' => $visit->systolic,
            'diastolic' => $visit->diastolic,
            'temperature' => $visit->temperature,
            'kb_method' => $visit->kb_method,
            'next_visit_date' => $visit->next_visit_date?->toDateString(),
        ];
    }
}
