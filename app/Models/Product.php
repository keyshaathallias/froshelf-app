<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_sku',
        'nama_produk',
        'gambar',
        'category_id',
        'harga_normal',
        'harga_reseller',
        'stok_saat_ini',
        'stok_minimum',
        'tanggal_expired',
        'lokasi_penyimpanan',
    ];

    protected $casts = [
        'tanggal_expired' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function getGambarUrlAttribute(): string
    {
        $path = ltrim((string) ($this->gambar ?? ''), '/');

        if ($path === '') {
            return asset('images/storefront/hero_promo_nobg.png');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/') || str_starts_with($path, 'storage/')) {
            return asset($path);
        }

        return asset('storage/' . $path);
    }
}
