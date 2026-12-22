<?php

namespace App\Actions\Reports;

use App\Models\Invoice;

/**
 * Generate finance report data.
 */
class GenerateFinanceReportAction
{
    /**
     * Execute the action.
     *
     * @return array<string, mixed>
     */
    public function execute(string $startDate, string $endDate): array
    {
        $invoices = Invoice::whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])
            ->where('status', Invoice::STATUS_LUNAS)
            ->get();

        $totalIncome = $invoices->sum('total');
        $invoiceCount = $invoices->count();

        return [
            'total_income' => $totalIncome,
            'invoice_count' => $invoiceCount,
            'invoices' => $invoices,
        ];
    }
}
