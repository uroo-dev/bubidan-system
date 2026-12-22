<?php

namespace App\Http\Controllers\Immunizations;

use App\Actions\Immunizations\RecordImmunizationAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Immunizations\StoreImmunizationRequest;
use App\Models\Immunization;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Controller untuk manajemen data imunisasi.
 */
class ImmunizationController extends Controller
{
    /**
     * Display a listing of immunizations.
     */
    public function index(): View
    {
        $immunizations = Immunization::with(['patient'])->latest()->paginate(15);

        return view('immunizations.index', [
            'immunizations' => $immunizations,
        ]);
    }

    /**
     * Show the form for creating a new immunization.
     */
    public function create(): View
    {
        $patients = Patient::orderBy('full_name')->limit(100)->get();

        return view('immunizations.create', [
            'patients' => $patients,
        ]);
    }

    /**
     * Store a newly created immunization.
     */
    public function store(StoreImmunizationRequest $request, RecordImmunizationAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()
            ->route('immunizations.index')
            ->with('success', 'Data imunisasi berhasil dicatat.');
    }

    /**
     * Display the specified immunization.
     */
    public function show(Immunization $immunization): View
    {
        $immunization->load('patient');

        return view('immunizations.show', [
            'immunization' => $immunization,
        ]);
    }

    /**
     * Show the form for editing the specified immunization.
     */
    public function edit(Immunization $immunization): View
    {
        $patients = Patient::orderBy('full_name')->limit(100)->get();

        return view('immunizations.edit', [
            'immunization' => $immunization,
            'patients' => $patients,
        ]);
    }

    /**
     * Update the specified immunization.
     */
    public function update(StoreImmunizationRequest $request, Immunization $immunization): RedirectResponse
    {
        $immunization->update($request->validated());

        return redirect()
            ->route('immunizations.show', $immunization)
            ->with('success', 'Data imunisasi berhasil diperbarui.');
    }

    /**
     * Remove the specified immunization.
     */
    public function destroy(Immunization $immunization): RedirectResponse
    {
        $immunization->delete();

        return redirect()
            ->route('immunizations.index')
            ->with('success', 'Data imunisasi berhasil dihapus.');
    }
}
