<x-portal-layout>
  <x-slot name="header">
    <h2 class="text-xl font-extrabold text-slate-900">Kesehatan Saya</h2>
    <p class="text-slate-500 text-sm mt-0.5">Data kesehatan dasar Anda.</p>
  </x-slot>

  @php
    $patient = $patient ?? auth()->user()->patient;
  @endphp

  <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
    <div class="flex items-center gap-2 mb-4">
      <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      <h3 class="font-extrabold text-slate-900 text-sm">Data Kesehatan Dasar</h3>
    </div>

    <div class="space-y-3">
      <div class="flex items-start justify-between gap-3">
        <p class="text-xs font-semibold text-slate-500">Golongan Darah</p>
        <p class="text-xs font-extrabold text-slate-900">{{ $patient->blood_type ?? '-' }}</p>
      </div>
      <div class="h-px bg-slate-100"></div>
      <div class="flex items-start justify-between gap-3">
        <p class="text-xs font-semibold text-slate-500">Alergi</p>
        <div class="flex flex-wrap gap-1 justify-end">
          @if ($patient->allergies)
            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 border border-rose-100">{{ $patient->allergies }}</span>
          @else
            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 border border-slate-200">Tidak ada</span>
          @endif
        </div>
      </div>
      <div class="h-px bg-slate-100"></div>
      <div class="flex items-start justify-between gap-3">
        <p class="text-xs font-semibold text-slate-500">Riwayat Penyakit</p>
        <p class="text-xs font-bold text-slate-900 text-right max-w-[60%]">{{ $patient->medical_history ?? 'Tidak ada' }}</p>
      </div>
      <div class="h-px bg-slate-100"></div>
      <div class="flex items-start justify-between gap-3">
        <p class="text-xs font-semibold text-slate-500">Tanggal Lahir</p>
        <p class="text-xs font-bold text-slate-900 text-right">{{ $patient->birth_date?->format('d M Y') ?? '-' }}</p>
      </div>
      <div class="h-px bg-slate-100"></div>
      <div class="flex items-start justify-between gap-3">
        <p class="text-xs font-semibold text-slate-500">Nomor RM</p>
        <p class="text-xs font-bold text-slate-900 text-right">{{ $patient->patient_number }}</p>
      </div>
    </div>

    <div class="mt-6 p-4 rounded-2xl bg-blue-50 border border-blue-100">
      <p class="text-xs text-blue-600 font-semibold uppercase mb-2">Catatan Penting</p>
      <p class="text-xs text-blue-700 leading-relaxed">
        Hasil pemeriksaan laboratorium khusus tidak ditampilkan di portal. Bidan akan menyampaikannya langsung kepada Anda saat kontrol.
      </p>
    </div>
  </div>
</x-portal-layout>
