<?php

namespace App\Http\Controllers\Patients;

use App\Actions\Patients\CreatePatientAction;
use App\Actions\Patients\DeletePatientAction;
use App\Actions\Patients\UpdatePatientAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\StorePatientRequest;
use App\Http\Requests\Patients\UpdatePatientRequest;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller untuk manajemen data pasien.
 */
class PatientController extends Controller
{
    /**
     * Display a listing of patients.
     */
    public function index(Request $request): View
    {
        $query = Patient::query();

        if ($search = $request->string('search')) {
            $query->where(function ($q) use ($search): void {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('patient_number', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $patients = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('patients.index', [
            'patients' => $patients,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new patient.
     */
    public function create(): View
    {
        $mothers = Patient::whereNull('mother_id')->orderBy('full_name')->get();

        return view('patients.create', [
            'mothers' => $mothers,
        ]);
    }

    /**
     * Store a newly created patient.
     */
    public function store(StorePatientRequest $request, CreatePatientAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()
            ->route('patients.index')
            ->with('success', 'Pasien berhasil didaftarkan.');
    }

    /**
     * Display the specified patient.
     */
    public function show(Patient $patient): View
    {
        $patient->load(['visits', 'pregnancies', 'immunizations', 'children', 'mother']);

        return view('patients.show', [
            'patient' => $patient,
        ]);
    }

    /**
     * Show the form for editing the specified patient.
     */
    public function edit(Patient $patient): View
    {
        $mothers = Patient::whereNull('mother_id')
            ->where('id', '!=', $patient->id)
            ->orderBy('full_name')
            ->get();

        return view('patients.edit', [
            'patient' => $patient,
            'mothers' => $mothers,
        ]);
    }

    /**
     * Update the specified patient.
     */
    public function update(UpdatePatientRequest $request, Patient $patient, UpdatePatientAction $action): RedirectResponse
    {
        $action->execute($patient, $request->validated());

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    /**
     * Remove the specified patient.
     */
    public function destroy(Patient $patient, DeletePatientAction $action): RedirectResponse
    {
        $action->execute($patient);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Pasien berhasil dihapus.');
    }
}
