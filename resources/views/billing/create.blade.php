<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Buat Tagihan</h2>
        <p class="text-slate-500 text-sm mt-0.5">Buat tagihan dengan layanan dan obat.</p>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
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
            <form id="invoiceForm" method="POST" action="{{ route('invoices.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Kunjungan <span class="text-rose-500">*</span></label>
                    <select name="visit_id" required class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500" id="visitSelect">
                        <option value="">- Pilih kunjungan -</option>
                        @foreach ($visits as $visit)
                            <option value="{{ $visit->id }}" {{ old('visit_id') == $visit->id ? 'selected' : '' }}>
                                {{ $visit->patient->full_name }} - {{ $visit->visit_date->format('d M Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Item Tagihan</label>
                    <div id="invoiceItemsContainer" class="space-y-3">
                        <div class="invoice-item bg-slate-50 p-4 rounded-xl border border-slate-200">
                            <div class="grid grid-cols-1 sm:grid-cols-5 gap-3 mb-3">
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase">Item</label>
                                    <select name="invoice_items[0][item_id]" class="w-full h-10 rounded-lg bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 item-select">
                                        <option value="">- Pilih item -</option>
                                        @foreach ($items as $item)
                                            <option value="{{ $item->id }}" data-price="{{ $item->price }}">{{ $item->name }} ({{ $item->type }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase">Nama</label>
                                    <input type="text" name="invoice_items[0][item_name]" class="w-full h-10 rounded-lg bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 item-name" placeholder="Nama item">
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase">Harga</label>
                                    <input type="number" name="invoice_items[0][price]" class="w-full h-10 rounded-lg bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 item-price" placeholder="0">
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase">Qty</label>
                                    <input type="number" name="invoice_items[0][quantity]" value="1" min="1" class="w-full h-10 rounded-lg bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 item-qty">
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase">Subtotal</label>
                                    <input type="number" name="invoice_items[0][subtotal]" class="w-full h-10 rounded-lg bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 item-subtotal" readonly placeholder="0">
                                </div>
                            </div>
                            <button type="button" class="text-xs text-rose-600 hover:text-rose-800 font-bold remove-item">Hapus Item</button>
                        </div>
                    </div>
                    <button type="button" id="addItemBtn" class="w-full inline-flex items-center gap-2 mt-3 bg-blue-50 text-blue-600 text-sm font-bold px-4 py-2 rounded-xl hover:bg-blue-100 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Tambah Item
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Diskon</label>
                        <input type="number" name="discount" value="0" min="0" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Metode Pembayaran</label>
                        <select name="payment_method" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                            <option value="tunai">Tunai</option>
                            <option value="debit">Debit</option>
                            <option value="kredit">Kredit</option>
                        </select>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-bold text-slate-700">Total Tagihan</span>
                        <span id="grandTotal" class="text-xl font-extrabold text-slate-900">Rp 0</span>
                    </div>
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <a href="{{ route('invoices.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">Batal</a>
                    <button type="submit" class="ml-auto inline-flex items-center gap-2 bg-blue-600 text-white text-sm font-bold px-6 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Simpan Tagihan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let itemIndex = 1;
        const addItemBtn = document.getElementById('addItemBtn');
        const container = document.getElementById('invoiceItemsContainer');

        addItemBtn.addEventListener('click', () => {
            const itemHtml = `
                <div class="invoice-item bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <div class="grid grid-cols-1 sm:grid-cols-5 gap-3 mb-3">
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase">Item</label>
                            <select name="invoice_items[${itemIndex}][item_id]" class="w-full h-10 rounded-lg bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 item-select">
                                <option value="">- Pilih item -</option>
                                ${Array.from(document.querySelectorAll('#visitSelect option')).map(opt => opt.outerHTML).join('')}
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase">Nama</label>
                            <input type="text" name="invoice_items[${itemIndex}][item_name]" class="w-full h-10 rounded-lg bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 item-name" placeholder="Nama item">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase">Harga</label>
                            <input type="number" name="invoice_items[${itemIndex}][price]" class="w-full h-10 rounded-lg bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 item-price" placeholder="0">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase">Qty</label>
                            <input type="number" name="invoice_items[${itemIndex}][quantity]" value="1" min="1" class="w-full h-10 rounded-lg bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 item-qty">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase">Subtotal</label>
                            <input type="number" name="invoice_items[${itemIndex}][subtotal]" class="w-full h-10 rounded-lg bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 item-subtotal" readonly placeholder="0">
                        </div>
                    </div>
                    <button type="button" class="text-xs text-rose-600 hover:text-rose-800 font-bold remove-item">Hapus Item</button>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', itemHtml);
            itemIndex++;
        });

        container.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-item')) {
                e.target.closest('.invoice-item').remove();
                updateTotals();
            }
        });

        container.addEventListener('input', (e) => {
            if (e.target.classList.contains('item-select')) {
                const selectedOption = e.target.options[e.target.selectedIndex];
                const row = e.target.closest('.invoice-item');
                row.querySelector('.item-name').value = selectedOption.text.split(' (')[0];
                row.querySelector('.item-price').value = selectedOption.dataset.price || '';
                updateSubtotal(row);
            }
            if (e.target.classList.contains('item-price') || e.target.classList.contains('item-qty')) {
                updateSubtotal(e.target.closest('.invoice-item'));
            }
            updateTotals();
        });

        function updateSubtotal(row) {
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            const qty = parseInt(row.querySelector('.item-qty').value) || 1;
            row.querySelector('.item-subtotal').value = price * qty;
        }

        function updateTotals() {
            let total = 0;
            document.querySelectorAll('.item-subtotal').forEach(el => {
                total += parseFloat(el.value) || 0;
            });
            document.getElementById('grandTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    </script>
</x-app-layout>
