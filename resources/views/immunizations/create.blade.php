<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Catat Imunisasi</h2>
        <p class="text-slate-500 text-sm mt-0.5">Isi data vaksin yang diberikan kepada pasien.</p>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        @if ($errors->any())
            <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-sm">
                <h4 class="font-bold mb-1">Mohon perbaiki kesalahan berikut:</h4>
                <ul class="list-disc list-inside space-y-1 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
            <form method="POST" action="{{ route('immunizations.store') }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Pasien <span class="text-rose-500">*</span></label>
                        <select name="patient_id" required class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                            <option value="">- Pilih pasien -</option>
                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->full_name }} ({{ $patient->patient_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Kunjungan (opsional)</label>
                        <select name="visit_id" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                            <option value="">- Tidak ada kunjungan terkait -</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Nama Vaksin <span class="text-rose-500">*</span></label>
                        <input type="text" name="vaccine_name" value="{{ old('vaccine_name') }}" required placeholder="Contoh: BCG, DPT-HB-Hib, Campak" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Dosis ke <span class="text-rose-500">*</span></label>
                        <input type="number" name="dose_number" value="{{ old('dose_number', 1) }}" required min="1" max="10" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Tanggal Diberikan <span class="text-rose-500">*</span></label>
                        <input type="date" name="given_date" value="{{ old('given_date', now()->toDateString()) }}" required class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Nomor Batch</label>
                        <input type="text" name="batch_number" value="{{ old('batch_number') }}" placeholder="Contoh: BCG-2026-001" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Tempat Diberikan</label>
                        <input type="text" name="given_at" value="{{ old('given_at') }}" placeholder="Contoh: TPMB BUANA BIDAN / Posyandu Melati" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <a href="{{ route('immunizations.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">Batal</a>
                    <button type="submit" class="ml-auto inline-flex items-center gap-2 bg-blue-600 text-white text-sm font-bold px-6 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Simpan Imunisasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
