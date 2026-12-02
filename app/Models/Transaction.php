<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory;

    /** Urutan status pesanan bertahap. */
    public const STATUS_FLOW = ['menunggu', 'diproses', 'siap_diambil_dikirim', 'selesai'];

    protected $fillable = [
        'nomor_transaksi', 'tanggal', 'user_id', 'customer_id', 'kanal',
        'metode_pengiriman', 'nama_pemesan', 'nomor_wa', 'alamat_pengiriman',
        'tipe_harga', 'metode_bayar', 'ongkir', 'total_harga',
        'uang_dibayar', 'kembalian', 'status', 'catatan',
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

    /** Status berikutnya, atau null jika sudah selesai / bukan pesanan WA. */
    public function nextStatus(): ?string
    {
        if ($this->kanal !== 'wa') {
            return null;
        }

        $index = array_search($this->status, self::STATUS_FLOW, true);

        return self::STATUS_FLOW[$index + 1] ?? null;
    }

    public function statusLabel(?string $status = null): string
    {
        $status ??= $this->status;

        return match ($status) {
            'menunggu' => 'Menunggu',
            'diproses' => 'Diproses',
            'siap_diambil_dikirim' => $this->metode_pengiriman === 'gosend' ? 'Dikirim' : 'Siap Diambil',
            'selesai' => 'Selesai',
            default => ucfirst($status),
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
