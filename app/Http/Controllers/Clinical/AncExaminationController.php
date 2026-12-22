<?php

namespace App\Http\Controllers\Clinical;

use App\Actions\Clinical\RecordAncExaminationAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Clinical\StoreAncExaminationRequest;
use App\Models\AncExamination;
use App\Models\Pregnancy;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller untuk pemeriksaan klinis ANC.
 */
class AncExaminationController extends Controller
{
    /**
     * Display a listing of ANC examinations.
     */
    public function index(Request $request): View
    {
        $query = AncExamination::with(['visit.patient', 'pregnancy']);

        if ($search = $request->string('search')) {
            $query->whereHas('visit.patient', function ($q) use ($search): void {
                $q->where('full_name', 'like', "%{$search}%");
            });
        }

        $exams = $query->latest()->paginate(15);

        return view('clinical.anc.index', [
            'exams' => $exams,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new ANC examination.
     */
    public function create(): View
    {
        $visits = Visit::where('service_type', Visit::SERVICE_ANC)
            ->whereDoesntHave('ancExam')
            ->with('patient')
            ->latest()
            ->limit(50)
            ->get();

        $pregnancies = Pregnancy::where('status', Pregnancy::STATUS_AKTIF)
            ->with('patient')
            ->get();

        return view('clinical.anc.create', [
            'visits' => $visits,
            'pregnancies' => $pregnancies,
        ]);
    }

    /**
     * Store a newly created ANC examination.
     */
    public function store(StoreAncExaminationRequest $request, RecordAncExaminationAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()
            ->route('anc.index')
            ->with('success', 'Pemeriksaan ANC berhasil dicatat.');
    }

    /**
     * Display the specified ANC examination.
     */
    public function show(AncExamination $exam): View
    {
        $exam->load(['visit.patient', 'pregnancy']);

        return view('clinical.anc.show', [
            'exam' => $exam,
        ]);
    }

    /**
     * Show the form for editing the specified ANC examination.
     */
    public function edit(AncExamination $exam): View
    {
        $exam->load(['visit.patient', 'pregnancy']);

        $visits = Visit::where('service_type', Visit::SERVICE_ANC)
            ->where(function ($q) use ($exam): void {
                $q->whereDoesntHave('ancExam')
                    ->orWhere('id', $exam->visit_id);
            })
            ->with('patient')
            ->get();

        $pregnancies = Pregnancy::where('status', Pregnancy::STATUS_AKTIF)
            ->with('patient')
            ->get();

        return view('clinical.anc.edit', [
            'exam' => $exam,
            'visits' => $visits,
            'pregnancies' => $pregnancies,
        ]);
    }

    /**
     * Update the specified ANC examination.
     */
    public function update(Request $request, AncExamination $exam): RedirectResponse
    {
        $validated = $request->validate([
            'visit_id' => ['required', 'exists:visits,id'],
            'pregnancy_id' => ['required', 'exists:pregnancies,id'],
            'lila_cm' => ['nullable', 'numeric', 'between:15,50'],
            'fundal_height' => ['nullable', 'numeric', 'between:15,50'],
            'fetal_heart_rate' => ['nullable', 'integer', 'between:50,200'],
            'presentation' => ['nullable', 'string', 'max:50'],
            'hb' => ['nullable', 'numeric', 'between:3,20'],
            'urine_protein' => ['nullable', 'in:negatif,positif,1+,2+,3+,4+'],
            'hiv_result' => ['nullable', 'in:non-reaktif,reaktif'],
            'syphilis_result' => ['nullable', 'in:non-reaktif,reaktif'],
            'hbsag_result' => ['nullable', 'in:non-reaktif,reaktif'],
            'iron_tablets' => ['nullable', 'integer', 'between:0,100'],
            'td_dose' => ['nullable', 'string', 'max:20'],
            'assessment' => ['nullable', 'string', 'max:500'],
            'plan' => ['nullable', 'string', 'max:500'],
        ]);

        $old = $exam->getDirty();
        $exam->update($validated);

        // Recompute risk flags
        $riskFlags = $exam->hitungRisiko();
        $exam->update(['risk_flags' => $riskFlags]);

        return redirect()
            ->route('anc.show', $exam)
            ->with('success', 'Pemeriksaan ANC berhasil diperbarui.');
    }
}
