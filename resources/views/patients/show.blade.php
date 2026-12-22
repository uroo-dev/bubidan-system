<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Detail Pasien</h2>
        <p class="text-slate-500 text-sm mt-0.5">Informasi lengkap dan riwayat pasien.</p>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Identitas Pasien -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center font-extrabold text-xl">
                        {{ strtoupper(substr($patient->full_name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-slate-900">{{ $patient->full_name }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">No. RM: <span class="font-bold text-slate-800">{{ $patient->patient_number }}</span></p>
                    </div>
                </div>

                <div class="flex items-center gap-2 ml-auto sm:ml-0">
                    @can('patients.update', $patient)
                        <a href="{{ route('patients.edit', $patient) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 15l-2 5L9 9l11 4-5 2-5-2z"/></svg>
                            Ubah
                        </a>
                    @endcan
                    @can('patients.delete', $patient)
                        <form method="POST" action="{{ route('patients.destroy', $patient) }}" onsubmit="return confirm('Yakin ingin menghapus pasien ini? Data kunjungan akan menghalangi penghapusan.')">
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

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">NIK</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $patient->nik_hash ? '****' . substr(str_repeat('*', 12), 0, 12) : '-' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Kelamin</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Lahir</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $patient->birth_date ? $patient->birth_date->format('d M Y') : '-' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Golongan Darah</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $patient->blood_type ?? '-' }}</p>
                </div>
                <div class="sm:col-span-2 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nomor Telepon</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $patient->phone ?? '-' }}</p>
                </div>
                <div class="sm:col-span-2 lg:col-span-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $patient->address ?? '-' }}</p>
                </div>
            </div>

            <!-- Alergi & Riwayat (mencolok) -->
            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl border-l-4 border-rose-500 bg-rose-50">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <h4 class="font-bold text-sm text-rose-800 uppercase">Alergi</h4>
                    </div>
                    <p class="text-sm text-rose-900">{{ $patient->allergies ?? 'Tidak diketahui' }}</p>
                </div>
                <div class="p-4 rounded-2xl border-l-4 border-blue-500 bg-blue-50">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <h4 class="font-bold text-sm text-blue-800 uppercase">Riwayat Penyakit</h4>
                    </div>
                    <p class="text-sm text-blue-900">{{ $patient->medical_history ?? 'Tidak ada catatan' }}</p>
                </div>
            </div>

            <!-- Ibu & Anak -->
            @if ($patient->mother_id || $patient->children->count() > 0)
                <div class="mt-5 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <h4 class="font-bold text-sm text-slate-800 uppercase mb-3">Hubungan Keluarga</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if ($patient->mother)
                            <div class="p-3 rounded-xl bg-white border border-slate-200">
                                <p class="text-[10px] font-bold text-slate-400 uppercase">Ibu</p>
                                <p class="text-sm font-bold text-slate-900">{{ $patient->mother->full_name }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $patient->mother->patient_number }}</p>
                            </div>
                        @endif
                        @if ($patient->children->count() > 0)
                            <div class="p-3 rounded-xl bg-white border border-slate-200">
                                <p class="text-[10px] font-bold text-slate-400 uppercase">Anak</p>
                                <ul class="space-y-1">
                                    @foreach ($patient->children as $child)
                                        <li class="flex items-center justify-between">
                                            <span class="text-sm font-medium text-slate-900">{{ $child->full_name }}</span>
                                            <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ $child->patient_number }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Riwayat Kunjungan -->
        @if ($patient->visits->count() > 0)
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-lg text-slate-900">Riwayat Kunjungan</h3>
                    <a href="{{ route('patients.show', $patient) }}#kunjungan" class="text-xs font-bold text-blue-600">Semua &rsaquo;</a>
                </div>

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
                            @foreach ($patient->visits as $visit)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="py-3 text-slate-700">{{ $visit->visit_date->format('d M Y') }}</td>
                                    <td class="py-3 text-slate-700">{{ \App\Enums\ServiceType::tryFrom($visit->service_type)?->label() ?? $visit->service_type }}</td>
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
                                        <a href="#" class="text-sm font-semibold text-slate-600 hover:text-slate-800">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- Kehamilan -->
        @if ($patient->pregnancies->count() > 0)
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6 mb-6">
                <h3 class="font-bold text-lg text-slate-900 mb-4">Riwayat Kehamilan</h3>
                <div class="space-y-3">
                    @foreach ($patient->pregnancies as $pregnancy)
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-blue-600">G{{ $pregnancy->gravida }} P{{ $pregnancy->para }}</span>
                                <span class="text-xs font-bold text-slate-600 uppercase">{{ $pregnancy->status }}</span>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
                                <div>
                                    <p class="text-slate-400 font-bold uppercase">Tanggal HPHT</p>
                                    <p class="text-slate-800">{{ $pregnancy->lmp_date?->format('d M Y') ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-slate-400 font-bold uppercase">HPL</p>
                                    <p class="text-slate-800">{{ $pregnancy->due_date?->format('d M Y') ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-slate-400 font-bold uppercase">Tinggi Badan</p>
                                    <p class="text-slate-800">{{ $pregnancy->height_cm ? $pregnancy->height_cm . ' cm' : '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-slate-400 font-bold uppercase">Pemeriksaan ANC</p>
                                    <p class="text-slate-800">{{ $pregnancy->ancExaminations->count() }} kali</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Imunisasi Anak -->
        @if ($patient->immunizations->count() > 0)
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                <h3 class="font-bold text-lg text-slate-900 mb-4">Riwayat Imunisasi</h3>
                <div class="space-y-2">
                    @foreach ($patient->immunizations as $imm)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ $imm->vaccine_name }}</p>
                                <p class="text-xs text-slate-500">Dosis {{ $imm->dose_number }} · {{ $imm->given_date?->format('d M Y') }}</p>
                            </div>
                            <span class="text-xs font-bold text-slate-600">{{ $imm->given_at ?? '-' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
