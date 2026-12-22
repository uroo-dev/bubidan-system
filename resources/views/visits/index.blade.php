<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Kunjungan & Antrean</h2>
        <p class="text-slate-500 text-sm mt-0.5">Kelola antrean pasien harian per jenis layanan.</p>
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
                    <h3 class="font-bold text-lg text-slate-900">Daftar Kunjungan</h3>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $visits->total() }} kunjungan tercatat</p>
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <form method="GET" action="{{ route('visits.index') }}" class="flex-1 relative max-w-xs sm:max-w-md">
                        <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari pasien..." class="w-full h-11 pl-10 pr-4 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </form>

                    <select name="service" onchange="this.form.submit()" class="h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                        <option value="">Semua Layanan</option>
                        @foreach ($serviceTypes as $value => $label)
                            <option value="{{ $value }}" {{ $selectedService === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>

                    <select name="status" onchange="this.form.submit()" class="h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" {{ $selectedStatus === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>

                    @can('visits.create')
                        <a href="{{ route('visits.create') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white text-sm font-bold px-5 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Tambah Kunjungan
                        </a>
                    @endcan
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">No. Antre</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Pasien</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Layanan</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Tanggal</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Status</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($visits as $visit)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 font-bold text-slate-900">
                                    #{{ str_pad($visit->queue_number, 3, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="py-4 text-slate-800 font-medium">
                                    {{ $visit->patient->full_name }}
                                    <br>
                                    <span class="text-xs text-slate-500">{{ $visit->patient->patient_number }}</span>
                                </td>
                                <td class="py-4 text-slate-600">
                                    {{ \App\Enums\ServiceType::tryFrom($visit->service_type)?->label() ?? $visit->service_type }}
                                </td>
                                <td class="py-4 text-slate-600">{{ $visit->visit_date->format('d M Y') }}</td>
                                <td class="py-4">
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
                                <td class="py-4 text-right">
                                    <a href="{{ route('visits.show', $visit) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Detail</a>
                                    @can('visits.update', $visit)
                                        <a href="{{ route('visits.edit', $visit) }}" class="ml-3 text-sm font-semibold text-slate-600 hover:text-slate-800">Ubah</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400 text-sm">Belum ada data kunjungan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $visits->links() }}
        </div>
    </div>
</x-app-layout>
