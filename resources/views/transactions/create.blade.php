@extends('layouts.app')

@section('title', 'Catat Transaksi Baru')
@section('page_title', 'Kasir & Transaksi')

@section('content')
    {{-- 1. Back Link & Page Header --}}
    <div class="space-y-1">
        <a href="{{ route('transactions.index') }}"
           class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#64748B] hover:text-[#2563EB] transition-colors">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Transaksi</span>
        </a>
        <h1 class="text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
            Catat Transaksi Baru
        </h1>
    </div>

    @if ($errors->any())
        <div class="rounded-[16px] border border-[#BA1A1A]/30 bg-[#FFDAD6] px-4 py-3 text-[13px] text-[#93000A]" role="alert">
            <p class="mb-1 font-semibold">Transaksi belum tersimpan. Periksa hal berikut:</p>
            <ul class="list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('transactions.store') }}" id="trx-form"
          class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf

        {{-- Hidden synced inputs --}}
        <input type="hidden" id="kanal" name="kanal" value="{{ old('kanal', 'toko') }}">
        <input type="hidden" id="tipe_harga" name="tipe_harga" value="{{ old('tipe_harga', 'normal') }}">
        <input type="hidden" id="customer_id" name="customer_id" value="{{ old('customer_id') }}">
        <input type="hidden" id="metode_pengiriman" name="metode_pengiriman" value="{{ old('metode_pengiriman', 'ambil') }}">
        <input type="hidden" id="metode_bayar" name="metode_bayar" value="{{ old('metode_bayar', 'tunai') }}">
        <input type="hidden" id="transfer_bank" value="Bank BCA (1234-5678-90)">
        <input type="hidden" id="transfer_status" value="Sudah Ditransfer">

        {{-- LEFT COLUMN (8 cols): Card 1 + Card 2 --}}
        <div class="lg:col-span-8 space-y-6">
            {{-- Card 1: Informasi Pesanan --}}
            <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
                <h2 class="text-[16px] font-bold text-[#0F172A]">
                    <span class="text-[#2563EB] mr-1.5">1.</span>Informasi Pesanan
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Kanal Penjualan Segmented Toggle --}}
                    <div>
                        <span class="block mb-1.5 text-[12px] font-semibold text-[#475569]">Kanal Penjualan</span>
                        <div class="grid grid-cols-2 rounded-[12px] bg-[#F1F5F9] p-1 border border-[#E2E8F0]" role="group" aria-label="Kanal Penjualan">
                            <button type="button" data-kanal-btn="toko"
                                    class="py-2 px-3 rounded-[9px] text-[13px] font-semibold transition-colors">
                                Langsung di Toko
                            </button>
                            <button type="button" data-kanal-btn="wa"
                                    class="py-2 px-3 rounded-[9px] text-[13px] font-semibold transition-colors">
                                Pesanan WhatsApp
                            </button>
                        </div>
                    </div>

                    {{-- Tipe Harga Segmented Toggle --}}
                    <div>
                        <span class="block mb-1.5 text-[12px] font-semibold text-[#475569]">Tipe Harga</span>
                        <div class="grid grid-cols-2 rounded-[12px] bg-[#F1F5F9] p-1 border border-[#E2E8F0]" role="group" aria-label="Tipe Harga">
                            <button type="button" data-harga-btn="normal"
                                    class="py-2 px-3 rounded-[9px] text-[13px] font-semibold transition-colors">
                                Harga Normal
                            </button>
                            <button type="button" data-harga-btn="reseller"
                                    class="py-2 px-3 rounded-[9px] text-[13px] font-semibold transition-colors">
                                Harga Reseller
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Pelanggan Terdaftar (Opsional) — Custom Dropdown --}}
                <div class="relative" data-custom-dropdown="customer">
                    <span class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                        Pelanggan Terdaftar <span class="font-normal text-[#64748B]">(Opsional)</span>
                    </span>
                    <button type="button"
                            id="customer-dropdown-trigger"
                            aria-haspopup="listbox"
                            aria-expanded="false"
                            class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-left text-sm text-[#0F172A] flex items-center justify-between gap-3 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 transition-colors">
                        <span id="customer-dropdown-label" class="truncate">Pembeli umum (tanpa profil)</span>
                        <span class="material-symbols-outlined text-[18px] text-[#64748B] shrink-0" aria-hidden="true">expand_more</span>
                    </button>

                    <div id="customer-dropdown-menu"
                         role="listbox"
                         class="hidden absolute z-30 mt-1.5 w-full rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg max-h-64 overflow-y-auto">
                        <button type="button"
                                role="option"
                                data-customer-option=""
                                data-label="Pembeli umum (tanpa profil)"
                                class="w-full text-left rounded-lg px-3 py-2.5 text-sm transition-colors hover:bg-[#EFF6FF] hover:text-[#2563EB]">
                            Pembeli umum (tanpa profil)
                        </button>
                        @foreach ($customers as $c)
                            @php
                                $custLabel = $c->nama_pelanggan . ' — ' . ($c->tipe_pelanggan === 'reseller' ? 'Reseller' : 'Umum') . ($c->nomor_whatsapp ? ' (' . $c->nomor_whatsapp . ')' : '');
                            @endphp
                            <button type="button"
                                    role="option"
                                    data-customer-option="{{ $c->id }}"
                                    data-label="{{ $custLabel }}"
                                    class="w-full text-left rounded-lg px-3 py-2.5 text-sm transition-colors hover:bg-[#EFF6FF] hover:text-[#2563EB]">
                                {{ $custLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Detail Pengiriman WhatsApp --}}
                <div id="wa-fields" class="hidden pt-4 border-t border-[#E2E8F0] space-y-4">
                    <h3 class="text-[14px] font-bold text-[#0F172A]">Detail Pengiriman WhatsApp</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="nama_pemesan" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">Nama Pemesan</label>
                            <input id="nama_pemesan" name="nama_pemesan" type="text" value="{{ old('nama_pemesan') }}"
                                   placeholder="Contoh: Ibu Siti"
                                   class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                        </div>
                        <div>
                            <label for="nomor_wa" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">Nomor WhatsApp</label>
                            <input id="nomor_wa" name="nomor_wa" type="text" inputmode="tel" value="{{ old('nomor_wa') }}"
                                   placeholder="0812-3456-7890"
                                   class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] tabular-nums focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <span class="block mb-1.5 text-[12px] font-semibold text-[#475569]">Metode Pengiriman</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <button type="button" data-kirim-btn="ambil"
                                    class="flex items-start gap-3 p-3.5 rounded-xl border text-left transition-colors">
                                <span class="mt-0.5 h-4 w-4 rounded-full border-2 flex items-center justify-center shrink-0" data-kirim-dot="ambil"></span>
                                <div>
                                    <span class="block text-[13px] font-semibold text-[#0F172A]">Ambil di Toko</span>
                                    <span class="block text-[12px] text-[#64748B]">Tanpa ongkos kirim</span>
                                </div>
                            </button>

                            <button type="button" data-kirim-btn="gosend"
                                    class="flex items-start gap-3 p-3.5 rounded-xl border text-left transition-colors">
                                <span class="mt-0.5 h-4 w-4 rounded-full border-2 flex items-center justify-center shrink-0" data-kirim-dot="gosend"></span>
                                <div>
                                    <span class="block text-[13px] font-semibold text-[#0F172A]">Kirim GoSend / Kurir Online</span>
                                    <span class="block text-[12px] text-[#64748B]">Isi alamat &amp; ongkir</span>
                                </div>
                            </button>
                        </div>
                    </div>

                    <div id="gosend-wrap" class="hidden grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2">
                            <label for="alamat_pengiriman" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">Alamat Pengiriman &amp; Patokan</label>
                            <input id="alamat_pengiriman" name="alamat_pengiriman" type="text" value="{{ old('alamat_pengiriman') }}"
                                   placeholder="Jl. Melati No. 14, Sukamaju"
                                   class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                        </div>
                        <div>
                            <label for="ongkir" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">Ongkir (Rp)</label>
                            <input id="ongkir" name="ongkir" type="number" min="0" value="{{ old('ongkir', 0) }}"
                                   class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] tabular-nums focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                        </div>
                    </div>
                </div>
            </section>

            {{-- Card 2: Produk Belanja --}}
            <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-[16px] font-bold text-[#0F172A]">
                        <span class="text-[#2563EB] mr-1.5">2.</span>Produk Belanja
                    </h2>
                    <span id="cart-count-badge" class="text-[12px] font-semibold text-[#475569] tabular-nums">0 produk · 0 item</span>
                </div>

                {{-- Custom Product Search & Barcode Scanner Combobox --}}
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    <div class="relative flex-1" data-custom-dropdown="product">
                        <div class="relative flex items-center h-12 rounded-xl border-[1.5px] border-[#CBD5E1] bg-white focus-within:border-[#2563EB] focus-within:ring-2 focus-within:ring-[#2563EB]/20 transition-colors">
                            <span class="material-symbols-outlined text-[18px] text-[#64748B] ml-3.5 pointer-events-none" aria-hidden="true">search</span>
                            <input type="text"
                                   id="product-search-input"
                                   autocomplete="off"
                                   placeholder="Cari produk atau scan SKU..."
                                   class="h-full w-full border-0 bg-transparent px-2.5 text-sm text-[#0F172A] placeholder:text-[#64748B] focus:ring-0">
                            <button type="button"
                                    id="barcode-focus-btn"
                                    title="Scan Barcode / SKU (tekan Enter)"
                                    aria-label="Scan Barcode SKU"
                                    class="p-1.5 text-[#64748B] hover:text-[#2563EB] transition-colors shrink-0">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5V5.625A1.875 1.875 0 0 1 5.625 3.75H7.5M16.5 3.75h1.875A1.875 1.875 0 0 1 20.25 5.625V7.5M20.25 16.5v1.875a1.875 1.875 0 0 1-1.875 1.875H16.5M7.5 20.25H5.625A1.875 1.875 0 0 1 3.75 18.375V16.5" />
                                    <path stroke-linecap="round" d="M7.5 8.5v7M10.5 8.5v7M13.5 8.5v7M16.5 8.5v7" />
                                </svg>
                            </button>
                            <button type="button"
                                    id="product-dropdown-toggle"
                                    aria-label="Buka daftar produk"
                                    class="pr-3 pl-1 text-[#64748B] hover:text-[#0F172A] shrink-0">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">expand_more</span>
                            </button>
                        </div>

                        <div id="product-dropdown-menu"
                             role="listbox"
                             class="hidden absolute z-30 mt-1.5 w-full rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg max-h-64 overflow-y-auto">
                            @foreach ($productMap as $pid => $p)
                                <button type="button"
                                        role="option"
                                        data-product-option="{{ $pid }}"
                                        data-search="{{ strtolower($p['sku'] . ' ' . $p['nama_produk']) }}"
                                        class="w-full text-left rounded-lg px-3 py-2.5 text-sm flex items-center justify-between gap-3 transition-colors hover:bg-[#EFF6FF] hover:text-[#2563EB]">
                                    <span class="truncate font-medium">{{ $p['sku'] }} — {{ $p['nama_produk'] }}</span>
                                    <span class="text-xs text-[#64748B] tabular-nums shrink-0">Stok {{ $p['stok'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <button type="button" id="add-picked-btn"
                            class="h-12 inline-flex items-center justify-center gap-1.5 px-5 rounded-xl bg-[#EFF6FF] text-[#2563EB] hover:bg-[#DBEAFE] text-[13px] font-semibold transition-colors shrink-0">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                        <span>Tambah</span>
                    </button>
                </div>

                {{-- Item Rows Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E2E8F0]">
                                <th scope="col" class="pb-3 pr-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Produk</th>
                                <th scope="col" class="pb-3 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Harga</th>
                                <th scope="col" class="pb-3 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider text-center">Jumlah</th>
                                <th scope="col" class="pb-3 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider text-right">Subtotal</th>
                                <th scope="col" class="pb-3 pl-2"></th>
                            </tr>
                        </thead>
                        <tbody id="item-rows" class="divide-y divide-[#F1F5F9]"></tbody>
                    </table>
                </div>

                {{-- Catatan Tambahan (Opsional) --}}
                <div class="pt-2 border-t border-[#E2E8F0]">
                    <label for="catatan" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                        Catatan Tambahan <span class="font-normal text-[#64748B]">(Opsional)</span>
                    </label>
                    <input id="catatan" name="catatan" type="text" value="{{ old('catatan') }}"
                           placeholder="Mis. pisah kantong, minta es batu tambahan..."
                           class="h-12 w-full rounded-xl border border-[#E2E8F0] bg-[#F7F8FC] px-3.5 text-[13px] text-[#0F172A] placeholder:text-[#64748B] focus:border-[#2563EB] focus:bg-white focus:outline-none">
                </div>
            </section>
        </div>

        {{-- RIGHT COLUMN (4 cols): Card 3 Sticky Ringkasan Pembayaran --}}
        <aside class="lg:col-span-4 lg:sticky lg:top-[88px] rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <h2 class="text-[16px] font-bold text-[#0F172A]">
                <span class="text-[#2563EB] mr-1.5">3.</span>Ringkasan Pembayaran
            </h2>

            <dl class="space-y-2.5 text-[13px]">
                <div class="flex items-center justify-between text-[#475569]">
                    <dt id="subtotal-label">Subtotal Produk (0 item)</dt>
                    <dd id="subtotal-text" class="font-semibold text-[#0F172A] tabular-nums">Rp 0</dd>
                </div>
                <div id="summary-ongkir-row" class="hidden flex items-center justify-between text-[#475569]">
                    <dt>Ongkir</dt>
                    <dd id="ongkir-text" class="font-semibold text-[#0F172A] tabular-nums">Rp 0</dd>
                </div>
                <div class="pt-3 border-t border-[#E2E8F0] flex items-baseline justify-between gap-2">
                    <dt class="text-[14px] font-semibold text-[#0F172A]">Total Tagihan</dt>
                    <dd id="total-text" class="text-[24px] font-bold text-[#0F172A] tabular-nums">Rp 0</dd>
                </div>
            </dl>

            {{-- Metode Pembayaran Cards --}}
            <div>
                <span class="block mb-2 text-[12px] font-semibold text-[#475569]">Metode Pembayaran</span>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" data-bayar-btn="tunai"
                            class="flex flex-col items-center justify-center gap-1 py-3 px-2 rounded-xl border text-[12px] font-semibold transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">payments</span>
                        <span>Tunai</span>
                    </button>
                    <button type="button" data-bayar-btn="transfer"
                            class="flex flex-col items-center justify-center gap-1 py-3 px-2 rounded-xl border text-[12px] font-semibold transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">account_balance</span>
                        <span>Transfer</span>
                    </button>
                    <button type="button" data-bayar-btn="qris"
                            class="flex flex-col items-center justify-center gap-1 py-3 px-2 rounded-xl border text-[12px] font-semibold transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">qr_code_2</span>
                        <span>QRIS</span>
                    </button>
                </div>
            </div>

            {{-- Tunai: Uang Dibayar + Kembalian --}}
            <div id="tunai-wrap" class="space-y-2.5 pt-1">
                <div>
                    <label for="uang_dibayar" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">Uang Diterima (Rp)</label>
                    <input id="uang_dibayar" name="uang_dibayar" type="number" min="0" value="{{ old('uang_dibayar') }}"
                           placeholder="Masukkan nominal uang diterima"
                           class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] tabular-nums focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                </div>
                <div class="flex items-center justify-between rounded-xl bg-[#F7F8FC] border border-[#E2E8F0] px-3.5 py-2.5 text-[13px]">
                    <span class="text-[#475569] font-medium">Kembalian</span>
                    <span id="kembalian-text" class="font-bold text-[#059669] tabular-nums">Rp 0</span>
                </div>
            </div>

            {{-- Transfer: Pilih Bank Tujuan (Custom Dropdown) + Status Pembayaran --}}
            <div id="transfer-wrap" class="hidden space-y-4">
                <div class="relative" data-custom-dropdown="bank">
                    <span class="block mb-1.5 text-[12px] font-semibold text-[#475569]">Pilih Bank Tujuan</span>
                    <button type="button"
                            id="bank-dropdown-trigger"
                            aria-haspopup="listbox"
                            aria-expanded="false"
                            class="h-14 w-full rounded-xl border-[1.5px] border-[#2563EB] bg-white px-3.5 flex items-center justify-between gap-3 text-left focus:outline-none focus:ring-2 focus:ring-[#2563EB]/20">
                        <div class="flex items-center gap-3 min-w-0">
                            <span id="bank-selected-badge" class="px-2.5 py-1 rounded-full text-[11px] font-bold text-white shrink-0" style="background-color: #00529C;">BCA</span>
                            <div class="min-w-0">
                                <p id="bank-selected-name" class="text-[13px] font-bold text-[#0F172A] truncate">Bank BCA</p>
                                <p id="bank-selected-rek" class="text-[11px] text-[#64748B] tabular-nums truncate">1234-5678-90 · Frozen Shelly</p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-[18px] text-[#2563EB] shrink-0" aria-hidden="true">expand_more</span>
                    </button>

                    <div id="bank-dropdown-menu"
                         role="listbox"
                         class="hidden absolute z-30 mt-1.5 w-full rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg space-y-1">
                        @php
                            $banks = [
                                ['code' => 'BCA', 'name' => 'Bank BCA', 'rek' => '1234-5678-90 · Frozen Shelly', 'bg' => '#00529C', 'accent' => ''],
                                ['code' => 'MANDIRI', 'name' => 'Bank Mandiri', 'rek' => '1350-0098-7654 · Frozen Shelly', 'bg' => '#003D79', 'accent' => 'border-b-2 border-[#F59E0B]'],
                                ['code' => 'BRI', 'name' => 'Bank BRI', 'rek' => '0123-01-004567-50-2 · Frozen Shelly', 'bg' => '#00529C', 'accent' => ''],
                                ['code' => 'BNI', 'name' => 'Bank BNI', 'rek' => '0887-6543-21 · Frozen Shelly', 'bg' => '#F15A23', 'accent' => ''],
                            ];
                        @endphp
                        @foreach ($banks as $b)
                            <button type="button"
                                    role="option"
                                    data-bank-option="{{ $b['name'] }} ({{ explode(' · ', $b['rek'])[0] }})"
                                    data-code="{{ $b['code'] }}"
                                    data-name="{{ $b['name'] }}"
                                    data-rek="{{ $b['rek'] }}"
                                    data-bg="{{ $b['bg'] }}"
                                    data-accent="{{ $b['accent'] }}"
                                    class="w-full rounded-lg px-3 py-2.5 text-left flex items-center justify-between gap-3 transition-colors hover:bg-[#EFF6FF] hover:text-[#2563EB]">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold text-white shrink-0 {{ $b['accent'] }}" style="background-color: {{ $b['bg'] }};">{{ $b['code'] }}</span>
                                <div class="min-w-0 flex-1 text-right">
                                    <span class="block text-[13px] font-bold text-[#0F172A]">{{ $b['name'] }}</span>
                                    <span class="block text-[11px] text-[#64748B] tabular-nums">{{ $b['rek'] }}</span>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <span class="block mb-1.5 text-[12px] font-semibold text-[#475569]">Status Pembayaran</span>
                    <div class="grid grid-cols-2 rounded-xl bg-[#F1F5F9] p-1 border border-[#E2E8F0]">
                        <button type="button" data-tf-status-btn="Sudah Ditransfer"
                                class="py-2 px-3 rounded-[9px] text-[12px] font-semibold transition-colors">
                            Sudah Ditransfer
                        </button>
                        <button type="button" data-tf-status-btn="Belum Bayar"
                                class="py-2 px-3 rounded-[9px] text-[12px] font-semibold transition-colors">
                            Belum Bayar
                        </button>
                    </div>
                </div>
            </div>

            {{-- QRIS Info --}}
            <div id="qris-wrap" class="hidden rounded-xl bg-[#F7F8FC] border border-[#E2E8F0] p-3.5 text-[12px] text-[#475569]">
                Tunjukkan QRIS toko Frozen Shelly di meja kasir atau kirim gambar QRIS ke pelanggan WhatsApp.
            </div>

            <button type="submit"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[14px] font-semibold transition-colors shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
                Simpan Transaksi &amp; Potong Stok
            </button>
        </aside>
    </form>

    <script>
    (() => {
        const products = @json($productMap);
        const customers = @json($customerMap);
        let selectedProductId = '';
        let items = Object.values(@json(old('items', []))).filter((r) => r && r.product_id);
        if (!items.length) {
            const firstId = Object.keys(products)[0] || '';
            items = firstId ? [{ product_id: firstId, qty: 1 }] : [];
        }

        const $ = (id) => document.getElementById(id);
        const rp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        const unitPrice = (pid) => products[pid] ? products[pid][$('tipe_harga').value] : 0;

        function closeAllDropdowns() {
            document.querySelectorAll('#customer-dropdown-menu, #product-dropdown-menu, #bank-dropdown-menu').forEach((el) => {
                el.classList.add('hidden');
            });
        }

        function addOrIncrementProduct(pid) {
            if (!pid || !products[pid]) return;
            const existing = items.find((r) => String(r.product_id) === String(pid));
            if (existing) {
                existing.qty = Math.min(products[pid].stok, (parseInt(existing.qty, 10) || 1) + 1);
            } else {
                items.push({ product_id: pid, qty: 1 });
            }
            $('product-search-input').value = '';
            selectedProductId = '';
            closeAllDropdowns();
            renderRows();
        }

        function recalc() {
            const isWa = $('kanal').value === 'wa';
            const isGosend = isWa && $('metode_pengiriman').value === 'gosend';
            const ongkir = isGosend ? (parseInt($('ongkir').value, 10) || 0) : 0;

            let subtotal = 0;
            let totalQty = 0;
            items.forEach((row) => {
                const qty = Math.max(1, parseInt(row.qty, 10) || 1);
                totalQty += qty;
                subtotal += unitPrice(row.product_id) * qty;
            });

            const total = subtotal + ongkir;
            $('cart-count-badge').textContent = `${items.length} produk · ${totalQty} item`;
            $('subtotal-label').textContent = `Subtotal Produk (${totalQty} item)`;
            $('subtotal-text').textContent = rp(subtotal);
            $('ongkir-text').textContent = rp(ongkir);
            $('summary-ongkir-row').classList.toggle('hidden', !isGosend);
            $('total-text').textContent = rp(total);

            const paid = parseInt($('uang_dibayar').value, 10) || 0;
            $('kembalian-text').textContent = $('metode_bayar').value === 'tunai' ? rp(Math.max(paid - total, 0)) : rp(0);

            document.querySelectorAll('[data-row-price]').forEach((el) => {
                const idx = el.getAttribute('data-row-price');
                el.textContent = rp(unitPrice(items[idx]?.product_id));
            });
            document.querySelectorAll('[data-row-subtotal]').forEach((el) => {
                const idx = el.getAttribute('data-row-subtotal');
                const row = items[idx];
                el.textContent = row ? rp(unitPrice(row.product_id) * (parseInt(row.qty, 10) || 1)) : rp(0);
            });
        }

        function renderRows() {
            const tbody = $('item-rows');
            tbody.innerHTML = '';

            if (!items.length) {
                tbody.innerHTML = `<tr><td colspan="5" class="py-8 text-center text-[13px] text-[#64748B]">Belum ada produk dipilih. Cari produk atau scan SKU di atas.</td></tr>`;
                recalc();
                return;
            }

            items.forEach((row, i) => {
                const p = products[row.product_id];
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="py-3.5 pr-3 align-middle">
                        <input type="hidden" name="items[${i}][product_id]" value="${row.product_id}">
                        <span class="block text-[14px] font-semibold text-[#0F172A]">${p ? p.nama_produk : 'Produk'}</span>
                        <span class="block text-[12px] text-[#64748B]">${p ? `${p.lokasi} · Stok ${p.stok}` : ''}</span>
                    </td>
                    <td class="py-3.5 px-3 align-middle text-[13px] text-[#475569] tabular-nums whitespace-nowrap" data-row-price="${i}"></td>
                    <td class="py-3.5 px-3 align-middle text-center">
                        <div class="inline-flex items-center justify-between h-10 w-28 rounded-xl border border-slate-200 bg-white px-2">
                            <button type="button" data-step="-1" data-i="${i}" class="w-7 h-7 flex items-center justify-center rounded-lg text-[#475569] hover:bg-[#F1F5F9] hover:text-[#0F172A] font-semibold">−</button>
                            <input type="number" min="1" max="${p ? p.stok : 999}" name="items[${i}][qty]" value="${row.qty}" data-qty="${i}"
                                   class="w-8 border-0 bg-transparent p-0 text-center text-[13px] font-semibold text-[#0F172A] tabular-nums focus:ring-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                            <button type="button" data-step="1" data-i="${i}" class="w-7 h-7 flex items-center justify-center rounded-lg text-[#475569] hover:bg-[#F1F5F9] hover:text-[#0F172A] font-semibold">+</button>
                        </div>
                    </td>
                    <td class="py-3.5 px-3 align-middle text-right text-[14px] font-semibold text-[#0F172A] tabular-nums whitespace-nowrap" data-row-subtotal="${i}"></td>
                    <td class="py-3.5 pl-2 align-middle text-right">
                        <button type="button" data-remove="${i}" aria-label="Hapus item"
                                class="w-8 h-8 rounded-[8px] inline-flex items-center justify-center text-[#64748B] hover:text-[#BA1A1A] hover:bg-[#FFDAD6]/40 transition-colors">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });

            recalc();
        }

        function syncUI() {
            const kanal = $('kanal').value;
            const harga = $('tipe_harga').value;
            const kirim = $('metode_pengiriman').value;
            const bayar = $('metode_bayar').value;
            const tfStatus = $('transfer_status').value;

            document.querySelectorAll('[data-kanal-btn]').forEach((btn) => {
                const active = btn.getAttribute('data-kanal-btn') === kanal;
                btn.classList.toggle('bg-[#2563EB]', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('shadow-xs', active);
                btn.classList.toggle('text-[#475569]', !active);
            });

            document.querySelectorAll('[data-harga-btn]').forEach((btn) => {
                const active = btn.getAttribute('data-harga-btn') === harga;
                btn.classList.toggle('bg-[#2563EB]', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('shadow-xs', active);
                btn.classList.toggle('text-[#475569]', !active);
            });

            document.querySelectorAll('[data-kirim-btn]').forEach((btn) => {
                const key = btn.getAttribute('data-kirim-btn');
                const active = key === kirim;
                btn.classList.toggle('border-[#2563EB]', active);
                btn.classList.toggle('bg-[#EFF6FF]', active);
                btn.classList.toggle('border-[#E2E8F0]', !active);
                btn.classList.toggle('bg-white', !active);
                const dot = document.querySelector(`[data-kirim-dot="${key}"]`);
                if (dot) {
                    dot.classList.toggle('border-[#2563EB]', active);
                    dot.classList.toggle('border-[#CBD5E1]', !active);
                    dot.innerHTML = active ? '<span class="h-2 w-2 rounded-full bg-[#2563EB]"></span>' : '';
                }
            });

            document.querySelectorAll('[data-bayar-btn]').forEach((btn) => {
                const active = btn.getAttribute('data-bayar-btn') === bayar;
                btn.classList.toggle('bg-[#2563EB]', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('border-[#2563EB]', active);
                btn.classList.toggle('bg-white', !active);
                btn.classList.toggle('text-[#475569]', !active);
                btn.classList.toggle('border-[#E2E8F0]', !active);
            });

            document.querySelectorAll('[data-tf-status-btn]').forEach((btn) => {
                const active = btn.getAttribute('data-tf-status-btn') === tfStatus;
                btn.classList.toggle('bg-[#2563EB]', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('shadow-xs', active);
                btn.classList.toggle('text-[#475569]', !active);
            });

            const isWa = kanal === 'wa';
            const isGosend = isWa && kirim === 'gosend';
            $('wa-fields').classList.toggle('hidden', !isWa);
            $('gosend-wrap').classList.toggle('hidden', !isGosend);
            $('tunai-wrap').classList.toggle('hidden', bayar !== 'tunai');
            $('transfer-wrap').classList.toggle('hidden', bayar !== 'transfer');
            $('qris-wrap').classList.toggle('hidden', bayar !== 'qris');

            recalc();
        }

        // Custom Customer Dropdown
        const custTrigger = $('customer-dropdown-trigger');
        const custMenu = $('customer-dropdown-menu');
        custTrigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !custMenu.classList.contains('hidden');
            closeAllDropdowns();
            custMenu.classList.toggle('hidden', isOpen);
        });

        document.querySelectorAll('[data-customer-option]').forEach((opt) => {
            opt.addEventListener('click', () => {
                const val = opt.getAttribute('data-customer-option');
                $('customer_id').value = val;
                $('customer-dropdown-label').textContent = opt.getAttribute('data-label');
                document.querySelectorAll('[data-customer-option]').forEach((o) => {
                    const active = o.getAttribute('data-customer-option') === val;
                    o.classList.toggle('bg-[#EFF6FF]', active);
                    o.classList.toggle('text-[#2563EB]', active);
                    o.classList.toggle('font-medium', active);
                });
                closeAllDropdowns();

                const c = customers[val];
                if (c) {
                    $('tipe_harga').value = c.tipe === 'reseller' ? 'reseller' : 'normal';
                    if (!$('nama_pemesan').value) $('nama_pemesan').value = c.nama || '';
                    if (!$('nomor_wa').value) $('nomor_wa').value = c.wa || '';
                    if (!$('alamat_pengiriman').value) $('alamat_pengiriman').value = c.alamat || '';
                    syncUI();
                }
            });
        });

        // Custom Bank Dropdown
        const bankTrigger = $('bank-dropdown-trigger');
        const bankMenu = $('bank-dropdown-menu');
        bankTrigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !bankMenu.classList.contains('hidden');
            closeAllDropdowns();
            bankMenu.classList.toggle('hidden', isOpen);
        });

        document.querySelectorAll('[data-bank-option]').forEach((opt) => {
            opt.addEventListener('click', () => {
                $('transfer_bank').value = opt.getAttribute('data-bank-option');
                const badge = $('bank-selected-badge');
                badge.textContent = opt.getAttribute('data-code');
                badge.style.backgroundColor = opt.getAttribute('data-bg');
                $('bank-selected-name').textContent = opt.getAttribute('data-name');
                $('bank-selected-rek').textContent = opt.getAttribute('data-rek');
                closeAllDropdowns();
            });
        });

        // Custom Product Search & Barcode Scanner
        const prodInput = $('product-search-input');
        const prodMenu = $('product-dropdown-menu');
        const filterProducts = () => {
            const q = prodInput.value.trim().toLowerCase();
            let firstMatch = '';
            document.querySelectorAll('[data-product-option]').forEach((opt) => {
                const hay = opt.getAttribute('data-search') || '';
                const matched = !q || hay.includes(q);
                opt.classList.toggle('hidden', !matched);
                if (matched && !firstMatch) {
                    firstMatch = opt.getAttribute('data-product-option');
                }
            });
            selectedProductId = firstMatch;
        };

        prodInput?.addEventListener('focus', () => {
            closeAllDropdowns();
            filterProducts();
            prodMenu.classList.remove('hidden');
        });
        prodInput?.addEventListener('input', () => {
            filterProducts();
            prodMenu.classList.remove('hidden');
        });
        prodInput?.addEventListener('keydown', (e) => {
            if (e.key !== 'Enter') return;
            e.preventDefault();
            const q = prodInput.value.trim().toLowerCase();
            if (!q) return;
            const exact = Object.entries(products).find(([, p]) => p.sku.toLowerCase() === q);
            addOrIncrementProduct(exact ? exact[0] : selectedProductId);
        });

        $('barcode-focus-btn')?.addEventListener('click', () => {
            prodInput.focus();
            prodInput.select();
            filterProducts();
            prodMenu.classList.remove('hidden');
        });

        $('product-dropdown-toggle')?.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !prodMenu.classList.contains('hidden');
            closeAllDropdowns();
            if (!isOpen) {
                filterProducts();
                prodMenu.classList.remove('hidden');
            }
        });

        document.querySelectorAll('[data-product-option]').forEach((opt) => {
            opt.addEventListener('click', () => {
                addOrIncrementProduct(opt.getAttribute('data-product-option'));
            });
        });

        $('add-picked-btn').addEventListener('click', () => {
            if (selectedProductId) {
                addOrIncrementProduct(selectedProductId);
            } else {
                prodInput.focus();
                prodMenu.classList.remove('hidden');
            }
        });

        // Segmented & card toggles
        document.querySelectorAll('[data-kanal-btn]').forEach((btn) => {
            btn.addEventListener('click', () => {
                $('kanal').value = btn.getAttribute('data-kanal-btn');
                syncUI();
            });
        });
        document.querySelectorAll('[data-harga-btn]').forEach((btn) => {
            btn.addEventListener('click', () => {
                $('tipe_harga').value = btn.getAttribute('data-harga-btn');
                syncUI();
            });
        });
        document.querySelectorAll('[data-kirim-btn]').forEach((btn) => {
            btn.addEventListener('click', () => {
                $('metode_pengiriman').value = btn.getAttribute('data-kirim-btn');
                syncUI();
            });
        });
        document.querySelectorAll('[data-bayar-btn]').forEach((btn) => {
            btn.addEventListener('click', () => {
                $('metode_bayar').value = btn.getAttribute('data-bayar-btn');
                syncUI();
            });
        });
        document.querySelectorAll('[data-tf-status-btn]').forEach((btn) => {
            btn.addEventListener('click', () => {
                $('transfer_status').value = btn.getAttribute('data-tf-status-btn');
                syncUI();
            });
        });

        // Table stepper & delete
        $('item-rows').addEventListener('click', (e) => {
            const stepBtn = e.target.closest('[data-step]');
            if (stepBtn) {
                const idx = parseInt(stepBtn.getAttribute('data-i'), 10);
                const delta = parseInt(stepBtn.getAttribute('data-step'), 10);
                if (items[idx]) {
                    const max = products[items[idx].product_id]?.stok || 999;
                    items[idx].qty = Math.max(1, Math.min(max, (parseInt(items[idx].qty, 10) || 1) + delta));
                    renderRows();
                }
                return;
            }
            const removeBtn = e.target.closest('[data-remove]');
            if (removeBtn) {
                const idx = parseInt(removeBtn.getAttribute('data-remove'), 10);
                items.splice(idx, 1);
                renderRows();
            }
        });

        $('item-rows').addEventListener('input', (e) => {
            const idx = e.target.getAttribute('data-qty');
            if (idx === null) return;
            items[idx].qty = Math.max(1, parseInt(e.target.value, 10) || 1);
            recalc();
        });

        ['ongkir', 'uang_dibayar'].forEach((id) => $(id).addEventListener('input', recalc));

        // Append Transfer bank & status note cleanly on submit
        $('trx-form').addEventListener('submit', () => {
            if ($('metode_bayar').value === 'transfer') {
                const info = `Transfer: ${$('transfer_bank').value} (${$('transfer_status').value})`;
                const current = $('catatan').value.trim();
                if (!current.includes('Transfer:')) {
                    $('catatan').value = current ? `${current} | ${info}` : info;
                }
            }
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('[data-custom-dropdown]')) {
                closeAllDropdowns();
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeAllDropdowns();
        });

        renderRows();
        syncUI();
    })();
    </script>
@endsection
