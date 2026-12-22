<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Ubah Pemeriksaan ANC</h2>
        <p class="text-slate-500 text-sm mt-0.5">Perbarui hasil pemeriksaan ANC.</p>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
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
            <form method="POST" action="{{ route('anc.update', $exam) }}" class="space-y-5">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Kunjungan <span class="text-rose-500">*</span></label>
                        <select name="visit_id" required class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                            <option value="">- Pilih kunjungan -</option>
                            @foreach ($visits as $visit)
                                <option value="{{ $visit->id }}" {{ old('visit_id', $exam->visit_id) == $visit->id ? 'selected' : '' }}>
                                    {{ $visit->patient->full_name }} - {{ $visit->visit_date->format('d M Y') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Kehamilan <span class="text-rose-500">*</span></label>
                        <select name="pregnancy_id" required class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                            <option value="">- Pilih kehamilan -</option>
                            @foreach ($pregnancies as $preg)
                                <option value="{{ $preg->id }}" {{ old('pregnancy_id', $exam->pregnancy_id) == $preg->id ? 'selected' : '' }}>
                                    {{ $preg->patient->full_name }} - G{{ $preg->gravida }} P{{ $preg->para }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">LiLA (cm)</label>
                        <input type="number" name="lila_cm" value="{{ old('lila_cm', $exam->lila_cm) }}" step="0.1" min="15" max="50" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Tinggi Fundus (cm)</label>
                        <input type="number" name="fundal_height" value="{{ old('fundal_height', $exam->fundal_height) }}" step="0.1" min="15" max="50" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Denyut Jantung Janin</label>
                        <input type="number" name="fetal_heart_rate" value="{{ old('fetal_heart_rate', $exam->fetal_heart_rate) }}" min="50" max="200" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Presentasi Janin</label>
                        <input type="text" name="presentation" value="{{ old('presentation', $exam->presentation) }}" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Hb (g/dL)</label>
                        <input type="number" name="hb" value="{{ old('hb', $exam->hb) }}" step="0.1" min="3" max="20" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Protein Urine</label>
                        <select name="urine_protein" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                            <option value="" {{ old('urine_protein', $exam->urine_protein) === '' ? 'selected' : '' }}>- Pilih -</option>
                            <option value="negatif" {{ old('urine_protein', $exam->urine_protein) === 'negatif' ? 'selected' : '' }}>Negatif</option>
                            <option value="positif" {{ old('urine_protein', $exam->urine_protein) === 'positif' ? 'selected' : '' }}>Positif</option>
                            <option value="1+" {{ old('urine_protein', $exam->urine_protein) === '1+' ? 'selected' : '' }}>1+</option>
                            <option value="2+" {{ old('urine_protein', $exam->urine_protein) === '2+' ? 'selected' : '' }}>2+</option>
                            <option value="3+" {{ old('urine_protein', $exam->urine_protein) === '3+' ? 'selected' : '' }}>3+</option>
                            <option value="4+" {{ old('urine_protein', $exam->urine_protein) === '4+' ? 'selected' : '' }}>4+</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Tes HIV</label>
                        <select name="hiv_result" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                            <option value="" {{ old('hiv_result', $exam->hiv_result) === '' ? 'selected' : '' }}>- Pilih -</option>
                            <option value="non-reaktif" {{ old('hiv_result', $exam->hiv_result) === 'non-reaktif' ? 'selected' : '' }}>Non-reaktif</option>
                            <option value="reaktif" {{ old('hiv_result', $exam->hiv_result) === 'reaktif' ? 'selected' : '' }}>Reaktif</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Tes Sifilis</label>
                        <select name="syphilis_result" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                            <option value="" {{ old('syphilis_result', $exam->syphilis_result) === '' ? 'selected' : '' }}>- Pilih -</option>
                            <option value="non-reaktif" {{ old('syphilis_result', $exam->syphilis_result) === 'non-reaktif' ? 'selected' : '' }}>Non-reaktif</option>
                            <option value="reaktif" {{ old('syphilis_result', $exam->syphilis_result) === 'reaktif' ? 'selected' : '' }}>Reaktif</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Tes Hepatitis B</label>
                        <select name="hbsag_result" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                            <option value="" {{ old('hbsag_result', $exam->hbsag_result) === '' ? 'selected' : '' }}>- Pilih -</option>
                            <option value="non-reaktif" {{ old('hbsag_result', $exam->hbsag_result) === 'non-reaktif' ? 'selected' : '' }}>Non-reaktif</option>
                            <option value="reaktif" {{ old('hbsag_result', $exam->hbsag_result) === 'reaktif' ? 'selected' : '' }}>Reaktif</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Tablet Tambah Darah</label>
                        <input type="number" name="iron_tablets" value="{{ old('iron_tablets', $exam->iron_tablets) }}" min="0" max="100" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Dosis Td</label>
                        <input type="text" name="td_dose" value="{{ old('td_dose', $exam->td_dose) }}" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Penilaian</label>
                    <textarea name="assessment" rows="3" class="w-full h-24 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">{{ old('assessment', $exam->assessment) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Rencana</label>
                    <textarea name="plan" rows="3" class="w-full h-24 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">{{ old('plan', $exam->plan) }}</textarea>
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <a href="{{ route('anc.show', $exam) }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">Batal</a>
                    <button type="submit" class="ml-auto inline-flex items-center gap-2 bg-blue-600 text-white text-sm font-bold px-6 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
