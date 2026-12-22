<?php

namespace App\Actions\Billing;

use App\Models\AuditLog;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Create an invoice with items and automatic stock deduction for medicine items.
 */
class CreateInvoiceAction
{
    /**
     * Execute the action.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Invoice
    {
        return DB::transaction(function () use ($data): Invoice {
            $invoice = Invoice::create([
                'visit_id' => $data['visit_id'],
                'invoice_number' => 'INV-'.now()->format('Ymd').'-'.str_pad(
                    Invoice::whereDate('created_at', now()->toDateString())->count() + 1,
                    4,
                    '0',
                    STR_PAD_LEFT
                ),
                'discount' => $data['discount'] ?? 0,
                'total' => $data['total'] ?? 0,
                'status' => Invoice::STATUS_BELUM_BAYAR,
                'payment_method' => $data['payment_method'] ?? null,
            ]);

            foreach ($data['invoice_items'] as $itemData) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_id' => $itemData['item_id'] ?? null,
                    'item_name' => $itemData['item_name'],
                    'price' => $itemData['price'],
                    'quantity' => $itemData['quantity'],
                    'subtotal' => $itemData['subtotal'],
                ]);

                // Kurangi stok otomatis untuk item jenis obat
                if (isset($itemData['item_id'])) {
                    $item = Item::find($itemData['item_id']);
                    if ($item && $item->type === Item::TYPE_OBAT) {
                        StockMovement::create([
                            'item_id' => $item->id,
                            'user_id' => Auth::id(),
                            'invoice_item_id' => null, // Akan diupdate setelah invoice item dibuat
                            'quantity' => -(int) $itemData['quantity'],
                            'note' => 'Pengurangan stok dari invoice '.$invoice->invoice_number,
                        ]);
                    }
                }
            }

            AuditLog::catat(
                'create',
                $invoice,
                [],
                [
                    'invoice_number' => $invoice->invoice_number,
                    'visit_id' => $invoice->visit_id,
                    'discount' => $invoice->discount,
                    'total' => $invoice->total,
                    'status' => $invoice->status,
                    'payment_method' => $invoice->payment_method,
                ],
                'Pembuatan tagihan'
            );

            return $invoice->fresh();
        });
    }
}
