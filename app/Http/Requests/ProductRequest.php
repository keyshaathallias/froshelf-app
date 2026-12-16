<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $product = $this->route('product');
        $productId = is_object($product) ? $product->id : $product;
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $existingExpired = is_object($product) ? optional($product->tanggal_expired)->format('Y-m-d') : null;
        $isKeepingExistingExpired = $isUpdate && $existingExpired !== null && $this->input('tanggal_expired') === $existingExpired;

        return [
            'kode_sku' => [
                'required',
                'string',
                Rule::unique('products', 'kode_sku')->ignore($productId),
            ],
            'nama_produk' => ['required', 'string', 'max:255'],
            'gambar' => [
                $isUpdate ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'category_id' => ['required', 'exists:categories,id'],
            'harga_normal' => ['required', 'numeric', 'min:0'],
            'harga_reseller' => ['required', 'numeric', 'min:0'],
            'stok_saat_ini' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'tanggal_expired' => array_values(array_filter([
                'required',
                'date',
                $isKeepingExistingExpired ? null : 'after_or_equal:today',
            ])),
            'lokasi_penyimpanan' => ['required', 'in:Freezer 1,Freezer 2,Gudang Kering'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_sku.required' => 'Kode SKU wajib diisi.',
            'kode_sku.string' => 'Kode SKU harus berupa teks.',
            'kode_sku.unique' => 'Kode SKU ini sudah digunakan, silakan buat yang lain.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.string' => 'Nama produk harus berupa teks.',
            'nama_produk.max' => 'Nama produk maksimal 255 karakter.',
            'gambar.required' => 'Gambar produk wajib diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'harga_normal.required' => 'Harga normal wajib diisi.',
            'harga_normal.numeric' => 'Harga normal harus berupa angka (tanpa huruf atau simbol).',
            'harga_normal.min' => 'Harga normal tidak boleh minus.',
            'harga_reseller.required' => 'Harga reseller wajib diisi.',
            'harga_reseller.numeric' => 'Harga reseller harus berupa angka (tanpa huruf atau simbol).',
            'harga_reseller.min' => 'Harga reseller tidak boleh minus.',
            'stok_saat_ini.required' => 'Stok saat ini wajib diisi.',
            'stok_saat_ini.integer' => 'Stok saat ini harus berupa angka bulat.',
            'stok_saat_ini.min' => 'Stok saat ini tidak boleh minus.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
            'stok_minimum.integer' => 'Stok minimum harus berupa angka bulat.',
            'stok_minimum.min' => 'Stok minimum tidak boleh minus.',
            'tanggal_expired.required' => 'Tanggal expired wajib diisi.',
            'tanggal_expired.date' => 'Format tanggal expired tidak valid.',
            'tanggal_expired.after_or_equal' => 'Tanggal expired tidak boleh tanggal yang sudah lewat.',
            'lokasi_penyimpanan.required' => 'Lokasi penyimpanan wajib dipilih.',
            'lokasi_penyimpanan.in' => 'Lokasi penyimpanan tidak valid.',
        ];
    }
}
