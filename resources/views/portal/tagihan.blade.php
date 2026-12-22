<x-portal-layout>
  <x-slot name="header">
    <h2 class="text-xl font-extrabold text-slate-900">Tagihan Saya</h2>
    <p class="text-slate-500 text-sm mt-0.5">Daftar tagihan dan status pembayaran.</p>
  </x-slot>

  @php
    $invoices = $invoices ?? collect();
  @endphp

  @if ($invoices->count() > 0)
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
      <div class="space-y-3">
        @foreach ($invoices as $invoice)
          <div class="flex items-center justify-between py-3 border-b border-slate-100 last:border-0">
            <div class="min-w-0">
              <p class="text-xs font-extrabold text-slate-900">{{ $invoice->invoice_number }}</p>
              <p class="text-[11px] text-slate-400 mt-0.5">{{ $invoice->visit->visit_date->format('d M Y') }} · {{ $invoice->items->count() }} item</p>
            </div>
            <div class="text-right shrink-0">
              <p class="text-xs font-extrabold text-slate-900">Rp {{ number_format($invoice->total, 0, ',', '.') }}</p>
              <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $invoice->status === 'lunas' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                {{ $invoice->status === 'lunas' ? 'Lunas' : 'Belum Bayar' }}
              </span>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @else
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8 text-center">
      <p class="text-sm text-slate-500">Belum ada tagihan.</p>
    </div>
  @endif
</x-portal-layout>
