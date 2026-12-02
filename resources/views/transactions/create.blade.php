@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-semibold text-gray-900">Transaksi baru</h1>
        <a href="{{ route('transactions.index') }}" class="text-sm text-sky-700 hover:underline">Kembali ke daftar</a>
    </div>

    @if ($errors->any())
        <div class="rounded-lg bg-red-50 p-3 text-sm text-red-800" role="alert">
            <p class="mb-1 font-medium">Transaksi belum tersimpan. Periksa hal berikut:</p>
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('transactions.store') }}" id="trx-form" class="space-y-4">
        @csrf

        {{-- Jenis transaksi --}}
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="kanal" class="mb-1 block text-sm font-medium text-gray-700">Kanal penjualan</label>
                    <select id="kanal" name="kanal" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="toko" @selected(old('kanal', 'toko') === 'toko')>Transaksi di toko</option>
                        <option value="wa" @selected(old('kanal') === 'wa')>Pesanan WhatsApp</option>
                    </select>
                </div>
                <div>
                    <label for="tipe_harga" class="mb-1 block text-sm font-medium text-gray-700">Tipe harga</label>
                    <select id="tipe_harga" name="tipe_harga" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="normal" @selected(old('tipe_harga', 'normal') === 'normal')>Normal</option>
                        <option value="reseller" @selected(old('tipe_harga') === 'reseller')>Reseller / grosir</option>
                    </select>
                </div>
                <div>
                    <label for="customer_id" class="mb-1 block text-sm font-medium text-gray-700">Pelanggan (opsional)</label>
                    <select id="customer_id" name="customer_id" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Pembeli umum</option>
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>{{ $c->nama_pelanggan }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Data pesanan WhatsApp --}}
        <div id="wa-fields" class="hidden rounded-lg border border-gray-200 bg-white p-4">
            <h2 class="mb-3 text-sm font-medium text-gray-900">Data pesanan WhatsApp</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="nama_pemesan" class="mb-1 block text-sm font-medium text-gray-700">Nama pemesan</label>
                    <input id="nama_pemesan" name="nama_pemesan" type="text" value="{{ old('nama_pemesan') }}" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label for="nomor_wa" class="mb-1 block text-sm font-medium text-gray-700">Nomor WhatsApp</label>
                    <input id="nomor_wa" name="nomor_wa" type="text" inputmode="tel" value="{{ old('nomor_wa') }}" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label for="metode_pengiriman" class="mb-1 block text-sm font-medium text-gray-700">Pengambilan barang</label>
                    <select id="metode_pengiriman" name="metode_pengiriman" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="ambil" @selected(old('metode_pengiriman', 'ambil') === 'ambil')>Ambil di toko</option>
                        <option value="gosend" @selected(old('metode_pengiriman') === 'gosend')>Kirim GoSend / driver online</option>
                    </select>
                </div>
                <div id="ongkir-wrap" class="hidden">
                    <label for="ongkir" class="mb-1 block text-sm font-medium text-gray-700">Ongkir (Rp)</label>
                    <input id="ongkir" name="ongkir" type="number" min="0" value="{{ old('ongkir', 0) }}" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div id="alamat-wrap" class="hidden sm:col-span-2">
                    <label for="alamat_pengiriman" class="mb-1 block text-sm font-medium text-gray-700">Alamat kirim</label>
                    <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ old('alamat_pengiriman') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Item produk --}}
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <h2 class="mb-3 text-sm font-medium text-gray-900">Produk</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-gray-600">
                        <tr>
                            <th class="pb-2 pr-2 font-medium">Produk</th>
                            <th class="pb-2 pr-2 font-medium">Jumlah</th>
                            <th class="pb-2 pr-2 text-right font-medium">Subtotal</th>
                            <th class="pb-2"></th>
                        </tr>
                    </thead>
                    <tbody id="item-rows"></tbody>
                </table>
            </div>
            <button type="button" id="add-row"
                class="mt-3 rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                Tambah produk
            </button>
        </div>

        {{-- Pembayaran --}}
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="metode_bayar" class="mb-1 block text-sm font-medium text-gray-700">Metode bayar</label>
                    <select id="metode_bayar" name="metode_bayar" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="tunai" @selected(old('metode_bayar', 'tunai') === 'tunai')>Tunai</option>
                        <option value="transfer" @selected(old('metode_bayar') === 'transfer')>Transfer</option>
                        <option value="qris" @selected(old('metode_bayar') === 'qris')>QRIS</option>
                    </select>
                </div>
                <div id="tunai-wrap">
                    <label for="uang_dibayar" class="mb-1 block text-sm font-medium text-gray-700">Uang dibayar (Rp)</label>
                    <input id="uang_dibayar" name="uang_dibayar" type="number" min="0" value="{{ old('uang_dibayar') }}" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label for="catatan" class="mb-1 block text-sm font-medium text-gray-700">Catatan (opsional)</label>
                    <input id="catatan" name="catatan" type="text" value="{{ old('catatan') }}" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
            </div>

            <dl class="mt-4 space-y-1 border-t border-gray-100 pt-4 text-sm">
                <div class="flex justify-between text-gray-600"><dt>Total belanja</dt><dd id="total-text" class="font-medium text-gray-900">Rp0</dd></div>
                <div class="flex justify-between text-gray-600"><dt>Kembalian</dt><dd id="kembalian-text">Rp0</dd></div>
            </dl>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                Simpan transaksi
            </button>
        </div>
    </form>
</div>

<script>
(() => {
    const products = @json($productMap);
    const customers = @json($customerMap);
    let items = @json(old('items', [['product_id' => '', 'qty' => 1]]));
    items = Object.values(items);

    const $ = (id) => document.getElementById(id);
    const rp = (n) => 'Rp' + Number(n || 0).toLocaleString('id-ID');
    const price = (pid) => products[pid] ? products[pid][$('tipe_harga').value] : 0;

    function lineSubtotal(row) {
        return price(row.product_id) * (parseInt(row.qty) || 0);
    }

    function recalc() {
        const ongkir = $('metode_pengiriman').value === 'gosend' && $('kanal').value === 'wa'
            ? (parseInt($('ongkir').value) || 0) : 0;
        const total = items.reduce((s, r) => s + lineSubtotal(r), 0) + ongkir;
        $('total-text').textContent = rp(total);
        const paid = parseInt($('uang_dibayar').value) || 0;
        $('kembalian-text').textContent = $('metode_bayar').value === 'tunai' ? rp(Math.max(paid - total, 0)) : rp(0);
        document.querySelectorAll('[data-subtotal]').forEach((el) => {
            el.textContent = rp(lineSubtotal(items[el.dataset.subtotal]));
        });
    }

    function renderRows() {
        const tbody = $('item-rows');
        tbody.innerHTML = '';
        items.forEach((row, i) => {
            const options = '<option value="">Pilih produk</option>' + Object.entries(products).map(([id, p]) =>
                `<option value="${id}" ${String(row.product_id) === id ? 'selected' : ''}>${p.nama} (stok ${p.stok})</option>`
            ).join('');
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="py-1 pr-2"><select name="items[${i}][product_id]" class="w-full min-w-[12rem] rounded-lg border-gray-300 text-sm" data-i="${i}" data-f="product_id">${options}</select></td>
                <td class="py-1 pr-2"><input type="number" min="1" name="items[${i}][qty]" value="${row.qty}" class="w-24 rounded-lg border-gray-300 text-sm" data-i="${i}" data-f="qty"></td>
                <td class="whitespace-nowrap py-1 pr-2 text-right text-gray-900" data-subtotal="${i}"></td>
                <td class="py-1 text-right"><button type="button" class="text-sm text-red-700 hover:underline" data-remove="${i}">Hapus</button></td>`;
            tbody.appendChild(tr);
        });
        recalc();
    }

    function syncVisibility() {
        const wa = $('kanal').value === 'wa';
        const gosend = wa && $('metode_pengiriman').value === 'gosend';
        $('wa-fields').classList.toggle('hidden', !wa);
        $('ongkir-wrap').classList.toggle('hidden', !gosend);
        $('alamat-wrap').classList.toggle('hidden', !gosend);
        $('tunai-wrap').classList.toggle('hidden', $('metode_bayar').value !== 'tunai');
        recalc();
    }

    $('item-rows').addEventListener('input', (e) => {
        const { i, f } = e.target.dataset;
        if (i === undefined) return;
        items[i][f] = e.target.value;
        recalc();
    });
    $('item-rows').addEventListener('click', (e) => {
        const i = e.target.dataset.remove;
        if (i === undefined) return;
        items.splice(i, 1);
        if (!items.length) items.push({ product_id: '', qty: 1 });
        renderRows();
    });
    $('add-row').addEventListener('click', () => { items.push({ product_id: '', qty: 1 }); renderRows(); });

    ['kanal', 'metode_pengiriman', 'metode_bayar'].forEach((id) => $(id).addEventListener('change', syncVisibility));
    ['tipe_harga', 'ongkir', 'uang_dibayar'].forEach((id) => $(id).addEventListener('input', recalc));

    // Pilih pelanggan → isi otomatis data pemesan dan tipe harga.
    $('customer_id').addEventListener('change', (e) => {
        const c = customers[e.target.value];
        if (!c) return;
        $('tipe_harga').value = c.tipe === 'reseller' ? 'reseller' : 'normal';
        if (!$('nama_pemesan').value) $('nama_pemesan').value = c.nama || '';
        if (!$('nomor_wa').value) $('nomor_wa').value = c.wa || '';
        if (!$('alamat_pengiriman').value) $('alamat_pengiriman').value = c.alamat || '';
        recalc();
    });

    renderRows();
    syncVisibility();
})();
</script>
@endsection
