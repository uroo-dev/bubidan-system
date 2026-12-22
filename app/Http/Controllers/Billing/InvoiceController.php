<?php

namespace App\Http\Controllers\Billing;

use App\Actions\Billing\CreateInvoiceAction;
use App\Actions\Billing\MarkInvoicePaidAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Billing\PayInvoiceRequest;
use App\Http\Requests\Billing\StoreInvoiceRequest;
use App\Models\Invoice;
use App\Models\Item;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Controller untuk manajemen tagihan dan pembayaran.
 */
class InvoiceController extends Controller
{
    /**
     * Display a listing of invoices.
     */
    public function index(): View
    {
        $invoices = Invoice::with(['visit.patient'])->latest()->paginate(15);

        return view('billing.index', [
            'invoices' => $invoices,
        ]);
    }

    /**
     * Show the form for creating a new invoice.
     */
    public function create(): View
    {
        $visits = Visit::with('patient')
            ->whereDoesntHave('invoice')
            ->latest()
            ->limit(100)
            ->get();

        $items = Item::where('is_active', true)->get();

        return view('billing.create', [
            'visits' => $visits,
            'items' => $items,
        ]);
    }

    /**
     * Store a newly created invoice.
     */
    public function store(StoreInvoiceRequest $request, CreateInvoiceAction $action): RedirectResponse
    {
        $validated = $request->validatedWithTotal();

        $action->execute($validated);

        return redirect()
            ->route('invoices.index')
            ->with('success', 'Tagihan berhasil dibuat.');
    }

    /**
     * Display the specified invoice.
     */
    public function show(Invoice $invoice): View
    {
        $invoice->load(['visit.patient', 'items']);

        return view('billing.show', [
            'invoice' => $invoice,
        ]);
    }

    /**
     * Mark invoice as paid.
     */
    public function pay(PayInvoiceRequest $request, Invoice $invoice, MarkInvoicePaidAction $action): RedirectResponse
    {
        $action->execute($invoice, $request->validated());

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Tagihan telah lunas.');
    }
}
