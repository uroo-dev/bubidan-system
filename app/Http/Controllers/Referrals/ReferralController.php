<?php

namespace App\Http\Controllers\Referrals;

use App\Actions\Referrals\CreateReferralAction;
use App\Actions\Referrals\PrintReferralPdfAction;
use App\Actions\Referrals\UpdateReferralFeedbackAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Referrals\StoreReferralRequest;
use App\Http\Requests\Referrals\UpdateReferralFeedbackRequest;
use App\Models\Referral;
use App\Models\Visit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller untuk manajemen rujukan.
 */
class ReferralController extends Controller
{
    /**
     * Display a listing of referrals.
     */
    public function index(): View
    {
        $referrals = Referral::with(['visit.patient'])->latest()->paginate(15);

        return view('referrals.index', [
            'referrals' => $referrals,
        ]);
    }

    /**
     * Show the form for creating a new referral.
     */
    public function create(): View
    {
        $visits = Visit::with('patient')
            ->whereDoesntHave('referrals')
            ->latest()
            ->limit(100)
            ->get();

        return view('referrals.create', [
            'visits' => $visits,
        ]);
    }

    /**
     * Store a newly created referral.
     */
    public function store(StoreReferralRequest $request, CreateReferralAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()
            ->route('referrals.index')
            ->with('success', 'Rujukan berhasil dibuat.');
    }

    /**
     * Display the specified referral.
     */
    public function show(Referral $referral): View
    {
        $referral->load(['visit.patient', 'visit.ancExam']);

        return view('referrals.show', [
            'referral' => $referral,
        ]);
    }

    /**
     * Show the form for editing the specified referral.
     */
    public function edit(Referral $referral): View
    {
        $referral->load('visit.patient');

        return view('referrals.edit', [
            'referral' => $referral,
        ]);
    }

    /**
     * Update the specified referral.
     */
    public function update(StoreReferralRequest $request, Referral $referral): RedirectResponse
    {
        $referral->update($request->validated());

        return redirect()
            ->route('referrals.show', $referral)
            ->with('success', 'Rujukan berhasil diperbarui.');
    }

    /**
     * Update referral feedback from destination facility.
     */
    public function updateFeedback(UpdateReferralFeedbackRequest $request, Referral $referral, UpdateReferralFeedbackAction $action): RedirectResponse
    {
        $action->execute($referral, $request->validated());

        return redirect()
            ->route('referrals.show', $referral)
            ->with('success', 'Umpan balik rujukan berhasil dicatat.');
    }

    /**
     * Print referral as PDF.
     */
    public function printPdf(Referral $referral, PrintReferralPdfAction $action): Response
    {
        $pdfContent = $action->execute($referral);

        return response($pdfContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="rujukan-'.$referral->id.'.pdf"');
    }

    /**
     * Remove the specified referral.
     */
    public function destroy(Referral $referral): RedirectResponse
    {
        $referral->delete();

        return redirect()
            ->route('referrals.index')
            ->with('success', 'Rujukan berhasil dihapus.');
    }
}
