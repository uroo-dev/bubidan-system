<?php

namespace App\Http\Controllers\Portal;

use App\Actions\Portal\CreatePatientAccountAction;
use App\Http\Controllers\Controller;
// Reusing for patient_id validation
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;

/**
 * Controller untuk membuat akun portal pasien (oleh admin/bidan).
 */
class PatientAccountController extends Controller
{
    /**
     * Create a patient account.
     */
    public function store(CreatePatientAccountAction $action): RedirectResponse
    {
        $validated = request()->validate([
            'patient_id' => ['required', 'exists:patients,id'],
        ]);

        $action->execute($validated);

        return redirect()
            ->back()
            ->with('success', 'Akun portal pasien berhasil dibuat. Silakan beritahukan pasien untuk mengaktifkan akun melalui WhatsApp.');
    }
}
