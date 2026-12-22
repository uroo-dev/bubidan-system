<x-portal-layout>
  <x-slot name="header">
    <h2 class="text-xl font-extrabold text-slate-900">Kehamilan Saya</h2>
    <p class="text-slate-500 text-sm mt-0.5">Informasi kehamilan Anda.</p>
  </x-slot>

  @php
    $patient = $patient ?? auth()->user()->patient;
    $pregnancy = $pregnancy ?? null;
  @endphp

  @if ($pregnancy)
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6 mb-6">
      <h3 class="font-bold text-lg text-slate-900 mb-4">Informasi Kehamilan</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Gravida</p>
          <p class="text-base font-bold text-slate-900 mt-0.5">{{ $pregnancy->gravida }}</p>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Para</p>
          <p class="text-base font-bold text-slate-900 mt-0.5">{{ $pregnancy->para }}</p>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Abortus</p>
          <p class="text-base font-bold text-slate-900 mt-0.5">{{ $pregnancy->abortus }}</p>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</p>
          <p class="text-base font-bold text-slate-900 mt-0.5 capitalize">{{ $pregnancy->status }}</p>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal HPHT</p>
          <p class="text-base font-bold text-slate-900 mt-0.5">{{ $pregnancy->lmp_date?->format('d M Y') ?? '-' }}</p>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">HPL</p>
          <p class="text-base font-bold text-slate-900 mt-0.5">{{ $pregnancy->due_date?->format('d M Y') ?? '-' }}</p>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tinggi Badan</p>
          <p class="text-base font-bold text-slate-900 mt-0.5">{{ $pregnancy->height_cm ? $pregnancy->height_cm . ' cm' : '-' }}</p>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
      <h3 class="font-bold text-lg text-slate-900 mb-4">Pemeriksaan ANC</h3>
      @if ($pregnancy->ancExaminations->count() > 0)
        <div class="space-y-3">
          @foreach ($pregnancy->ancExaminations as $exam)
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
              <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-bold text-slate-900">{{ $exam->visit->visit_date->format('d M Y') }}</p>
                <span class="text-[10px] font-bold text-slate-600 uppercase">ANC</span>
              </div>
              <div class="grid grid-cols-4 gap-2 mt-2 text-xs">
                <div>
                  <p class="text-slate-400 font-bold uppercase">LiLA</p>
                  <p class="text-slate-800">{{ $exam->lila_cm ? $exam->lila_cm . ' cm' : '-' }}</p>
                </div>
                <div>
                  <p class="text-slate-400 font-bold uppercase">Fundus</p>
                  <p class="text-slate-800">{{ $exam->fundal_height ? $exam->fundal_height . ' cm' : '-' }}</p>
                </div>
                <div>
                  <p class="text-slate-400 font-bold uppercase">DJJ</p>
                  <p class="text-slate-800">{{ $exam->fetal_heart_rate ? $exam->fetal_heart_rate . '/menit' : '-' }}</p>
                </div>
                <div>
                  <p class="text-slate-400 font-bold uppercase">Hb</p>
                  <p class="text-slate-800">{{ $exam->hb ? $exam->hb . ' g/dL' : '-' }}</p>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <p class="text-sm text-slate-500 text-center py-8">Belum ada data pemeriksaan ANC.</p>
      @endif
    </div>
  @else
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8 text-center">
      <p class="text-sm text-slate-500">Belum ada data kehamilan yang tercatat.</p>
    </div>
  @endif
</x-portal-layout>
