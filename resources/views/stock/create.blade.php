<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Tambah Item</h2>
        <p class="text-slate-500 text-sm mt-0.5">Tambah layanan atau obat baru.</p>
    </x-slot>

    <div class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8">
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
            <form method="POST" action="{{ route('items.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Jenis <span class="text-rose-500">*</span></label>
                    <select name="type" required class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                        <option value="layanan">Layanan</option>
                        <option value="obat">Obat</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Nama Item <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Konsultasi ANC, Tablet Fe" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Satuan</label>
                    <input type="text" name="unit" value="{{ old('unit') }}" placeholder="Contoh: strip, kali, botol" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Harga <span class="text-rose-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price') }}" required min="0" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Stok Minimum</label>
                    <input type="number" name="minimum_stock" value="{{ old('minimum_stock', 0) }}" min="0" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                    <label class="ml-2 text-sm text-slate-700">Item aktif</label>
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <a href="{{ route('items.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">Batal</a>
                    <button type="submit" class="ml-auto inline-flex items-center gap-2 bg-blue-600 text-white text-sm font-bold px-6 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
                        Simpan Item
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
