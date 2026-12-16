<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Transaction extends Model
{
    use HasFactory;

    /** Urutan status pesanan bertahap. */
    public const STATUS_FLOW = ['menunggu', 'diproses', 'siap_diambil_dikirim', 'selesai'];

    protected $fillable = [
        'nomor_transaksi', 'tanggal', 'user_id', 'customer_id', 'kanal',
        'metode_pengiriman', 'nama_pemesan', 'nomor_wa', 'alamat_pengiriman',
        'tipe_harga', 'metode_bayar', 'ongkir', 'pickup_code', 'courier_info',
        'total_harga', 'uang_dibayar', 'kembalian', 'status', 'catatan',
    ];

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

    /** Status berikutnya, atau null jika sudah selesai / transaksi langsung di toko. */
    public function nextStatus(): ?string
    {
        if (! $this->isRemoteOrder()) {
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
            'wa' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'web' => 'bg-blue-50 text-[#2563EB] border-blue-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    public function statusLabel(?string $status = null): string
    {
        $status ??= $this->status;

        return match ($status) {
            'menunggu' => 'Menunggu',
            'diproses' => 'Diproses',
            'siap_diambil_dikirim' => $this->metode_pengiriman === 'gosend' ? 'Dikirim' : 'Siap Diambil',
            'selesai' => 'Selesai',
            default => Str::ucfirst($status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'menunggu' => 'bg-amber-100 text-amber-800',
            'diproses' => 'bg-sky-100 text-sky-800',
            'siap_diambil_dikirim' => 'bg-violet-100 text-violet-800',
            'selesai' => 'bg-emerald-100 text-emerald-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}