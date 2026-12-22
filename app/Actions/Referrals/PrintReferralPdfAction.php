<?php

namespace App\Actions\Referrals;

use App\Models\Referral;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Generate referral PDF for printing.
 */
class PrintReferralPdfAction
{
    /**
     * Generate PDF content for referral.
     */
    public function execute(Referral $referral): string
    {
        $referral->load(['visit.patient', 'visit.ancExam']);

        $pdf = Pdf::loadView('referrals.print', [
            'referral' => $referral,
        ])->setPaper('a4', 'portrait');

        return $pdf->output();
    }
}
