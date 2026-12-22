<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Data Rujukan</h2>
        <p class="text-slate-500 text-sm mt-0.5">Kelola data rujukan pasien ke fasilitas lain.</p>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-800 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                <div>
                    <h3 class="font-bold text-lg text-slate-900">Daftar Rujukan</h3>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $referrals->total() }} rujukan tercatat</p>
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    @can('referrals.create')
                        <a href="{{ route('referrals.create') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white text-sm font-bold px-5 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Buat Rujukan
                        </a>
                    @endcan
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Pasien</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Tujuan</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Tanggal</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Status</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($referrals as $ref)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 text-slate-800 font-medium">
                                    {{ $ref->visit->patient->full_name }}
                                    <br>
                                    <span class="text-xs text-slate-500">{{ $ref->visit->patient->patient_number }}</span>
                                </td>
                                <td class="py-4 text-slate-600">{{ $ref->destination }}</td>
                                <td class="py-4 text-slate-600">{{ $ref->referred_at?->format('d M Y') }}</td>
                                <td class="py-4">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold
                                        @switch($ref->status)
                                            @case('terkirim') bg-blue-50 text-blue-700 @break
                                            @case('diproses') bg-amber-50 text-amber-700 @break
                                            @case('selesai') bg-emerald-50 text-emerald-700 @break
                                            @case('ditolak') bg-rose-50 text-rose-700 @break
                                            @default bg-slate-100 text-slate-600 @endswitch
                                    ">
                                        {{ $ref->status }}
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    <a href="{{ route('referrals.show', $ref) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Lihat</a>
                                    @can('referrals.update', $ref)
                                        <a href="{{ route('referrals.edit', $ref) }}" class="ml-2 text-sm font-semibold text-slate-600 hover:text-slate-800">Ubah</a>
                                    @endcan
                                    @can('referrals.print', $ref)
                                        <a href="{{ route('referrals.print', $ref) }}" class="ml-2 text-sm font-semibold text-indigo-600 hover:text-indigo-700" target="_blank">
                                            Cetak PDF
                                        </a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400 text-sm">Belum ada data rujukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $referrals->links() }}
        </div>
    </div>
</x-app-layout>
