<x-portal-layout>
  <x-slot name="header">
    <h2 class="text-xl font-extrabold text-slate-900">Riwayat Pemeriksaan</h2>
    <p class="text-slate-500 text-sm mt-0.5">Riwayat kunjungan dan pemeriksaan Anda.</p>
  </x-slot>

  @php
    $visits = $visits ?? collect();
  @endphp

  @if ($visits->count() > 0)
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-slate-200">
              <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Tanggal</th>
              <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Layanan</th>
              <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Status</th>
              <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach ($visits as $visit)
              <tr class="hover:bg-slate-50/50 transition">
                <td class="py-3 text-slate-700">{{ $visit->visit_date->format('d M Y') }}</td>
                <td class="py-3 text-slate-700">
                  @php echo \App\Enums\ServiceType::tryFrom($visit->service_type)?->label() ?? $visit->service_type; @endphp
                </td>
                <td class="py-3">
                  <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold
                    @switch($visit->status)
                      @case('menunggu') bg-amber-50 text-amber-700 @break
                      @case('dilayani') bg-blue-50 text-blue-700 @break
                      @case('selesai') bg-emerald-50 text-emerald-700 @break
                      @default bg-slate-100 text-slate-600 @endswitch
                  ">
                    {{ $visit->status }}
                  </span>
                </td>
                <td class="py-3 text-right">
                  @if ($visit->ancExam)
                    <a href="{{ route('portal.pemeriksaan') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Lihat ANC</a>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @else
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8 text-center">
      <p class="text-sm text-slate-500">Belum ada riwayat pemeriksaan.</p>
    </div>
  @endif
</x-portal-layout>
