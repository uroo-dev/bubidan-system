<x-portal-layout>
  <x-slot name="header">
    <h2 class="text-xl font-extrabold text-slate-900">KB &amp; Imunisasi</h2>
    <p class="text-slate-500 text-sm mt-0.5">Data KB dan imunisasi Anda dan anak Anda.</p>
  </x-slot>

  @php
    $patient = $patient ?? auth()->user()->patient;
    $immunizations = $immunizations ?? collect();
    $kbVisit = $kb_visit ?? null;
  @endphp

  <!-- KB -->
  <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6 mb-6">
    <h3 class="font-bold text-lg text-slate-900 mb-4">KB Saya</h3>
    @if ($kbVisit)
      <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
        <div class="flex items-center justify-between mb-2">
          <p class="text-sm font-bold text-slate-900">{{ $kbVisit->kb_method }}</p>
          <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-blue-600">Aktif</span>
        </div>
        <p class="text-[11px] text-slate-500 mt-1">
          Kunjungan berikutnya: 
          <span class="font-bold text-slate-700">{{ $kbVisit->next_visit_date?->format('d M Y') ?? '-' }}</span>
        </p>
      </div>
    @else
      <p class="text-sm text-slate-500 text-center py-8">Belum ada data KB yang tercatat.</p>
    @endif
  </div>

  <!-- Imunisasi Ibu -->
  <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6 mb-6">
    <h3 class="font-bold text-lg text-slate-900 mb-4">Imunisasi Saya (Td)</h3>
    @if ($immunizations->count() > 0)
      <div class="space-y-2">
        @foreach ($immunizations as $imm)
          <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
            <div>
              <p class="text-sm font-bold text-slate-900">{{ $imm->vaccine_name }}</p>
              <p class="text-xs text-slate-500">Dosis {{ $imm->dose_number }} · {{ $imm->given_date->format('d M Y') }}</p>
            </div>
            <span class="text-xs font-bold text-slate-600">{{ $imm->given_at ?? '-' }}</span>
          </div>
        @endforeach
      </div>
    @else
      <p class="text-sm text-slate-500 text-center py-8">Belum ada data imunisasi.</p>
    @endif
  </div>

  <!-- Imunisasi Anak -->
  @php
    $children = $patient->children;
  @endphp
  @if ($children->count() > 0)
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
      <h3 class="font-bold text-lg text-slate-900 mb-4">Imunisasi Anak</h3>
      @foreach ($children as $child)
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 mb-4">
          <div class="flex items-center justify-between mb-3">
            <div>
              <p class="text-sm font-bold text-slate-900">{{ $child->full_name }}</p>
              <p class="text-[10px] text-slate-500">{{ $child->patient_number }} · {{ $child->birth_date->format('d M Y') }}</p>
            </div>
            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">{{ $child->age ?? '' }} tahun</span>
          </div>
          @php
            $childImmunizations = $child->immunizations()->orderBy('given_date', 'desc')->get();
          @endphp
          @if ($childImmunizations->count() > 0)
            <div class="space-y-2">
              @foreach ($childImmunizations as $imm)
                <div class="flex items-center justify-between p-3 rounded-xl bg-white border border-slate-100">
                  <div>
                    <p class="text-sm font-bold text-slate-900">{{ $imm->vaccine_name }}</p>
                    <p class="text-xs text-slate-500">Dosis {{ $imm->dose_number }} · {{ $imm->given_date->format('d M Y') }}</p>
                  </div>
                  <span class="text-xs font-bold text-slate-600">{{ $imm->given_at ?? '-' }}</span>
                </div>
              @endforeach
            </div>
          @else
            <p class="text-xs text-slate-500 text-center py-4">Belum ada data imunisasi.</p>
          @endif
        </div>
      @endforeach
    </div>
  @endif
</x-portal-layout>
