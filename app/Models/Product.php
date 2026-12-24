<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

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

    public function scopeSearch($query, ?string $term)
    {
        if (blank($term)) {
            return $query;
        }

        $keyword = trim($term);

        return $query->where(function ($q) use ($keyword) {
            $q->where('kode_sku', 'like', "%{$keyword}%")
                ->orWhere('nama_produk', 'like', "%{$keyword}%");
        });
    }

    public function scopeFilterCriteria($query, array $filters)
    {
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['lokasi_penyimpanan'])) {
            $query->where('lokasi_penyimpanan', $filters['lokasi_penyimpanan']);
        }

        if (!empty($filters['status_stok'])) {
            match ($filters['status_stok']) {
                'habis' => $query->where('stok_saat_ini', '<=', 0),
                'menipis' => $query->whereColumn('stok_saat_ini', '<=', 'stok_minimum'),
                'aman' => $query->whereColumn('stok_saat_ini', '>', 'stok_minimum'),
                default => null,
            };
        }

        if (!empty($filters['status_expired'])) {
            $today = now()->startOfDay();
            $soon = now()->copy()->addDays(7)->endOfDay();
            $soon30 = now()->copy()->addDays(30)->endOfDay();

            match ($filters['status_expired']) {
                'expired' => $query->whereDate('tanggal_expired', '<', $today),
                'segera_expired' => $query->whereBetween('tanggal_expired', [$today, $soon]),
                'dekat_30' => $query->whereNotNull('tanggal_expired')->whereDate('tanggal_expired', '<=', $soon30),
                'aman' => $query->whereDate('tanggal_expired', '>', $soon),
                default => null,
            };
        }

        return $query;
    }

    public function scopeSortDynamic($query, ?string $sort, ?string $direction)
    {
        $allowedColumns = [
            'kode_sku' => 'kode_sku',
            'nama_produk' => 'nama_produk',
            'harga_normal' => 'harga_normal',
            'harga_reseller' => 'harga_reseller',
            'stok_saat_ini' => 'stok_saat_ini',
            'tanggal_expired' => 'tanggal_expired',
            'lokasi_penyimpanan' => 'lokasi_penyimpanan',
        ];

        $column = $allowedColumns[$sort ?? ''] ?? null;
        $dir = strtolower($direction ?? 'asc') === 'desc' ? 'desc' : 'asc';

        if (!$column) {
            return $query->latest();
        }

        return $query->orderBy($column, $dir)->orderByDesc('id');
    }
}
