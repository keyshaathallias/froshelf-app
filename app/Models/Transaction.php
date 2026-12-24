<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Transaction extends Model
{
    use HasFactory;

    /** Urutan status pesanan bertahap (3 langkah). */
    public const STATUS_FLOW = ['menunggu', 'siap_diambil_dikirim', 'selesai'];

    /** Batas waktu (jam) pesanan online menunggu konfirmasi/pembayaran sebelum otomatis batal. */
    public const ORDER_TIMEOUT_HOURS = 2;

    /** Tarif pajak pertambahan nilai (PPN 11%). */
    public const TAX_RATE = 0.11;

    /** Koordinat toko Shelly Frozen (Jl. Raya Kemang Selatan No. 48, Jakarta Selatan), batas jarak & tarif GoSend. */
    public const STORE_LAT = -6.2719;
    public const STORE_LNG = 106.8147;
    public const MAX_DELIVERY_KM = 10.0;
    public const DELIVERY_RATE_PER_KM = 3000;
    public const MIN_DELIVERY_FEE = 10000;

    /** Daftar rekening bank tujuan transfer milik Shelly Frozen. */
    public const BANK_ACCOUNTS = [
        'BCA' => ['name' => 'Bank BCA', 'rekening' => '1234-5678-90', 'holder' => 'Shelly Frozen', 'color' => '#00529C'],
        'Mandiri' => ['name' => 'Bank Mandiri', 'rekening' => '1400-0123-4567-8', 'holder' => 'Shelly Frozen', 'color' => '#003D79'],
        'BRI' => ['name' => 'Bank BRI', 'rekening' => '0123-01-004567-50-1', 'holder' => 'Shelly Frozen', 'color' => '#00529C'],
        'BNI' => ['name' => 'Bank BNI', 'rekening' => '0987-6543-21', 'holder' => 'Shelly Frozen', 'color' => '#F15A23'],
    ];

    protected $fillable = [
        'nomor_transaksi', 'tanggal', 'user_id', 'customer_id', 'kanal',
        'metode_pengiriman', 'nama_pemesan', 'nomor_wa', 'alamat_pengiriman',
        'jarak_km', 'latitude', 'longitude',
        'tipe_harga', 'metode_bayar', 'bank_tujuan', 'bukti_bayar', 'snap_token', 'midtrans_status', 'ongkir', 'pajak', 'pickup_code', 'courier_info',
        'total_harga', 'uang_dibayar', 'kembalian', 'status', 'catatan',
    ];

    /**
     * Hitung jarak (km) dari lokasi toko Shelly Frozen menggunakan rumus Haversine.
     */
    public static function calculateDistanceKm(float $lat, float $lng): float
    {
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat - self::STORE_LAT);
        $dLng = deg2rad($lng - self::STORE_LNG);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad(self::STORE_LAT)) * cos(deg2rad($lat))
            * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadiusKm * $c, 2);
    }

    /**
     * Hitung ongkir GoSend otomatis dari jarak (Rp 3.000/km, minimal Rp 10.000).
     */
    public static function calculateDeliveryFee(float $distanceKm): int
    {
        return max(self::MIN_DELIVERY_FEE, (int) ceil($distanceKm) * self::DELIVERY_RATE_PER_KM);
    }

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function scopeSearch($query, ?string $term)
    {
        if (blank($term)) {
            return $query;
        }

        $keyword = trim($term);

        return $query->where(function ($q) use ($keyword) {
            $q->where('nomor_transaksi', 'like', "%{$keyword}%")
                ->orWhere('nama_pemesan', 'like', "%{$keyword}%");
        });
    }

    public function scopeFilterCriteria($query, array $filters)
    {
        if (!empty($filters['kanal'])) {
            $query->where('kanal', $filters['kanal']);
        }

        if (!empty($filters['metode_bayar'])) {
            $query->where('metode_bayar', $filters['metode_bayar']);
        }

        if (!empty($filters['tipe_harga'])) {
            $query->where('tipe_harga', $filters['tipe_harga']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['tanggal_dari'])) {
            $query->whereDate('tanggal', '>=', $filters['tanggal_dari']);
        }

        if (!empty($filters['tanggal_sampai'])) {
            $query->whereDate('tanggal', '<=', $filters['tanggal_sampai']);
        }

        return $query;
    }

    public function scopeSortDynamic($query, ?string $sort, ?string $direction)
    {
        $allowedColumns = [
            'nomor_transaksi' => 'nomor_transaksi',
            'tanggal' => 'tanggal',
            'nama_pemesan' => 'nama_pemesan',
            'kanal' => 'kanal',
            'metode_bayar' => 'metode_bayar',
            'tipe_harga' => 'tipe_harga',
            'total_harga' => 'total_harga',
            'status' => 'status',
        ];

        $column = $allowedColumns[$sort ?? ''] ?? null;
        $dir = strtolower($direction ?? 'desc') === 'asc' ? 'asc' : 'desc';

        if (!$column) {
            return $query->latest('tanggal')->latest('id');
        }

        return $query->orderBy($column, $dir)->orderByDesc('id');
    }

    /** Nomor unik per hari, contoh: FS-20261201-0001. Panggil di dalam DB::transaction. */
    public static function generateNomor(): string
    {
        $prefix = 'FS-' . now()->format('Ymd') . '-';
        $last = static::where('nomor_transaksi', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('nomor_transaksi')
            ->value('nomor_transaksi');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    /** Kode verifikasi Pick-Up unik untuk Ambil di Toko (F-12), contoh: PK-7H4K9M. */
    public static function generatePickupCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $suffix = '';
            for ($i = 0; $i < 6; $i++) {
                $suffix .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            $code = 'PK-' . $suffix;
        } while (static::where('pickup_code', $code)->exists());

        return $code;
    }

    /** Apakah transaksi ini pesanan jarak jauh (WA atau Web Pelanggan). */
    public function isRemoteOrder(): bool
    {
        return in_array($this->kanal, ['wa', 'web'], true);
    }

    public function isCancelled(): bool
    {
        return $this->status === 'dibatalkan';
    }

    public function getBuktiBayarUrlAttribute(): ?string
    {
        if (! $this->bukti_bayar) {
            return null;
        }

        return asset('storage/' . ltrim($this->bukti_bayar, '/'));
    }

    public function expiresAt(): ?Carbon
    {
        if (! $this->isRemoteOrder() || ! $this->created_at) {
            return null;
        }

        return $this->created_at->copy()->addHours(self::ORDER_TIMEOUT_HOURS);
    }

    /**
     * Batalkan pesanan secara atomik dan kembalikan stok produk yang sebelumnya terpotong.
     */
    public function cancelAndRestoreStock(?string $reason = null): bool
    {
        return DB::transaction(function () use ($reason) {
            $locked = static::with('details')->lockForUpdate()->find($this->id);

            if (! $locked || in_array($locked->status, ['dibatalkan', 'selesai'], true)) {
                return false;
            }

            foreach ($locked->details as $detail) {
                Product::whereKey($detail->product_id)->increment('stok_saat_ini', (int) $detail->qty);
            }

            $note = trim((string) ($locked->catatan ?? ''));
            if ($reason) {
                $note = $note !== '' ? "{$note} | {$reason}" : $reason;
            }

            $locked->update([
                'status' => 'dibatalkan',
                'catatan' => $note !== '' ? $note : null,
            ]);

            $this->refresh();

            return true;
        });
    }

    /**
     * Batalkan otomatis seluruh pesanan online yang masih 'menunggu' melewati batas waktu.
     */
    public static function expireStaleOrders(): int
    {
        $cutoff = now()->subHours(self::ORDER_TIMEOUT_HOURS);

        $staleOrders = static::whereIn('kanal', ['web', 'wa'])
            ->where('status', 'menunggu')
            ->where('created_at', '<=', $cutoff)
            ->get();

        $cancelled = 0;
        foreach ($staleOrders as $order) {
            if ($order->cancelAndRestoreStock('Dibatalkan otomatis: melewati batas waktu ' . self::ORDER_TIMEOUT_HOURS . ' jam.')) {
                $cancelled++;
            }
        }

        return $cancelled;
    }

    /** Status berikutnya, atau null jika sudah selesai / dibatalkan / transaksi langsung di toko. */
    public function nextStatus(): ?string
    {
        if (! $this->isRemoteOrder() || $this->isCancelled()) {
            return null;
        }

        $index = array_search($this->status, self::STATUS_FLOW, true);

        return self::STATUS_FLOW[$index + 1] ?? null;
    }

    public function kanalLabel(): string
    {
        return match ($this->kanal) {
            'wa' => 'WhatsApp',
            'web' => 'Web Pelanggan',
            default => 'Toko',
        };
    }

    public function kanalBadgeClass(): string
    {
        return match ($this->kanal) {
            'wa' => 'bg-emerald-50 text-emerald-700',
            'web' => 'bg-blue-50 text-[#2563EB]',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    public function statusLabel(?string $status = null): string
    {
        $status ??= $this->status;

        return match ($status) {
            'menunggu' => 'Menunggu Konfirmasi',
            'siap_diambil_dikirim' => $this->metode_pengiriman === 'gosend' ? 'Dikirim GoSend' : 'Siap Diambil',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => Str::ucfirst($status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'menunggu' => 'bg-amber-100 text-amber-800',
            'siap_diambil_dikirim' => 'bg-violet-100 text-violet-800',
            'selesai' => 'bg-emerald-100 text-emerald-800',
            'dibatalkan' => 'bg-rose-100 text-rose-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}