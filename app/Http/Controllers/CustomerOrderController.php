<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerOrderRequest;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\TransaksiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    /**
     * Halaman Katalog Publik & Pemesanan Mandiri Pelanggan (/order).
     */
    public function index(Request $request): View
    {
        Transaction::expireStaleOrders();

        return view('customer.order', $this->catalogData());
    }

    /**
     * Halaman Keranjang Belanja & Checkout (/order/keranjang).
     */
    public function checkout(Request $request): View
    {
        return view('customer.checkout', $this->catalogData());
    }

    /**
     * Kumpulan data kategori, produk, dan peta metadata storefront untuk halaman katalog & checkout.
     *
     * @return array<string, mixed>
     */
    private function catalogData(): array
    {
        $categories = Category::orderBy('nama_kategori')->get();

        $products = Product::with('category')
            ->orderByRaw('CASE WHEN stok_saat_ini > 0 THEN 0 ELSE 1 END')
            ->orderBy('nama_produk')
            ->get();

        $productMap = $products->mapWithKeys(fn (Product $p) => [
            $p->id => [
                'id' => $p->id,
                'sku' => $p->kode_sku,
                'nama' => $p->nama_produk,
                'kategori' => $p->category?->nama_kategori ?? 'Lainnya',
                'lokasi' => $p->lokasi_penyimpanan,
                'expired' => optional($p->tanggal_expired)->format('d M Y') ?? '-',
                'normal' => (int) $p->harga_normal,
                'reseller' => (int) $p->harga_reseller,
                'stok' => (int) $p->stok_saat_ini,
                'image' => $this->resolveStorefrontImage($p),
            ],
        ]);

        return [
            'categories' => $categories,
            'products' => $products,
            'productMap' => $productMap,
        ];
    }

    private function resolveStorefrontImage(Product $product): string
    {
        $sku = strtoupper((string) ($product->kode_sku ?? ''));
        $name = mb_strtolower((string) ($product->nama_produk ?? ''));
        $cat = mb_strtolower((string) ($product->category?->nama_kategori ?? ''));

        $file = match (true) {
            str_contains($name, 'nugget sapi') || $sku === 'NGS-002' => 'nugget-sapi.jpg',
            str_contains($name, 'nugget') || str_starts_with($sku, 'NGS') => 'nugget.jpg',
            str_contains($name, 'sosis') || str_starts_with($sku, 'SOS') => 'sosis.jpg',
            str_contains($name, 'bakso') || str_starts_with($sku, 'BSO') => 'bakso.jpg',
            str_contains($name, 'otak') || str_starts_with($sku, 'OTK') => 'otak.jpg',
            str_contains($name, 'wedges') || $sku === 'KNT-002' => 'wedges.jpg',
            str_contains($name, 'kentang') || str_starts_with($sku, 'KNT') => 'kentang.jpg',
            str_contains($name, 'sambal') || $sku === 'SSS-001' => 'saus-sambal.jpg',
            str_contains($name, 'tomat') || $sku === 'SSS-002' => 'saus-tomat.jpg',
            str_contains($name, 'bumbu') || str_contains($name, 'kaldu') || str_starts_with($sku, 'BMB') => 'bumbu.jpg',
            str_contains($cat, 'bakso') || str_contains($cat, 'ikan') => 'bakso.jpg',
            str_contains($cat, 'kentang') || str_contains($cat, 'camilan') => 'kentang.jpg',
            str_contains($cat, 'saus') || str_contains($cat, 'bumbu') => 'saus-tomat.jpg',
            default => 'nugget.jpg',
        };

        return asset('images/storefront/'.$file);
    }

    /**
     * Cek apakah nomor WhatsApp terdaftar sebagai Reseller (tanpa membocorkan PII pelanggan).
     */
    public function checkReseller(Request $request): JsonResponse
    {
        $wa = $this->normalizeWa((string) $request->query('nomor_wa', ''));

        if (strlen($wa) < 8) {
            return response()->json(['is_reseller' => false]);
        }

        $isReseller = Customer::where('tipe_pelanggan', 'reseller')
            ->where(function ($q) use ($wa) {
                $q->where('nomor_whatsapp', $wa);
                if (str_starts_with($wa, '62')) {
                    $q->orWhere('nomor_whatsapp', '0'.substr($wa, 2));
                } elseif (str_starts_with($wa, '0')) {
                    $q->orWhere('nomor_whatsapp', '62'.substr($wa, 1));
                }
            })
            ->exists();

        return response()->json(['is_reseller' => $isReseller]);
    }

    /**
     * Memproses checkout mandiri pelanggan menjadi transaksi kanal 'web'.
     */
    public function store(StoreCustomerOrderRequest $request, TransaksiService $service): RedirectResponse
    {
        $validated = $request->validated();
        $waNormalized = $this->normalizeWa($validated['nomor_wa']);

        $customer = Customer::where(function ($q) use ($waNormalized, $validated) {
            $q->where('nomor_whatsapp', $validated['nomor_wa'])
                ->orWhere('nomor_whatsapp', $waNormalized);
            if (str_starts_with($waNormalized, '62')) {
                $q->orWhere('nomor_whatsapp', '0'.substr($waNormalized, 2));
            } elseif (str_starts_with($waNormalized, '0')) {
                $q->orWhere('nomor_whatsapp', '62'.substr($waNormalized, 1));
            }
        })->first();

        $tipeHarga = $customer && $customer->tipe_pelanggan === 'reseller' ? 'reseller' : 'normal';

        $payload = [
            'kanal' => 'web',
            'tipe_harga' => $tipeHarga,
            'metode_bayar' => $validated['metode_bayar'],
            'customer_id' => $customer?->id,
            'nama_pemesan' => trim($validated['nama_pemesan']),
            'nomor_wa' => $waNormalized,
            'metode_pengiriman' => $validated['metode_pengiriman'],
            'alamat_pengiriman' => $validated['alamat_pengiriman'] ?? null,
            'patokan' => $validated['patokan'] ?? null,
            'ongkir' => 0,
            'catatan' => $validated['catatan'] ?? null,
            'items' => $validated['items'],
        ];

        $transaction = $service->proses($payload, null);

        if ($validated['metode_bayar'] === 'transfer') {
            $transaction->update([
                'bank_tujuan' => $validated['bank_tujuan'] ?? 'BCA',
            ]);
        }

        return redirect()
            ->route('customer.order.receipt', ['nomor_transaksi' => $transaction->nomor_transaksi])
            ->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran dan simpan kode bukti Anda.');
    }

    /**
     * Halaman Bukti Pesanan & Kode/QR Verifikasi Pick-Up.
     */
    public function receipt(string $nomor_transaksi): View
    {
        Transaction::expireStaleOrders();

        $transaction = Transaction::with(['details.product'])
            ->where('nomor_transaksi', $nomor_transaksi)
            ->firstOrFail();

        return view('customer.receipt', [
            'transaction' => $transaction,
        ]);
    }

    /**
     * Upload bukti pembayaran (Transfer Bank / QRIS) langsung dari halaman bukti pesanan.
     */
    public function uploadProof(Request $request, string $nomor_transaksi): RedirectResponse
    {
        $transaction = Transaction::where('nomor_transaksi', $nomor_transaksi)->firstOrFail();

        if ($transaction->isCancelled()) {
            return back()->with('error', 'Pesanan ini sudah dibatalkan sehingga bukti pembayaran tidak dapat diunggah.');
        }

        $validated = $request->validate([
            'bukti_bayar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'bukti_bayar.required' => 'Pilih foto bukti pembayaran terlebih dahulu.',
            'bukti_bayar.image' => 'Bukti pembayaran harus berupa file gambar.',
            'bukti_bayar.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, atau WEBP.',
            'bukti_bayar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($transaction->bukti_bayar) {
            Storage::disk('public')->delete($transaction->bukti_bayar);
        }

        $path = $request->file('bukti_bayar')->store('payment-proofs', 'public');
        $transaction->update(['bukti_bayar' => $path]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah! Kasir akan segera memverifikasi pesanan Anda.');
    }

    /**
     * Halaman Cek Status Pesanan Online / Pick-Up.
     */
    public function track(Request $request): View
    {
        Transaction::expireStaleOrders();

        $kode = strtoupper(trim((string) $request->query('kode', '')));
        $transaction = null;
        $notFound = false;

        if ($kode !== '') {
            $transaction = Transaction::with(['details.product'])
                ->where('nomor_transaksi', $kode)
                ->orWhere('pickup_code', $kode)
                ->first();

            $notFound = $transaction === null;
        }

        return view('customer.track', [
            'kode' => $kode,
            'transaction' => $transaction,
            'notFound' => $notFound,
        ]);
    }

    private function normalizeWa(string $input): string
    {
        return preg_replace('/[^0-9]/', '', $input) ?? '';
    }
}
