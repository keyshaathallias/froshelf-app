<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Aturan validasi input transaksi & pesanan (F-06).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kanal' => ['required', 'in:toko,wa'],
            'tipe_harga' => ['required', 'in:normal,reseller'],
            'metode_bayar' => ['required', 'in:tunai,transfer,qris'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'nama_pemesan' => ['required_if:kanal,wa', 'nullable', 'string', 'max:100'],
            'nomor_wa' => ['required_if:kanal,wa', 'nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'metode_pengiriman' => ['required_if:kanal,wa', 'nullable', 'in:ambil,gosend'],
            'alamat_pengiriman' => ['required_if:metode_pengiriman,gosend', 'nullable', 'string', 'max:500'],
            'ongkir' => ['nullable', 'integer', 'min:0'],
            'uang_dibayar' => ['required_if:metode_bayar,tunai', 'nullable', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * Pesan error validasi dalam Bahasa Indonesia yang ramah pengguna.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kanal.required' => 'Kanal penjualan wajib dipilih.',
            'kanal.in' => 'Kanal penjualan harus Toko atau WhatsApp.',
            'tipe_harga.required' => 'Tipe harga wajib dipilih.',
            'tipe_harga.in' => 'Tipe harga harus Normal atau Reseller.',
            'metode_bayar.required' => 'Metode pembayaran wajib dipilih.',
            'metode_bayar.in' => 'Metode pembayaran tidak valid.',
            'customer_id.exists' => 'Data pelanggan yang dipilih tidak ditemukan.',
            'nama_pemesan.required_if' => 'Nama pemesan wajib diisi untuk pesanan WhatsApp.',
            'nomor_wa.required_if' => 'Nomor WhatsApp wajib diisi untuk pesanan WhatsApp.',
            'nomor_wa.regex' => 'Format nomor WhatsApp tidak valid (gunakan 8–20 digit angka).',
            'metode_pengiriman.required_if' => 'Pilih metode Ambil di Toko atau Kirim GoSend.',
            'alamat_pengiriman.required_if' => 'Alamat kirim wajib diisi untuk pengiriman GoSend.',
            'ongkir.integer' => 'Ongkir harus berupa angka bulat.',
            'ongkir.min' => 'Ongkir tidak boleh bernilai negatif.',
            'uang_dibayar.required_if' => 'Isi nominal uang yang diterima untuk pembayaran tunai.',
            'uang_dibayar.integer' => 'Nominal uang dibayar harus berupa angka bulat.',
            'uang_dibayar.min' => 'Nominal uang dibayar tidak boleh negatif.',
            'items.required' => 'Tambahkan minimal satu produk ke dalam transaksi.',
            'items.min' => 'Tambahkan minimal satu produk ke dalam transaksi.',
            'items.*.product_id.required' => 'Pilih produk pada setiap baris item.',
            'items.*.product_id.exists' => 'Produk yang dipilih tidak tersedia di sistem.',
            'items.*.qty.required' => 'Jumlah beli wajib diisi pada setiap baris item.',
            'items.*.qty.integer' => 'Jumlah beli harus berupa angka bulat.',
            'items.*.qty.min' => 'Jumlah beli minimal 1 pcs.',
        ];
    }
}
