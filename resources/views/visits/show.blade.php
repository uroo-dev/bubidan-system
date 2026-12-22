<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Detail Kunjungan</h2>
        <p class="text-slate-500 text-sm mt-0.5">Informasi lengkap kunjungan pasien.</p>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center font-extrabold text-xl">
                    {{ strtoupper(substr($visit->patient->full_name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="font-bold text-lg text-slate-900">{{ $visit->patient->full_name }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        No. RM: <span class="font-bold text-slate-800">{{ $visit->patient->patient_number }}</span> ·
                        Antrean: <span class="font-bold text-slate-800">#{{ str_pad($visit->queue_number, 3, '0', STR_PAD_LEFT) }}</span>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 ml-auto sm:ml-0">
                @can('visits.update', $visit)
                    <a href="{{ route('visits.edit', $visit) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 15l-2 5L9 9l11 4-5 2-5-2z"/></svg>
                        Ubah
                    </a>
                @endcan
                @can('visits.delete', $visit)
                    <form method="POST" action="{{ route('visits.destroy', $visit) }}" onsubmit="return confirm('Yakin ingin menghapus kunjungan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-50 text-rose-600 text-sm font-semibold hover:bg-rose-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Hapus
                        </button>
                    </form>
                @endcan
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Info kunjungan -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                    <h3 class="font-bold text-lg text-slate-900 mb-4">Informasi Kunjungan</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal</p>
                            <p class="text-base font-bold text-slate-900 mt-0.5">{{ $visit->visit_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Layanan</p>
                            <p class="text-base font-bold text-slate-900 mt-0.5">
                                {{ \App\Enums\ServiceType::tryFrom($visit->service_type)?->label() ?? $visit->service_type }}
                            </p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</p>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold
                                @switch($visit->status)
                                    @case('menunggu') bg-amber-50 text-amber-700 @break
                                    @case('dilayani') bg-blue-50 text-blue-700 @break
                                    @case('selesai') bg-emerald-50 text-emerald-700 @break
                                    @default bg-slate-100 text-slate-600 @endswitch
                            ">
                                {{ $visit->status }}
                            </span>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Petugas</p>
                            <p class="text-base font-bold text-slate-900 mt-0.5">{{ $visit->user->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Keluhan</p>
                            <p class="text-base font-bold text-slate-900 mt-0.5">{{ $visit->complaint ?? '-' }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Catatan</p>
                            <p class="text-base font-bold text-slate-900 mt-0.5">{{ $visit->notes ?? '-' }}</p>
                        </div>
                        @if ($visit->next_visit_date)
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kunjungan Berikutnya</p>
                                <p class="text-base font-bold text-slate-900 mt-0.5">{{ $visit->next_visit_date->format('d M Y') }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Tanda vital -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                    <h3 class="font-bold text-lg text-slate-900 mb-4">Tanda Vital</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        @if ($visit->weight)
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Berat Badan</p>
                                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $visit->weight }} kg</p>
                            </div>
                        @endif
                        @if ($visit->height)
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tinggi Badan</p>
                                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $visit->height }} cm</p>
                            </div>
                        @endif
                        @if ($visit->systolic && $visit->diastolic)
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tekanan Darah</p>
                                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $visit->systolic }}/{{ $visit->diastolic }} mmHg</p>
                            </div>
                        @endif
                        @if ($visit->temperature)
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Suhu</p>
                                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $visit->temperature }} °C</p>
                            </div>
                        @endif
                        @if ($visit->kb_method)
                            <div class="sm:col-span-2 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Metode KB</p>
                                <p class="text-base font-bold text-slate-900 mt-0.5">{{ $visit->kb_method }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Pemeriksaan ANC -->
                @if ($visit->ancExam)
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                        <h3 class="font-bold text-lg text-slate-900 mb-4">Pemeriksaan ANC</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">LiLA</p>
                                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $visit->ancExam->lila_cm ? $visit->ancExam->lila_cm . ' cm' : '-' }}</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tinggi Fundus</p>
                                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $visit->ancExam->fundal_height ? $visit->ancExam->fundal_height . ' cm' : '-' }}</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Denyut Jantung Janin</p>
                                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $visit->ancExam->fetal_heart_rate ? $visit->ancExam->fetal_heart_rate . '/menit' : '-' }}</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Hb</p>
                                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $visit->ancExam->hb ? $visit->ancExam->hb . ' g/dL' : '-' }}</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Protein Urine</p>
                                <p class="text-base font-bold text-slate-900 mt-0.5">{{ $visit->ancExam->urine_protein ?? '-' }}</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Presentasi</p>
                                <p class="text-base font-bold text-slate-900 mt-0.5">{{ $visit->ancExam->presentation ?? '-' }}</p>
                            </div>
                        </div>

                        @if ($visit->ancExam->risk_flags && count($visit->ancExam->risk_flags) > 0)
                            <div class="mt-4 p-4 rounded-2xl border-l-4 border-rose-500 bg-rose-50">
                                <div class="flex items-center gap-2 mb-2">
                                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <h4 class="font-bold text-sm text-rose-800 uppercase">Penanda Risiko</h4>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($visit->ancExam->risk_flags as $flag)
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-white text-rose-600 border border-rose-200">
                                            {{ $flag }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="mt-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Penilaian</p>
                            <p class="text-base font-bold text-slate-900 mt-0.5">{{ $visit->ancExam->assessment ?? '-' }}</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Rencana</p>
                            <p class="text-base font-bold text-slate-900 mt-0.5">{{ $visit->ancExam->plan ?? '-' }}</p>
                        </div>
                    </div>
                @endif

                @can('visits.update-status', $visit)
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                        <h3 class="font-bold text-lg text-slate-900 mb-4">Ubah Status</h3>
                        <form method="POST" action="{{ route('visits.update-status', $visit) }}">
                            @csrf
                            @method('PATCH')
                            <div class="space-y-3">
                                <label class="text-xs font-bold text-slate-500 uppercase">Status Baru</label>
                                <select name="status" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                                    <option value="menunggu" {{ $visit->status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="dilayani" {{ $visit->status === 'dilayani' ? 'selected' : '' }}>Dilayani</option>
                                    <option value="selesai" {{ $visit->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                                <button type="submit" class="w-full inline-flex items-center gap-2 justify-center bg-blue-600 text-white text-sm font-bold px-6 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
                                    Simpan Status
                                </button>
                            </div>
                        </form>
                    </div>
                @endcan
            </div>

            <!-- Sidebar: Aksi cepat -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                    <h3 class="font-bold text-lg text-slate-900 mb-4">Tindak Lanjut</h3>
                    <div class="space-y-3">
                        @can('clinical.record')
                            <a href="{{ route('anc.create') }}?visit_id={{ $visit->id }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-blue-50 border border-blue-100 text-blue-600 text-sm font-semibold hover:bg-blue-100 transition block">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Pemeriksaan ANC
                            </a>
                        @endcan
                        <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 text-sm font-semibold hover:bg-emerald-100 transition block">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.286 1.152 4.212 2.725 5.474a2 2 0 001.575.612h8a2 2 0 001.575-.612A10 10 0 0020 17V7c0-2.286-1.152-4.212-2.725-5.474A2 2 0 0016.25.612H8.25a2 2 0 00-1.575.612C5.152 2.788 4 4.714 4 7zM16 11V9a4 4 0 00-8 0v2M4 7h16"/></svg>
                            Catat Imunisasi
                        </a>
                        @if ($visit->status !== 'selesai')
                            <form method="POST" action="{{ route('visits.update-status', $visit) }}" @submit>
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="status" value="selesai" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl bg-rose-50 border border-rose-100 text-rose-600 text-sm font-semibold hover:bg-rose-100 transition block">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Tandai Selesai
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
