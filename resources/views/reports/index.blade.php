<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Laporan Bulanan</h2>
        <p class="text-slate-500 text-sm mt-0.5">Laporan pelayanan dan keuangan.</p>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('reports.index') }}" class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <label class="text-xs font-bold text-slate-500 uppercase mb-1 block sm:mb-0">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="w-full sm:w-48 h-10 rounded-lg bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500 uppercase mb-1 block sm:mb-0">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="w-full sm:w-48 h-10 rounded-lg bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                </div>
                <button type="submit" class="w-auto sm:w-40 inline-flex items-center gap-2 justify-center bg-blue-600 text-white text-sm font-bold px-4 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
                    Tampilkan Laporan
                </button>
            </div>
        </form>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">ANC K1</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $clinicalReport['anc_k1'] }}</p>
            </div>
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">ANC K4</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $clinicalReport['anc_k4'] }}</p>
            </div>
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">ANC K6</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $clinicalReport['anc_k6'] }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                <h3 class="font-bold text-lg text-slate-900 mb-4">Kasus Berisiko</h3>
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-100">
                    <p class="text-2xl font-extrabold text-rose-700">{{ $clinicalReport['risk_cases'] }}</p>
                    <p class="text-xs text-slate-500 mt-1">Pasien dengan penanda risiko</p>
                </div>
            </div>
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                <h3 class="font-bold text-lg text-slate-900 mb-4">Pendapatan</h3>
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100">
                    <p class="text-2xl font-extrabold text-emerald-700">Rp {{ number_format($financeReport['total_income'], 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-500 mt-1">{{ $financeReport['invoice_count'] }} tagihan lunas</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6 mb-6">
            <h3 class="font-bold text-lg text-slate-900 mb-4">Peserta KB per Metode</h3>
            @if (count($clinicalReport['kb_by_method']) > 0)
                <div class="space-y-3">
                    @foreach ($clinicalReport['kb_by_method'] as $method => $count)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-sm font-medium text-slate-700">{{ ucfirst($method) }}</span>
                            <span class="text-sm font-bold text-slate-900">{{ $count }} orang</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-500">Belum ada data KB dalam periode ini.</p>
            @endif
        </div>

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
            <h3 class="font-bold text-lg text-slate-900 mb-4">Imunisasi & Rujukan</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-blue-50 border border-blue-100">
                    <p class="text-[10px] font-bold text-blue-600 uppercase">Imunisasi</p>
                    <p class="text-2xl font-extrabold text-blue-700">{{ $clinicalReport['immunization_count'] }}</p>
                    <p class="text-[10px] text-blue-500 mt-1">vaksinasi dalam periode</p>
                </div>
                <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-100">
                    <p class="text-[10px] font-bold text-indigo-600 uppercase">Rujukan</p>
                    <p class="text-2xl font-extrabold text-indigo-700">{{ $clinicalReport['referral_count'] }}</p>
                    <p class="text-[10px] text-indigo-500 mt-1">surat rujukan diterbitkan</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
