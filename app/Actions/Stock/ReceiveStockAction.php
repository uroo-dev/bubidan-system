<?php

namespace App\Actions\Stock;

use App\Models\AuditLog;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;

/**
 * Receive stock into inventory.
 */
class ReceiveStockAction
{
    /**
     * Execute the action.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): StockMovement
    {
        $movement = StockMovement::create([
            'item_id' => $data['item_id'],
            'user_id' => Auth::id(),
            'quantity' => (int) $data['quantity'],
            'expiry_date' => $data['expiry_date'] ?? null,
            'note' => $data['note'] ?? 'Stok masuk',
        ]);

        AuditLog::catat(
            'create',
            $movement,
            [],
            [
                'item_id' => $movement->item_id,
                'quantity' => $movement->quantity,
                'expiry_date' => $movement->expiry_date?->toDateString(),
                'note' => $movement->note,
            ],
            'Stok masuk'
        );

        return $movement->fresh();
    }
}
