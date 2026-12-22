<?php

namespace App\Http\Controllers\Stock;

use App\Actions\Stock\AdjustStockAction;
use App\Actions\Stock\ReceiveStockAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Stock\AdjustStockRequest;
use App\Http\Requests\Stock\ReceiveStockRequest;
use Illuminate\Http\RedirectResponse;

/**
 * Controller untuk stok masuk dan koreksi.
 */
class StockMovementController extends Controller
{
    /**
     * Receive stock into inventory.
     */
    public function receive(ReceiveStockRequest $request, ReceiveStockAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()
            ->route('items.index')
            ->with('success', 'Stok masuk berhasil dicatat.');
    }

    /**
     * Adjust stock inventory.
     */
    public function adjust(AdjustStockRequest $request, AdjustStockAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()
            ->route('items.index')
            ->with('success', 'Koreksi stok berhasil dicatat.');
    }
}
