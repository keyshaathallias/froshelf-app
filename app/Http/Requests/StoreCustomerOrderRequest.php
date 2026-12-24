<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreCustomerOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi checkout mandiri pelanggan (F-12).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama_pemesan' => ['required', 'string', 'max:100'],
            'nomor_wa' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'metode_pengiriman' => ['required', 'in:ambil,gosend'],
            'alamat_pengiriman' => ['required_if:metode_pengiriman,gosend', 'nullable', 'string', 'max:500'],
            'patokan' => ['required_if:metode_pengiriman,gosend', 'nullable', 'string', 'max:180'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'metode_bayar' => ['required', 'in:tunai,transfer,qris'],
            'bank_tujuan' => ['nullable', 'in:BCA,Mandiri,BRI,BNI'],
            'catatan' => ['nullable', 'string', 'max:300'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_pemesan.required' => 'Nama pemesan wajib diisi.',
            'nomor_wa.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'nomor_wa.regex' => 'Format nomor WhatsApp tidak valid (gunakan 8–20 digit angka).',
            'metode_pengiriman.required' => 'Pilih metode Ambil di Toko atau Kirim Kurir Daring.',
            'metode_pengiriman.in' => 'Metode pengiriman tidak valid.',
            'alamat_pengiriman.required_if' => 'Alamat lengkap wajib diisi untuk pengiriman kurir daring.',
            'patokan.required_if' => 'Titik patokan alamat wajib diisi untuk memudahkan kurir.',
            'metode_bayar.required' => 'Pilih metode pembayaran.',
            'metode_bayar.in' => 'Metode pembayaran tidak valid.',
            'items.required' => 'Keranjang masih kosong. Pilih minimal satu produk.',
            'items.min' => 'Keranjang masih kosong. Pilih minimal satu produk.',
            'items.*.product_id.required' => 'Produk yang dipilih tidak valid.',
            'items.*.product_id.exists' => 'Produk yang dipilih tidak tersedia.',
            'items.*.qty.required' => 'Jumlah produk wajib diisi.',
            'items.*.qty.integer' => 'Jumlah produk harus berupa angka bulat.',
            'items.*.qty.min' => 'Jumlah beli minimal 1 pcs.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input('metode_pengiriman') === 'gosend' && $this->input('metode_bayar') === 'tunai') {
                $validator->errors()->add(
                    'metode_bayar',
                    'Pembayaran "Bayar di Toko" hanya tersedia untuk pilihan Ambil di Toko.'
                );
            }

            if (
                $this->input('metode_pengiriman') === 'gosend'
                && $this->filled('latitude')
                && $this->filled('longitude')
            ) {
                $jarak = \App\Models\Transaction::calculateDistanceKm(
                    (float) $this->input('latitude'),
                    (float) $this->input('longitude')
                );
                if ($jarak > \App\Models\Transaction::MAX_DELIVERY_KM) {
                    $validator->errors()->add(
                        'alamat_pengiriman',
                        "Jarak lokasi pengiriman ({$jarak} km) melebihi batas maksimal pengiriman kurir (" . \App\Models\Transaction::MAX_DELIVERY_KM . ' km). Silakan pilih Ambil di Toko.'
                    );
                }
            }
        });
    }
}
