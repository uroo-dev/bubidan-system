<?php

namespace App\Actions\Stock;

use App\Models\AuditLog;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;

/**
 * Adjust stock inventory (positive or negative correction).
 */
class AdjustStockAction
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
            'note' => $data['note'] ?? 'Koreksi stok',
        ]);

        AuditLog::catat(
            'create',
            $movement,
            [],
            [
                'item_id' => $movement->item_id,
                'quantity' => $movement->quantity,
                'note' => $movement->note,
            ],
            'Koreksi stok'
        );

        return $movement->fresh();
    }
}
