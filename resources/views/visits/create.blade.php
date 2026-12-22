<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Kunjungan Baru</h2>
        <p class="text-slate-500 text-sm mt-0.5">Daftarkan pasien ke antrean harian.</p>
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
            <form method="POST" action="{{ route('visits.store') }}" class="space-y-5">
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
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Jenis Layanan <span class="text-rose-500">*</span></label>
                        <select name="service_type" required class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                            @foreach ($serviceTypes as $value => $label)
                                <option value="{{ $value }}" {{ old('service_type') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Tanggal Kunjungan <span class="text-rose-500">*</span></label>
                        <input type="date" name="visit_date" value="{{ old('visit_date', now()->toDateString()) }}" required class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Keluhan</label>
                        <input type="text" name="complaint" value="{{ old('complaint') }}" placeholder="Contoh: Kontrol rutin kehamilan" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Berat Badan (kg)</label>
                        <input type="number" name="weight" value="{{ old('weight') }}" step="0.01" min="0" max="300" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Tinggi Badan (cm)</label>
                        <input type="number" name="height" value="{{ old('height') }}" step="0.01" min="0" max="300" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Suhu (°C)</label>
                        <input type="number" name="temperature" value="{{ old('temperature') }}" step="0.1" min="30" max="45" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Tekanan Darah Sistolik</label>
                        <input type="number" name="systolic" value="{{ old('systolic') }}" min="0" max="300" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Tekanan Darah Diastolik</label>
                        <input type="number" name="diastolic" value="{{ old('diastolic') }}" min="0" max="200" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Metode KB (jika layanan KB)</label>
                    <input type="text" name="kb_method" value="{{ old('kb_method') }}" placeholder="Contoh: Suntik 3 Bulan, Pil, Suntik 1 Bulan" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Catatan</label>
                    <textarea name="notes" rows="3" class="w-full h-24 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">{{ old('notes') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Tanggal Kunjungan Berikutnya</label>
                    <input type="date" name="next_visit_date" value="{{ old('next_visit_date') }}" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <a href="{{ route('visits.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">Batal</a>
                    <button type="submit" class="ml-auto inline-flex items-center gap-2 bg-blue-600 text-white text-sm font-bold px-6 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Daftarkan Antrean
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
