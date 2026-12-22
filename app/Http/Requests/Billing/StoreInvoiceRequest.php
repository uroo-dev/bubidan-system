<?php

namespace App\Http\Requests\Billing;

use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi form pembuatan tagihan.
 */
class StoreInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Invoice::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'visit_id' => ['required', 'exists:visits,id'],
            'invoice_items' => ['required', 'array', 'min:1'],
            'invoice_items.*.item_id' => ['nullable', 'exists:items,id'],
            'invoice_items.*.item_name' => ['required', 'string', 'max:255'],
            'invoice_items.*.price' => ['required', 'numeric', 'min:0'],
            'invoice_items.*.quantity' => ['required', 'integer', 'min:1'],
            'invoice_items.*.subtotal' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'visit_id' => 'kunjungan',
            'invoice_items' => 'item tagihan',
            'discount' => 'diskon',
            'payment_method' => 'metode pembayaran',
        ];
    }

    /**
     * Get validated data with computed total.
     *
     * @return array<string, mixed>
     */
    public function validatedWithTotal(): array
    {
        $validated = $this->validated();
        $total = collect($validated['invoice_items'])->sum('subtotal') - ($validated['discount'] ?? 0);

        return array_merge($validated, ['total' => max(0, $total)]);
    }
}
