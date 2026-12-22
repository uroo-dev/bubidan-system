<?php

namespace App\Http\Controllers\Stock;

use App\Http\Controllers\Controller;
use App\Http\Requests\Stock\StoreItemRequest;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Controller untuk manajemen item dan stok obat.
 */
class ItemController extends Controller
{
    /**
     * Display a listing of items.
     */
    public function index(): View
    {
        $items = Item::latest()->paginate(15);

        return view('stock.index', [
            'items' => $items,
        ]);
    }

    /**
     * Show the form for creating a new item.
     */
    public function create(): View
    {
        return view('stock.create');
    }

    /**
     * Store a newly created item.
     */
    public function store(StoreItemRequest $request): RedirectResponse
    {
        Item::create($request->validated());

        return redirect()
            ->route('items.index')
            ->with('success', 'Item berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified item.
     */
    public function edit(Item $item): View
    {
        return view('stock.edit', [
            'item' => $item,
        ]);
    }

    /**
     * Update the specified item.
     */
    public function update(StoreItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());

        return redirect()
            ->route('items.index')
            ->with('success', 'Item berhasil diperbarui.');
    }

    /**
     * Remove the specified item.
     */
    public function destroy(Item $item): RedirectResponse
    {
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', 'Item berhasil dihapus.');
    }
}
