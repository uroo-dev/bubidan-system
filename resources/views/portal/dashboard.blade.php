<x-portal-layout>
  <x-slot name="header">
    <h2 class="text-xl font-extrabold text-slate-900">Dashboard</h2>
    <p class="text-slate-500 text-sm mt-0.5">Ringkasan kehamilan dan jadwal kontrol Anda.</p>
  </x-slot>

  @php
    $patient = auth()->user()->patient;
    $pregnancy = $patient->pregnancies()->latest()->first();
    $latestVisit = $patient->visits()->latest()->first();
    $latestAncExam = $pregnancy ? $pregnancy->ancExaminations()->latest()->first() : null;
    $nextVisit = $patient->visits()
      ->where('next_visit_date', '>=', now()->toDateString())
      ->where('status', '!=', 'selesai')
      ->orderBy('next_visit_date', 'asc')
      ->first();
    $dueDate = $pregnancy?->due_date;
    $gestationalAge = $pregnancy?->lmp_date ? $pregnancy->lmp_date->diffInDays(now()) / 7 : null;
  @endphp

  @if ($pregnancy)
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-blue-600 to-indigo-600 text-white p-5 shadow-lg shadow-blue-200/50 mb-6">
      <div class="relative z-10">
        <p class="text-[11px] font-bold uppercase tracking-wider text-blue-100">Kehamilan Saya</p>
        <div class="flex items-end gap-2 mt-1">
          @php
            $weeks = floor($gestationalAge ?? 0);
            $days = (($gestationalAge ?? 0) - $weeks) * 7;
          @endphp
          <h2 class="text-3xl font-extrabold leading-none">{{ $weeks }}</h2>
          <span class="text-sm font-semibold text-blue-100 pb-0.5">minggu</span>
          <h2 class="text-3xl font-extrabold leading-none ml-2">{{ floor($days) }}</h2>
          <span class="text-sm font-semibold text-blue-100 pb-0.5">hari</span>
        </div>

        <div class="mt-4">
          <div class="flex items-center justify-between text-[11px] font-bold text-blue-100 mb-1.5">
            <span>Trimester 1</span>
            <span>Trimester 2</span>
            <span>Trimester 3</span>
          </div>
          <div class="h-2 rounded-full bg-white/20 overflow-hidden">
            <div class="h-full rounded-full bg-white" style="width: {{ min(100, max(0, ($weeks / 40) * 100)) }}%"></div>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3 mt-5">
          <div class="bg-white/15 rounded-2xl p-3">
            <p class="text-[10px] font-bold text-blue-100 uppercase tracking-wider">Perkiraan Lahir</p>
            <p class="text-base font-extrabold mt-0.5">{{ $dueDate?->format('d M Y') ?? '-' }}</p>
            <p class="text-[10px] text-blue-100 mt-0.5">HPL</p>
          </div>
          <div class="bg-white/15 rounded-2xl p-3">
            <p class="text-[10px] font-bold text-blue-100 uppercase tracking-wider">Kontrol Berikutnya</p>
            <p class="text-base font-extrabold mt-0.5">{{ $nextVisit?->next_visit_date?->format('d M Y') ?? '-' }}</p>
            <p class="text-[10px] text-blue-100 mt-0.5">{{ $nextVisit ? $nextVisit->next_visit_date->diffInDays(now()) . ' hari lagi' : '-' }}</p>
          </div>
        </div>
      </div>

      <div class="absolute -right-6 -bottom-8 opacity-15 pointer-events-none">
        <svg class="w-56 h-56" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21s-7-4.4-9.3-9A5.4 5.4 0 0112 5.5 5.4 5.4 0 0121.3 12C19 16.6 12 21 12 21z"/></svg>
      </div>
    </section>
  @else
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 mb-6">
      <p class="text-sm text-slate-500 text-center py-8">Belum ada data kehamilan yang tercatat.</p>
    </div>
  @endif

  @if ($latestAncExam)
    <section class="grid grid-cols-3 gap-3 mb-6">
      <div class="bg-white rounded-2xl border border-slate-100 p-3 shadow-sm">
        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center mb-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M5 8h14M5 16h14"/></svg>
        </div>
        <p class="text-[10px] font-bold text-slate-400 uppercase">Berat</p>
        <p class="text-base font-extrabold text-slate-900 leading-none mt-0.5">
          {{ $latestVisit?->weight ?? '-' }}
          <span class="text-xs font-semibold text-slate-400 ml-0.5">kg</span>
        </p>
      </div>
      <div class="bg-white rounded-2xl border border-slate-100 p-3 shadow-sm">
        <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center mb-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h4l2-6 4 12 2-6h4"/></svg>
        </div>
        <p class="text-[10px] font-bold text-slate-400 uppercase">Tensi</p>
        <p class="text-base font-extrabold text-slate-900 leading-none mt-0.5">
          {{ $latestVisit?->systolic }} / {{ $latestVisit?->diastolic }}
        </p>
      </div>
      <div class="bg-white rounded-2xl border border-slate-100 p-3 shadow-sm">
        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/></svg>
        </div>
        <p class="text-[10px] font-bold text-slate-400 uppercase">HB</p>
        <p class="text-base font-extrabold text-slate-900 leading-none mt-0.5">
          {{ $latestAncExam->hb ?? '-' }}
          <span class="text-xs font-semibold text-slate-400 ml-0.5">g/dL</span>
        </p>
      </div>
    </section>
  @endif

  @if ($latestAncExam && $latestAncExam->risk_flags && count($latestAncExam->risk_flags) > 0)
    <section class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 mb-6">
      <div class="flex items-center gap-2 mb-4">
        <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <h3 class="font-extrabold text-slate-900 text-sm">Penanda Risiko</h3>
      </div>
      <div class="flex flex-wrap gap-2">
        @foreach ($latestAncExam->risk_flags as $flag)
          <span class="px-3 py-1.5 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-sm font-bold">{{ $flag }}</span>
        @endforeach
      </div>
      <p class="mt-3 text-xs text-slate-500">
        Penanda ini adalah alat bantu, bukan diagnosis. Bidan akan menyampaikannya langsung kepada Anda.
      </p>
    </section>
  @endif
</x-portal-layout>
