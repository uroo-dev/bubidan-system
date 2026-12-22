<?php

namespace App\Http\Controllers\Visits;

use App\Actions\Visits\CreateVisitAction;
use App\Actions\Visits\UpdateVisitStatusAction;
use App\Enums\ServiceType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Visits\StoreVisitRequest;
use App\Http\Requests\Visits\UpdateVisitRequest;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller untuk manajemen kunjungan dan antrean.
 */
class VisitController extends Controller
{
    /**
     * Display a listing of visits.
     */
    public function index(Request $request): View
    {
        $query = Visit::with(['patient', 'bidan']);

        if ($service = $request->string('service')) {
            $query->where('service_type', $service);
        }

        if ($status = $request->string('status')) {
            $query->where('status', $status);
        }

        $visits = $query->orderBy('visit_date', 'desc')
            ->orderBy('queue_number', 'asc')
            ->paginate(15);

        $serviceTypes = ServiceType::options();
        $statuses = [
            Visit::STATUS_MENUNGGU => 'Menunggu',
            Visit::STATUS_DILAYANI => 'Dilayani',
            Visit::STATUS_SELESAI => 'Selesai',
        ];

        return view('visits.index', [
            'visits' => $visits,
            'serviceTypes' => $serviceTypes,
            'statuses' => $statuses,
            'selectedService' => $request->string('service'),
            'selectedStatus' => $request->string('status'),
        ]);
    }

    /**
     * Show the form for creating a new visit.
     */
    public function create(): View
    {
        $patients = Patient::orderBy('full_name')->limit(50)->get();
        $serviceTypes = ServiceType::options();

        return view('visits.create', [
            'patients' => $patients,
            'serviceTypes' => $serviceTypes,
        ]);
    }

    /**
     * Store a newly created visit.
     */
    public function store(StoreVisitRequest $request, CreateVisitAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()
            ->route('visits.index')
            ->with('success', 'Kunjungan berhasil didaftarkan dengan nomor antrean.');
    }

    /**
     * Display the specified visit.
     */
    public function show(Visit $visit): View
    {
        $visit->load(['patient', 'user', 'ancExam', 'referrals', 'immunizations', 'invoice']);

        return view('visits.show', [
            'visit' => $visit,
        ]);
    }

    /**
     * Show the form for editing the specified visit.
     */
    public function edit(Visit $visit): View
    {
        $patients = Patient::orderBy('full_name')->limit(50)->get();
        $serviceTypes = ServiceType::options();

        return view('visits.edit', [
            'visit' => $visit,
            'patients' => $patients,
            'serviceTypes' => $serviceTypes,
        ]);
    }

    /**
     * Update the specified visit.
     */
    public function update(UpdateVisitRequest $request, Visit $visit): RedirectResponse
    {
        $visit->update($request->validated());

        return redirect()
            ->route('visits.show', $visit)
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    /**
     * Update visit status.
     */
    public function updateStatus(Visit $visit, UpdateVisitStatusAction $action): RedirectResponse
    {
        $validated = request()->validate([
            'status' => ['required', Rule::in([
                Visit::STATUS_MENUNGGU,
                Visit::STATUS_DILAYANI,
                Visit::STATUS_SELESAI,
            ])],
        ]);

        // Saat status berubah menjadi selesai, set reminded_at untuk menghapus dari pengingat
        if ($validated['status'] === Visit::STATUS_SELESAI && $visit->reminded_at === null) {
            $validated['reminded_at'] = now();
        }

        $action->execute($visit, $validated);

        return redirect()
            ->route('visits.index')
            ->with('success', 'Status kunjungan diperbarui.');
    }

    /**
     * Remove the specified visit.
     */
    public function destroy(Visit $visit): RedirectResponse
    {
        $visit->delete();

        return redirect()
            ->route('visits.index')
            ->with('success', 'Kunjungan berhasil dihapus.');
    }
}
