<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Detail Rujukan</h2>
        <p class="text-slate-500 text-sm mt-0.5">Informasi lengkap rujukan pasien.</p>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center font-extrabold text-xl">
                    {{ strtoupper(substr($referral->visit->patient->full_name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="font-bold text-lg text-slate-900">{{ $referral->visit->patient->full_name }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        No. RM: <span class="font-bold text-slate-800">{{ $referral->visit->patient->patient_number }}</span> ·
                        Rujukan ke: {{ $referral->destination }}
                    </p>
                </div>
            </div>

            <div class="ml-auto sm:ml-0">
                <a href="{{ route('referrals.print', $referral) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-700 transition shadow-sm shadow-indigo-200/40" target="_blank">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17H2a2 2 0 01-2-2V4a2 2 0 012-2h5l2 2h10a2 2 0 012 2v2.5M17 17l-2 2m0 0l-2-2m2 2l2 2"/></svg>
                    Cetak PDF
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                    <h3 class="font-bold text-lg text-slate-900 mb-4">Informasi Rujukan</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tujuan</p>
                            <p class="text-base font-bold text-slate-900 mt-0.5">{{ $referral->destination }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Rujukan</p>
                            <p class="text-base font-bold text-slate-900 mt-0.5">{{ $referral->referred_at?->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</p>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold
                                @switch($referral->status)
                                    @case('terkirim') bg-blue-50 text-blue-700 @break
                                    @case('diproses') bg-amber-50 text-amber-700 @break
                                    @case('selesai') bg-emerald-50 text-emerald-700 @break
                                    @case('ditolak') bg-rose-50 text-rose-700 @break
                                    @default bg-slate-100 text-slate-600 @endswitch
                            ">
                                {{ $referral->status }}
                            </span>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alasan Rujukan</p>
                            <p class="text-base font-bold text-slate-900 mt-0.5">{{ $referral->reason }}</p>
                        </div>
                        @if ($referral->findings)
                            <div class="sm:col-span-2">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Temuan Pemeriksaan</p>
                                <p class="text-base font-bold text-slate-900 mt-0.5">{{ $referral->findings }}</p>
                            </div>
                        @endif
                        @if ($referral->action_taken)
                            <div class="sm:col-span-2">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tindakan yang Sudah Diberikan</p>
                                <p class="text-base font-bold text-slate-900 mt-0.5">{{ $referral->action_taken }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                @if ($referral->feedback)
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                        <h3 class="font-bold text-lg text-slate-900 mb-4">Umpan Balik dari Fasilitas Tujuan</h3>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <p class="text-base font-bold text-slate-900 mt-0.5">{{ $referral->feedback }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                    <h3 class="font-bold text-lg text-slate-900 mb-4">Umpan Balik</h3>
                    @if (!$referral->feedback)
                        <form method="POST" action="{{ route('referrals.feedback', $referral) }}">
                            @csrf
                            @method('PATCH')
                            <div class="space-y-3">
                                <label class="text-xs font-bold text-slate-500 uppercase">Status Baru</label>
                                <select name="status" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                                    <option value="terkirim" {{ $referral->status === 'terkirim' ? 'selected' : '' }}>Terkirim</option>
                                    <option value="diproses" {{ $referral->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="selesai" {{ $referral->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="ditolak" {{ $referral->status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>

                                <label class="text-xs font-bold text-slate-500 uppercase mt-3">Umpan Balik</label>
                                <textarea name="feedback" rows="4" class="w-full h-32 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500"></textarea>

                                <button type="submit" class="w-full inline-flex items-center gap-2 justify-center bg-blue-600 text-white text-sm font-bold px-6 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
                                    Simpan Umpan Balik
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
