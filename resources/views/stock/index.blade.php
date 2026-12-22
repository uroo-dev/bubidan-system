<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Stok Obat & Layanan</h2>
        <p class="text-slate-500 text-sm mt-0.5">Kelola data item dan stok obat.</p>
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
                    <h3 class="font-bold text-lg text-slate-900">Daftar Item</h3>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $items->total() }} item</p>
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    @can('items.create')
                        <a href="{{ route('items.create') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white text-sm font-bold px-5 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Tambah Item
                        </a>
                    @endcan
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Jenis</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Nama</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Satuan</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase text-right">Harga</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase text-right">Stok Min</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase">Aktif</th>
                            <th class="pb-3 mb-3 text-xs font-bold text-slate-400 uppercase text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($items as $item)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 text-slate-600">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold
                                        @if($item->type === 'obat') bg-rose-50 text-rose-600 @else bg-blue-50 text-blue-600 @endif
                                    ">
                                        {{ $item->type === 'obat' ? 'Obat' : 'Layanan' }}
                                    </span>
                                </td>
                                <td class="py-4 text-slate-800 font-medium">{{ $item->name }}</td>
                                <td class="py-4 text-slate-600">{{ $item->unit ?? '-' }}</td>
                                <td class="py-4 text-slate-600 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="py-4 text-slate-600 text-right">{{ $item->minimum_stock }}</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold
                                        {{ $item->is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}
                                    ">
                                        {{ $item->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    @can('items.update', $item)
                                        <a href="{{ route('items.edit', $item) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Ubah</a>
                                    @endcan
                                    @can('items.delete', $item)
                                        <form method="POST" action="{{ route('items.destroy', $item) }}" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus item ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ml-2 text-sm font-semibold text-rose-600 hover:text-rose-800">
                                                Hapus
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400 text-sm">Belum ada data item.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $items->links() }}
        </div>

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
            <h3 class="font-bold text-lg text-slate-900 mb-4">Stok Masuk & Koreksi</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-xs font-bold text-slate-500 uppercase mb-3">Stok Masuk</h4>
                    <form method="POST" action="{{ route('stock.receive') }}" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <select name="item_id" class="w-full h-10 rounded-lg bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                                <option value="">- Pilih item -</option>
                                @foreach ($items as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <input type="number" name="quantity" min="1" placeholder="Qty" class="w-full h-10 rounded-lg bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="date" name="expiry_date" class="w-full h-10 rounded-lg bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                            <input type="text" name="note" placeholder="Catatan" class="w-full h-10 rounded-lg bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                        </div>
                        <button type="submit" class="w-full inline-flex items-center gap-2 justify-center bg-blue-600 text-white text-sm font-bold px-4 py-2 rounded-xl hover:bg-blue-700 transition">
                            Terima Stok
                        </button>
                    </form>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-500 uppercase mb-3">Koreksi Stok</h4>
                    <form method="POST" action="{{ route('stock.adjust') }}" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <select name="item_id" class="w-full h-10 rounded-lg bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                                <option value="">- Pilih item -</option>
                                @foreach ($items as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <input type="number" name="quantity" placeholder="Qty (bisa negatif)" class="w-full h-10 rounded-lg bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                        </div>
                        <input type="text" name="note" placeholder="Catatan koreksi" class="w-full h-10 rounded-lg bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                        <button type="submit" class="w-full inline-flex items-center gap-2 justify-center bg-amber-600 text-white text-sm font-bold px-4 py-2 rounded-xl hover:bg-amber-700 transition">
                            Koreksi Stok
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
