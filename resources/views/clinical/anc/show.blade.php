<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Detail Pemeriksaan ANC</h2>
        <p class="text-slate-500 text-sm mt-0.5">Hasil pemeriksaan antenatal care pasien.</p>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center font-extrabold text-xl">
                    {{ strtoupper(substr($exam->visit?->patient->full_name ?? 'Pasien', 0, 1)) }}
                </div>
                <div>
                    <h3 class="font-bold text-lg text-slate-900">{{ $exam->visit?->patient->full_name ?? 'Pasien' }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        No. RM: <span class="font-bold text-slate-800">{{ $exam->visit?->patient->patient_number ?? '-' }}</span> ·
                        Kunjungan: {{ $exam->visit?->visit_date?->format('d M Y') ?? '-' }}
                    </p>
                </div>
            </div>

            <div class="ml-auto sm:ml-0">
                @can('anc.update', $exam)
                    <a href="{{ route('anc.edit', $exam) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 15l-2 5L9 9l11 4-5 2-5-2z"/></svg>
                        Ubah
                    </a>
                @endcan
            </div>
        </div>

        <!-- Data Pemeriksaan -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6 mb-6">
            <h3 class="font-bold text-lg text-slate-900 mb-4">Data Pemeriksaan</h3>
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">LiLA</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $exam->lila_cm ? $exam->lila_cm . ' cm' : '-' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tinggi Fundus</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $exam->fundal_height ? $exam->fundal_height . ' cm' : '-' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">DJJ (per menit)</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $exam->fetal_heart_rate ? $exam->fetal_heart_rate : '-' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Presentasi</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $exam->presentation ?? '-' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Hb</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $exam->hb ? $exam->hb . ' g/dL' : '-' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Protein Urine</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $exam->urine_protein ?? '-' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">HIV</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $exam->hiv_result ?? '-' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sifilis</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $exam->syphilis_result ?? '-' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Hepatitis B</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $exam->hbsag_result ?? '-' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tablet Fe</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $exam->iron_tablets ?? '-' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Dosis Td</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $exam->td_dose ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Penilaian & Rencana -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6 mb-6">
            <h3 class="font-bold text-lg text-slate-900 mb-4">Penilaian & Rencana</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Penilaian</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $exam->assessment ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Rencana</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $exam->plan ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Penanda Risiko -->
        @if ($exam->risk_flags && count($exam->risk_flags) > 0)
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <h3 class="font-bold text-lg text-slate-900">Penanda Risiko</h3>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach ($exam->risk_flags as $flag)
                        <span class="px-3 py-1.5 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-sm font-bold">
                            {{ $flag }}
                        </span>
                    @endforeach
                </div>
                <p class="mt-3 text-xs text-slate-500">
                    Penanda ini adalah alat bantu, bukan diagnosis. Semua ambang batas harus disetujui bidan sebelum dipakai.
                </p>
            </div>
        @endif
    </div>
</x-app-layout>
