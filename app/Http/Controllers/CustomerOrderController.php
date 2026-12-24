<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerOrderRequest;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\MidtransService;
use App\Services\TransaksiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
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
     * Estimasi ongkir GoSend real-time berbasis jarak jalan raya (OSRM),
     * cuaca Jakarta Selatan (Open-Meteo), dan jam sibuk WIB.
     */
    public function estimateShipping(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $lat = (float) $validated['lat'];
        $lng = (float) $validated['lng'];
        $straightKm = Transaction::calculateDistanceKm($lat, $lng);
        $withinRange = $straightKm <= Transaction::MAX_DELIVERY_KM;

        // 1. Jarak tempuh jalan raya & durasi via OSRM (fallback: straightKm * 1.35)
        $roadKm = round($straightKm * 1.35, 2);
        $durationMin = max(8, (int) round($roadKm * 3.2));
        $routeSource = 'estimasi';

        try {
            $osrmUrl = sprintf(
                'https://router.project-osrm.org/route/v1/driving/%s,%s;%s,%s?overview=false',
                Transaction::STORE_LNG,
                Transaction::STORE_LAT,
                $lng,
                $lat
            );
            $osrm = Http::timeout(4)->acceptJson()->get($osrmUrl);
            if ($osrm->successful() && $osrm->json('routes.0.distance') !== null) {
                $roadKm = round(((float) $osrm->json('routes.0.distance')) / 1000, 2);
                $durationMin = max(6, (int) round(((float) $osrm->json('routes.0.duration', 0)) / 60));
                $routeSource = 'rute_jalan';
            }
        } catch (\Throwable) {
            // Fallback diam-diam ke estimasi faktor jalan 1.35x
        }

        // 2. Cuaca real-time Jakarta Selatan via Open-Meteo (cache 10 menit)
        $weather = Cache::remember('froshelf_weather_jaksel', 600, function () {
            try {
                $res = Http::timeout(4)->acceptJson()->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => Transaction::STORE_LAT,
                    'longitude' => Transaction::STORE_LNG,
                    'current' => 'weather_code,rain,precipitation',
                    'timezone' => 'Asia/Jakarta',
                ]);
                if ($res->successful() && is_array($res->json('current'))) {
                    $curr = $res->json('current');
                    $code = (int) ($curr['weather_code'] ?? 0);
                    $rain = (float) ($curr['rain'] ?? 0);

                    if ($code >= 95 || $rain >= 7.5 || in_array($code, [65, 82], true)) {
                        return ['label' => 'Hujan Lebat / Petir', 'surge_pct' => 35];
                    }
                    if ($rain > 0 || ($code >= 51 && $code <= 81)) {
                        return ['label' => 'Hujan Ringan / Gerimis', 'surge_pct' => 20];
                    }
                    if (in_array($code, [2, 3, 45, 48], true)) {
                        return ['label' => 'Berawan', 'surge_pct' => 0];
                    }

                    return ['label' => 'Cerah', 'surge_pct' => 0];
                }
            } catch (\Throwable) {
            }

            return ['label' => 'Cerah / Berawan', 'surge_pct' => 0];
        });

        // 3. Kondisi jam sibuk / malam WIB
        $hour = (int) now()->format('G');
        $minute = (int) now()->format('i');
        $timeDecimal = $hour + ($minute / 60);

        if (($timeDecimal >= 7.0 && $timeDecimal <= 9.5) || ($timeDecimal >= 16.5 && $timeDecimal <= 19.5)) {
            $timeLabel = 'Jam Sibuk (Rush Hour)';
            $timeSurgePct = 20;
        } elseif ($timeDecimal >= 11.5 && $timeDecimal <= 13.5) {
            $timeLabel = 'Jam Makan Siang';
            $timeSurgePct = 10;
        } elseif ($timeDecimal >= 21.0 || $timeDecimal < 6.0) {
            $timeLabel = 'Jam Malam';
            $timeSurgePct = 15;
        } else {
            $timeLabel = 'Jam Normal';
            $timeSurgePct = 0;
        }

        // 4. Formula tarif GoSend Instant Jakarta (dasar 0-3 km Rp 12.000, >3 km +Rp 3.000/km)
        $baseFare = 12000;
        $extraKm = max(0.0, $roadKm - 3.0);
        $rawFare = $baseFare + ($extraKm * 3000);
        $multiplier = 1 + (($weather['surge_pct'] + $timeSurgePct) / 100);

        $estMid = $rawFare * $multiplier;
        $minFee = max(12000, (int) (floor(($estMid * 0.92) / 1000) * 1000));
        $maxFee = max($minFee + 2000, (int) (ceil(($estMid * 1.12) / 1000) * 1000));

        return response()->json([
            'straight_km' => $straightKm,
            'road_km' => $roadKm,
            'duration_min' => $durationMin,
            'route_source' => $routeSource,
            'within_range' => $withinRange,
            'weather_label' => $weather['label'],
            'weather_surge_pct' => $weather['surge_pct'],
            'time_label' => $timeLabel,
            'time_surge_pct' => $timeSurgePct,
            'min_fee' => $minFee,
            'max_fee' => $maxFee,
        ]);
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

        $lat = isset($validated['latitude']) && $validated['latitude'] !== null ? (float) $validated['latitude'] : null;
        $lng = isset($validated['longitude']) && $validated['longitude'] !== null ? (float) $validated['longitude'] : null;
        $jarakKm = ($validated['metode_pengiriman'] === 'gosend' && $lat !== null && $lng !== null)
            ? Transaction::calculateDistanceKm($lat, $lng)
            : null;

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
            'latitude' => $lat,
            'longitude' => $lng,
            'jarak_km' => $jarakKm,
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

        $redirect = redirect()
            ->route('customer.order.receipt', ['nomor_transaksi' => $transaction->nomor_transaksi])
            ->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran dan simpan kode bukti Anda.');

        if (in_array($validated['metode_bayar'], ['qris', 'transfer'], true) && app(MidtransService::class)->isConfigured()) {
            $redirect->with('auto_open_midtrans', true);
        }

        return $redirect;
    }

    /**
     * Halaman Bukti Pesanan & Kode/QR Verifikasi Pick-Up.
     */
    public function receipt(string $nomor_transaksi, MidtransService $midtrans): View
    {
        Transaction::expireStaleOrders();

        $transaction = Transaction::with(['details.product'])
            ->where('nomor_transaksi', $nomor_transaksi)
            ->firstOrFail();

        return view('customer.receipt', [
            'transaction' => $transaction,
            'midtransConfigured' => $midtrans->isConfigured(),
            'midtransClientKey' => (string) config('services.midtrans.client_key'),
            'midtransSnapJsUrl' => $midtrans->snapJsUrl(),
        ]);
    }

    /**
     * Generate atau ambil Snap Token Midtrans Sandbox untuk pembayaran QRIS / Virtual Account.
     */
    public function midtransToken(string $nomor_transaksi, MidtransService $midtrans): JsonResponse
    {
        $transaction = Transaction::with(['details.product'])
            ->where('nomor_transaksi', $nomor_transaksi)
            ->firstOrFail();

        if ($transaction->isCancelled()) {
            return response()->json(['message' => 'Pesanan sudah dibatalkan.'], 422);
        }

        if ($transaction->status !== 'menunggu') {
            return response()->json(['message' => 'Pesanan ini sudah dikonfirmasi / selesai.'], 422);
        }

        try {
            $token = $midtrans->getOrCreateSnapToken($transaction);

            return response()->json([
                'snap_token' => $token,
                'order_id' => $transaction->nomor_transaksi,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Sinkronisasi status pembayaran langsung ke Midtrans Status API (bekerja di localhost tanpa ngrok).
     */
    public function midtransSync(string $nomor_transaksi, MidtransService $midtrans): RedirectResponse|JsonResponse
    {
        $transaction = Transaction::where('nomor_transaksi', $nomor_transaksi)->firstOrFail();

        try {
            $result = $midtrans->syncTransactionStatus($transaction);
        } catch (\Throwable $e) {
            if (request()->expectsJson()) {
                return response()->json(['paid' => false, 'message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }

        if (request()->expectsJson()) {
            return response()->json($result);
        }

        return back()->with($result['paid'] ? 'success' : 'error', $result['message']);
    }

    /**
     * Webhook resmi Midtrans untuk update status otomatis saat produksi / ngrok.
     */
    public function midtransWebhook(Request $request, MidtransService $midtrans): JsonResponse
    {
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');
        $txStatus = (string) $request->input('transaction_status', '');
        $fraudStatus = (string) $request->input('fraud_status', '');

        if (! $midtrans->isValidSignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature.'], 403);
        }

        $transaction = Transaction::where('nomor_transaksi', $orderId)->first();
        if (! $transaction) {
            return response()->json(['message' => 'Transaction not found.'], 404);
        }

        $result = $midtrans->applyMidtransStatus($transaction, $txStatus, $fraudStatus);

        return response()->json($result);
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
     * Halaman Cek Status & Riwayat Pesanan Online / Pick-Up.
     */
    public function track(Request $request): View
    {
        Transaction::expireStaleOrders();

        $rawInput = trim((string) $request->query('kode', ''));
        $kode = strtoupper($rawInput);
        $transaction = null;
        $historyTransactions = collect();
        $notFound = false;

        if ($kode !== '') {
            $transaction = Transaction::with(['details.product'])
                ->where('nomor_transaksi', $kode)
                ->orWhere('pickup_code', $kode)
                ->first();

            if (! $transaction) {
                $digits = $this->normalizeWa($rawInput);
                if (strlen($digits) >= 8) {
                    $waVariants = array_unique(array_filter([
                        $digits,
                        str_starts_with($digits, '62') ? '0' . substr($digits, 2) : null,
                        str_starts_with($digits, '0') ? '62' . substr($digits, 1) : null,
                    ]));

                    $historyTransactions = Transaction::with(['details.product'])
                        ->whereIn('nomor_wa', $waVariants)
                        ->latest('created_at')
                        ->limit(20)
                        ->get();
                }
            }

            $notFound = $transaction === null && $historyTransactions->isEmpty();
        }

        return view('customer.track', [
            'kode' => $rawInput,
            'transaction' => $transaction,
            'historyTransactions' => $historyTransactions,
            'notFound' => $notFound,
        ]);
    }

    private function normalizeWa(string $input): string
    {
        return preg_replace('/[^0-9]/', '', $input) ?? '';
    }
}
