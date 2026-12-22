<?php

namespace App\Actions\Billing;

use App\Models\AuditLog;
use App\Models\Invoice;

/**
 * Mark invoice as paid.
 */
class MarkInvoicePaidAction
{
    /**
     * Execute the action.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(Invoice $invoice, array $data): Invoice
    {
        $oldStatus = $invoice->status;

        $invoice->update([
            'status' => Invoice::STATUS_LUNAS,
            'payment_method' => $data['payment_method'] ?? $invoice->payment_method,
            'paid_at' => now(),
        ]);

        AuditLog::catat(
            'update',
            $invoice,
            ['status' => $oldStatus, 'paid_at' => null],
            ['status' => Invoice::STATUS_LUNAS, 'paid_at' => now()],
            'Pembayaran tagihan'
        );

        return $invoice->fresh();
    }
}
