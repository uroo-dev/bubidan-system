<?php

namespace App\Http\Controllers\Reports;

use App\Actions\Reports\GenerateClinicalReportAction;
use App\Actions\Reports\GenerateFinanceReportAction;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Controller untuk laporan bulanan.
 */
class ReportController extends Controller
{
    /**
     * Display the reports dashboard.
     */
    public function index(): View
    {
        $startDate = request('start_date', now()->startOfMonth()->toDateString());
        $endDate = request('end_date', now()->endOfMonth()->toDateString());

        $clinicalReport = app(GenerateClinicalReportAction::class)->execute($startDate, $endDate);
        $financeReport = app(GenerateFinanceReportAction::class)->execute($startDate, $endDate);

        return view('reports.index', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'clinicalReport' => $clinicalReport,
            'financeReport' => $financeReport,
        ]);
    }
}
