<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Detail Imunisasi</h2>
        <p class="text-slate-500 text-sm mt-0.5">Informasi lengkap vaksinasi pasien.</p>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center font-extrabold text-xl">
                    {{ strtoupper(substr($immunization->patient->full_name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="font-bold text-lg text-slate-900">{{ $immunization->patient->full_name }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        No. RM: <span class="font-bold text-slate-800">{{ $immunization->patient->patient_number }}</span>
                    </p>
                </div>
            </div>

            <div class="ml-auto sm:ml-0">
                @can('immunizations.update', $immunization)
                    <a href="{{ route('immunizations.edit', $immunization) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 15l-2 5L9 9l11 4-5 2-5-2z"/></svg>
                        Ubah
                    </a>
                @endcan
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Vaksin</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $immunization->vaccine_name }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Dosis ke</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $immunization->dose_number }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $immunization->given_date->format('d M Y') }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Batch</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $immunization->batch_number ?? '-' }}</p>
                </div>
                <div class="sm:col-span-2 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tempat Diberikan</p>
                    <p class="text-base font-bold text-slate-900 mt-0.5">{{ $immunization->given_at ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
