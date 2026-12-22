<?php

namespace App\Http\Controllers\Portal;

use App\Actions\Portal\GetDashboardDataAction;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\View\View;

/**
 * Controller untuk portal pasien (hanya-baca).
 */
class PortalController extends Controller
{
    /**
     * Display the patient portal dashboard.
     */
    public function dashboard(GetDashboardDataAction $action): View
    {
        $patient = auth()->user()->patient;

        if (! $patient) {
            abort(403, 'Akun tidak terhubung dengan data pasien.');
        }

        $data = $action->execute($patient->id);

        return view('portal.dashboard', $data);
    }

    /**
     * Display pregnancy data.
     */
    public function kehamilan(GetDashboardDataAction $action): View
    {
        $patient = auth()->user()->patient;

        if (! $patient) {
            abort(403, 'Akun tidak terhubung dengan data pasien.');
        }

        $data = $action->execute($patient->id);

        return view('portal.kehamilan', $data);
    }

    /**
     * Display examination history.
     */
    public function pemeriksaan(GetDashboardDataAction $action): View
    {
        $patient = auth()->user()->patient;

        if (! $patient) {
            abort(403, 'Akun tidak terhubung dengan data pasien.');
        }

        $data = $action->execute($patient->id);
        $data['visits'] = $patient->visits()->with('ancExam')->latest()->paginate(10);

        return view('portal.pemeriksaan', $data);
    }

    /**
     * Display health data (without sensitive test results).
     */
    public function kesehatan(GetDashboardDataAction $action): View
    {
        $patient = auth()->user()->patient;

        if (! $patient) {
            abort(403, 'Akun tidak terhubung dengan data pasien.');
        }

        $data = $action->execute($patient->id);

        return view('portal.kesehatan', $data);
    }

    /**
     * Display KB and immunization data.
     */
    public function kbImunisasi(GetDashboardDataAction $action): View
    {
        $patient = auth()->user()->patient;

        if (! $patient) {
            abort(403, 'Akun tidak terhubung dengan data pasien.');
        }

        $data = $action->execute($patient->id);

        return view('portal.kb-imunisasi', $data);
    }

    /**
     * Display invoices.
     */
    public function tagihan(GetDashboardDataAction $action): View
    {
        $patient = auth()->user()->patient;

        if (! $patient) {
            abort(403, 'Akun tidak terhubung dengan data pasien.');
        }

        $data = $action->execute($patient->id);

        return view('portal.tagihan', $data);
    }
}
