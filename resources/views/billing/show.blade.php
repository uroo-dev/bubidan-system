<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Detail Tagihan</h2>
        <p class="text-slate-500 text-sm mt-0.5">Informasi lengkap tagihan pasien.</p>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center font-extrabold text-xl">
                    {{ strtoupper(substr($invoice->visit->patient->full_name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="font-bold text-lg text-slate-900">{{ $invoice->visit->patient->full_name }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        No. RM: <span class="font-bold text-slate-800">{{ $invoice->visit->patient->patient_number }}</span> ·
                        Invoice: {{ $invoice->invoice_number }}
                    </p>
                </div>
            </div>

            <div class="ml-auto sm:ml-0">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold
                    @switch($invoice->status)
                        @case('belum_bayar') bg-amber-100 text-amber-700 @break
                        @case('lunas') bg-emerald-100 text-emerald-700 @break
                        @default bg-slate-100 text-slate-600 @endswitch
                ">
                    {{ $invoice->status }}
                </span>

                @if ($invoice->status === 'belum_bayar' && \Illuminate\Support\Facades\Gate::allows('invoices.pay', $invoice))
                    <form method="POST" action="{{ route('invoices.pay', $invoice) }}" class="inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="payment_method" value="tunai">
                        <button type="submit" class="ml-2 inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Tandai Lunas
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6 mb-6">
            <h3 class="font-bold text-lg text-slate-900 mb-4">Item Tagihan</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Item</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase text-right">Harga</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase text-right">Qty</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($invoice->items as $item)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 text-slate-700">{{ $item->item_name }}</td>
                                <td class="py-4 text-slate-700 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="py-4 text-slate-700 text-right">{{ $item->quantity }}</td>
                                <td class="py-4 font-bold text-slate-900 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase">Subtotal</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">
                        Rp {{ number_format($invoice->items->sum('subtotal'), 0, ',', '.') }}
                    </p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase">Diskon</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">
                        - Rp {{ number_format($invoice->discount, 0, ',', '.') }}
                    </p>
                </div>
                <div class="sm:col-span-2 border-t border-slate-200 pt-4">
                    <p class="text-[10px] font-bold text-slate-400 uppercase">Total Tagihan</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">
                        Rp {{ number_format($invoice->total, 0, ',', '.') }}
                    </p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase">Metode Pembayaran</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $invoice->payment_method ?? '-' }}</p>
                </div>
                @if ($invoice->paid_at)
                    <div class="sm:col-span-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Tanggal Bayar</p>
                        <p class="text-base font-bold text-slate-900 mt-0.5">{{ $invoice->paid_at->format('d M Y H:i') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
