<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Data Pasien</h2>
        <p class="text-slate-500 text-sm mt-0.5">Kelola data rekam medis pasien praktik bidan.</p>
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
                    <h3 class="font-bold text-lg text-slate-900">Daftar Pasien</h3>
                    <p class="text-xs text-slate-400 mt-0.5">
                        {{ $patients->total() }} pasien terdaftar
                    </p>
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <form method="GET" action="{{ route('patients.index') }}" class="flex-1 relative">
                        <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama, No. RM, atau NIK..." class="w-full h-11 pl-10 pr-4 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </form>

                    @can('patients.create')
                        <a href="{{ route('patients.create') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white text-sm font-bold px-5 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Tambah Pasien
                        </a>
                    @endcan
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">No. RM</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Nama</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Jenis Kelamin</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Tgl. Lahir</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Telepon</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($patients as $patient)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 font-bold text-slate-900">{{ $patient->patient_number }}</td>
                                <td class="py-4 text-slate-800 font-medium">
                                    {{ $patient->full_name }}
                                    @if ($patient->allergies)
                                        <span class="ml-2 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 text-[10px] font-bold border border-rose-100">
                                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            Alergi
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 text-slate-600">{{ $patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                <td class="py-4 text-slate-600">{{ $patient->birth_date ? $patient->birth_date->format('d M Y') : '-' }}</td>
                                <td class="py-4 text-slate-600">{{ $patient->phone ?? '-' }}</td>
                                <td class="py-4 text-right">
                                    <a href="{{ route('patients.show', $patient) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Lihat</a>
                                    @can('patients.update', $patient)
                                        <a href="{{ route('patients.edit', $patient) }}" class="ml-3 text-sm font-semibold text-slate-600 hover:text-slate-800">Ubah</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400 text-sm">Belum ada data pasien.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $patients->links() }}
        </div>
    </div>
</x-app-layout>
