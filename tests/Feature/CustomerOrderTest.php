<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerOrderTest extends TestCase
{
    use RefreshDatabase;

    private function seedProduct(int $stok = 20): Product
    {
        $category = Category::create([
            'nama_kategori' => 'Nugget & Sosis',
            'deskripsi' => 'Olahan beku',
        ]);

        return Product::create([
            'kode_sku' => 'NGS-001',
            'nama_produk' => 'Nugget Ayam 500g',
            'category_id' => $category->id,
            'harga_normal' => 25000,
            'harga_reseller' => 22000,
            'stok_saat_ini' => $stok,
            'stok_minimum' => 5,
            'tanggal_expired' => now()->addMonths(6)->toDateString(),
            'lokasi_penyimpanan' => 'Freezer 1',
        ]);
    }

    public function test_public_catalog_and_tracking_pages_are_accessible_without_login(): void
    {
        $product = $this->seedProduct(12);

        $this->get(route('customer.order'))
            ->assertOk()
            ->assertSee('Cek Stok Real-Time, Pesan Kilat via WhatsApp!')
            ->assertSee('Beranda')
            ->assertSee('Terlaris')
            ->assertSee('Lokasi')
            ->assertSee('Keranjang')
            ->assertSee('Masuk Staf')
            ->assertSee('Lagi Banyak Dicari!')
            ->assertSee('Stok Sedang Habis')
            ->assertDontSee('Sejak 2017')
            ->assertSee($product->nama_produk)
            ->assertSee('Tersedia: 12');

        $this->get(route('customer.order.checkout'))
            ->assertOk()
            ->assertSee('Keranjang Belanja &amp; Checkout', false)
            ->assertSee('Daftar Pesanan')
            ->assertSee('Ringkasan Pembayaran')
            ->assertSee('Metode Pembayaran')
            ->assertSee('Buat Pesanan Sekarang')
            ->assertSee('QRIS')
            ->assertSee('Transfer')
            ->assertDontSee('Sejak 2017');

        $this->get(route('customer.order.track'))
            ->assertOk()
            ->assertSee('Cek Status Pesanan');
    }

    public function test_customer_can_self_order_pickup_and_staff_can_verify_pickup_code(): void
    {
        $product = $this->seedProduct(15);
        $staf = User::factory()->create(['name' => 'Staf Kasir 1', 'role' => 'staf']);

        $response = $this->post(route('customer.order.store'), [
            'nama_pemesan' => 'Ibu Ani',
            'nomor_wa' => '081234567890',
            'metode_pengiriman' => 'ambil',
            'metode_bayar' => 'tunai',
            'catatan' => 'Ambil jam 4 sore',
            'items' => [
                ['product_id' => $product->id, 'qty' => 2],
            ],
        ]);

        $transaction = Transaction::first();
        $this->assertNotNull($transaction);
        $this->assertSame('web', $transaction->kanal);
        $this->assertNull($transaction->user_id);
        $this->assertSame('ambil', $transaction->metode_pengiriman);
        $this->assertSame('menunggu', $transaction->status);
        $this->assertNotNull($transaction->pickup_code);
        $this->assertStringStartsWith('PK-', $transaction->pickup_code);
        $this->assertSame(5500, (int) $transaction->pajak); // 11% * 50000
        $this->assertSame(55500, (int) $transaction->total_harga);
        $this->assertSame(0, (int) $transaction->uang_dibayar);
        $this->assertSame(13, $product->fresh()->stok_saat_ini);

        $response->assertRedirect(route('customer.order.receipt', ['nomor_transaksi' => $transaction->nomor_transaksi]));

        $this->get(route('customer.order.receipt', ['nomor_transaksi' => $transaction->nomor_transaksi]))
            ->assertOk()
            ->assertSee($transaction->nomor_transaksi)
            ->assertSee($transaction->pickup_code)
            ->assertSee('data-qr-code="'.$transaction->pickup_code.'"', false);

        // Tracking via pickup code
        $this->get(route('customer.order.track', ['kode' => $transaction->pickup_code]))
            ->assertOk()
            ->assertSee($transaction->nomor_transaksi)
            ->assertSee('Ibu Ani');

        // Staf verifikasi kode pick-up
        $this->actingAs($staf)
            ->post(route('transactions.verify_pickup'), [
                'pickup_code' => $transaction->pickup_code,
            ])
            ->assertRedirect(route('transactions.show', $transaction));

        $fresh = $transaction->fresh();
        $this->assertSame('selesai', $fresh->status);
        $this->assertSame($staf->id, $fresh->user_id);
        $this->assertSame(55500, (int) $fresh->uang_dibayar);

        // Verifikasi ulang kode yang sudah selesai harus ditolak
        $this->actingAs($staf)
            ->post(route('transactions.verify_pickup'), [
                'pickup_code' => $transaction->pickup_code,
            ])
            ->assertRedirect(route('transactions.show', $transaction))
            ->assertSessionHas('error');
    }

    public function test_registered_reseller_whatsapp_gets_reseller_price_automatically(): void
    {
        $product = $this->seedProduct(10);
        Customer::create([
            'nama_pelanggan' => 'Reseller Berkah Jaya',
            'tipe_pelanggan' => 'reseller',
            'nomor_whatsapp' => '081398765432',
            'alamat_pengiriman' => 'Jl. Sudirman No. 25',
        ]);

        $this->getJson(route('customer.order.check_reseller', ['nomor_wa' => '0813-9876-5432']))
            ->assertOk()
            ->assertJson(['is_reseller' => true]);

        $this->getJson(route('customer.order.check_reseller', ['nomor_wa' => '08999999999']))
            ->assertOk()
            ->assertJson(['is_reseller' => false]);

        $this->post(route('customer.order.store'), [
            'nama_pemesan' => 'Reseller Berkah Jaya',
            'nomor_wa' => '081398765432',
            'metode_pengiriman' => 'ambil',
            'metode_bayar' => 'qris',
            'items' => [
                ['product_id' => $product->id, 'qty' => 3],
            ],
        ])->assertRedirect();

        $transaction = Transaction::firstOrFail();
        $this->assertSame('reseller', $transaction->tipe_harga);
        $this->assertSame(7260, (int) $transaction->pajak); // 11% * 66000
        $this->assertSame(73260, (int) $transaction->total_harga); // 66000 + 7260
    }

    public function test_gosend_self_order_requires_address_and_disallows_pay_at_store(): void
    {
        $product = $this->seedProduct(10);

        $this->from(route('customer.order'))
            ->post(route('customer.order.store'), [
                'nama_pemesan' => 'Budi',
                'nomor_wa' => '081234567899',
                'metode_pengiriman' => 'gosend',
                'metode_bayar' => 'tunai',
                'items' => [
                    ['product_id' => $product->id, 'qty' => 1],
                ],
            ])
            ->assertRedirect(route('customer.order'))
            ->assertSessionHasErrors(['alamat_pengiriman', 'patokan', 'metode_bayar']);

        $this->assertSame(0, Transaction::count());
    }

    public function test_gosend_self_order_flow_allows_staff_to_add_courier_and_ongkir(): void
    {
        $product = $this->seedProduct(10);
        $staf = User::factory()->create(['role' => 'staf']);

        $this->post(route('customer.order.store'), [
            'nama_pemesan' => 'Siti',
            'nomor_wa' => '081312345678',
            'metode_pengiriman' => 'gosend',
            'alamat_pengiriman' => 'Jl. Merdeka No. 10',
            'patokan' => 'Depan Alfamart',
            'metode_bayar' => 'transfer',
            'items' => [
                ['product_id' => $product->id, 'qty' => 2],
            ],
        ])->assertRedirect();

        $transaction = Transaction::firstOrFail();
        $this->assertNull($transaction->pickup_code);
        $this->assertSame('Jl. Merdeka No. 10 (Patokan: Depan Alfamart)', $transaction->alamat_pengiriman);

        // menunggu -> siap_diambil_dikirim (Dikirim) + info kurir & ongkir
        $this->actingAs($staf)->patch(route('transactions.status.update', $transaction), [
            'courier_info' => 'GoSend - Pak Anton (B 4321 XYZ)',
            'ongkir' => 12000,
        ])->assertRedirect();

        $fresh = $transaction->fresh();
        $this->assertSame('siap_diambil_dikirim', $fresh->status);
        $this->assertSame($staf->id, $fresh->user_id);
        $this->assertSame('GoSend - Pak Anton (B 4321 XYZ)', $fresh->courier_info);
        $this->assertSame(12000, (int) $fresh->ongkir);
        $this->assertSame(67500, (int) $fresh->total_harga); // 50000 + 5500 (PPN 11%) + 12000
    }

    public function test_gosend_rejects_distance_over_10_km_and_accepts_within_range(): void
    {
        $product = $this->seedProduct(10);

        // Titik di Bekasi (~25 km dari Kemang Selatan) wajib ditolak
        $this->from(route('customer.order.checkout'))
            ->post(route('customer.order.store'), [
                'nama_pemesan' => 'Pembeli Jauh',
                'nomor_wa' => '081234567890',
                'metode_pengiriman' => 'gosend',
                'alamat_pengiriman' => 'Bekasi Timur',
                'patokan' => 'Dekat terminal',
                'latitude' => -6.2474,
                'longitude' => 107.0125,
                'metode_bayar' => 'qris',
                'items' => [['product_id' => $product->id, 'qty' => 1]],
            ])
            ->assertSessionHasErrors('alamat_pengiriman');

        // Titik di Kemang / Cilandak (~2 km dari toko) diterima dan menyimpan jarak_km
        $this->post(route('customer.order.store'), [
            'nama_pemesan' => 'Pembeli Dekat',
            'nomor_wa' => '081234567891',
            'metode_pengiriman' => 'gosend',
            'alamat_pengiriman' => 'Jl. Kemang Timur No. 5',
            'patokan' => 'Depan minimarket',
            'latitude' => -6.2750,
            'longitude' => 106.8200,
            'metode_bayar' => 'qris',
            'items' => [['product_id' => $product->id, 'qty' => 1]],
        ])->assertRedirect();

        $trx = Transaction::firstOrFail();
        $this->assertNotNull($trx->jarak_km);
        $this->assertLessThanOrEqual(10.0, (float) $trx->jarak_km);
        $this->assertSame(0, (int) $trx->ongkir);
        $this->assertSame(25000 + 2750, (int) $trx->total_harga);
    }

    public function test_soft_deleted_product_remains_visible_in_transaction_receipt(): void
    {
        $product = $this->seedProduct(10);

        $this->post(route('customer.order.store'), [
            'nama_pemesan' => 'Ibu Rina',
            'nomor_wa' => '081277788899',
            'metode_pengiriman' => 'ambil',
            'metode_bayar' => 'tunai',
            'items' => [['product_id' => $product->id, 'qty' => 1]],
        ])->assertRedirect();

        $trx = Transaction::firstOrFail();
        $product->delete(); // Soft delete

        $this->assertSoftDeleted('products', ['id' => $product->id]);
        $this->get(route('customer.order.receipt', ['nomor_transaksi' => $trx->nomor_transaksi]))
            ->assertOk()
            ->assertSee($product->nama_produk);
    }

    public function test_self_order_rejects_quantity_exceeding_stock(): void
    {
        $product = $this->seedProduct(2);

        $this->from(route('customer.order'))
            ->post(route('customer.order.store'), [
                'nama_pemesan' => 'Andi',
                'nomor_wa' => '081234567891',
                'metode_pengiriman' => 'ambil',
                'metode_bayar' => 'qris',
                'items' => [
                    ['product_id' => $product->id, 'qty' => 5],
                ],
            ])
            ->assertRedirect(route('customer.order'))
            ->assertSessionHasErrors('items');

        $this->assertSame(0, Transaction::count());
        $this->assertSame(2, $product->fresh()->stok_saat_ini);
    }

    public function test_stale_waiting_order_expires_after_timeout_and_restores_stock(): void
    {
        $staf = User::factory()->create(['role' => 'staf']);
        $product = $this->seedProduct(10);

        $this->post(route('customer.order.store'), [
            'nama_pemesan' => 'Pelanggan Iseng',
            'nomor_wa' => '081234567899',
            'metode_pengiriman' => 'ambil',
            'metode_bayar' => 'tunai',
            'items' => [
                ['product_id' => $product->id, 'qty' => 4],
            ],
        ])->assertRedirect();

        $trx = Transaction::firstOrFail();
        $this->assertSame(6, $product->fresh()->stok_saat_ini);

        // Simulasikan pesanan sudah lewat batas waktu 2 jam
        Transaction::whereKey($trx->id)->update([
            'created_at' => now()->subHours(3),
            'updated_at' => now()->subHours(3),
        ]);

        // Saat kasir membuka daftar transaksi, pesanan kadaluarsa otomatis dibatalkan & stok kembali
        $this->actingAs($staf)->get(route('transactions.index'))->assertOk();

        $this->assertSame('dibatalkan', $trx->fresh()->status);
        $this->assertSame(10, $product->fresh()->stok_saat_ini);

        // Kode pick-up dari pesanan yang sudah dibatalkan tidak bisa diverifikasi lagi
        $this->actingAs($staf)
            ->post(route('transactions.verify_pickup'), ['pickup_code' => $trx->pickup_code])
            ->assertSessionHas('error');
    }

    public function test_customer_can_select_bank_or_qris_and_upload_payment_proof(): void
    {
        Storage::fake('public');
        $staf = User::factory()->create(['role' => 'staf']);
        $product = $this->seedProduct(10);

        $this->post(route('customer.order.store'), [
            'nama_pemesan' => 'Ibu Rina',
            'nomor_wa' => '081234567800',
            'metode_pengiriman' => 'ambil',
            'metode_bayar' => 'transfer',
            'bank_tujuan' => 'Mandiri',
            'items' => [
                ['product_id' => $product->id, 'qty' => 2],
            ],
        ])->assertRedirect();

        $trx = Transaction::firstOrFail();
        $this->assertSame('Mandiri', $trx->bank_tujuan);

        // Tahap 1: Sebelum upload bukti, QR Pick-Up tidak boleh muncul bersamaan
        $this->get(route('customer.order.receipt', ['nomor_transaksi' => $transaction->nomor_transaksi ?? $trx->nomor_transaksi]))
            ->assertOk()
            ->assertSee('Bank Mandiri')
            ->assertSee('1400-0123-4567-8')
            ->assertDontSee('Tunjukkan Kode atau QR Ini ke Kasir');

        // Tahap 2: Upload bukti pembayaran -> tampil menunggu konfirmasi kasir, QR Pick-Up tetap belum muncul
        $this->post(route('customer.order.upload_proof', ['nomor_transaksi' => $trx->nomor_transaksi]), [
            'bukti_bayar' => UploadedFile::fake()->image('bukti.jpg', 600, 800),
        ])->assertRedirect();

        $trx->refresh();
        $this->assertNotNull($trx->bukti_bayar);
        Storage::disk('public')->assertExists($trx->bukti_bayar);

        $this->get(route('customer.order.receipt', ['nomor_transaksi' => $trx->nomor_transaksi]))
            ->assertOk()
            ->assertSee('Menunggu Konfirmasi Pembayaran')
            ->assertDontSee('Tunjukkan Kode atau QR Ini ke Kasir');

        // Kasir melihat Bank Tujuan & Bukti Pembayaran di detail transaksi, lalu memajukan status ke Siap Diambil
        $this->actingAs($staf)
            ->get(route('transactions.show', $trx))
            ->assertOk()
            ->assertSee('Bank Mandiri')
            ->assertSee('Bukti Pembayaran Pelanggan');

        $this->actingAs($staf)
            ->patch(route('transactions.status.update', $trx), ['status' => 'siap_diambil_dikirim'])
            ->assertRedirect();

        // Tahap 3: Setelah dikonfirmasi kasir, baru QR & Kode Pick-Up tampil
        $this->get(route('customer.order.receipt', ['nomor_transaksi' => $trx->nomor_transaksi]))
            ->assertOk()
            ->assertSee('Tunjukkan Kode atau QR Ini ke Kasir')
            ->assertSee($trx->pickup_code);
    }

    public function test_midtrans_sandbox_token_sync_and_webhook_auto_confirm_order(): void
    {
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-TESTKEY',
            'services.midtrans.client_key' => 'SB-Mid-client-TESTKEY',
            'services.midtrans.is_production' => false,
        ]);

        $product = $this->seedProduct(10);

        $this->post(route('customer.order.store'), [
            'nama_pemesan' => 'Ibu Nadia',
            'nomor_wa' => '081299001122',
            'metode_pengiriman' => 'ambil',
            'metode_bayar' => 'qris',
            'items' => [['product_id' => $product->id, 'qty' => 2]],
        ])->assertRedirect();

        $trx = Transaction::firstOrFail();

        \Illuminate\Support\Facades\Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => \Illuminate\Support\Facades\Http::response([
                'token' => 'snap-token-demo-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-demo-123',
            ], 201),
            'https://api.sandbox.midtrans.com/v2/*' => \Illuminate\Support\Facades\Http::response([
                'transaction_status' => 'settlement',
                'fraud_status' => 'accept',
            ], 200),
        ]);

        // 1. Generate Snap Token
        $this->postJson(route('customer.order.midtrans_token', ['nomor_transaksi' => $trx->nomor_transaksi]))
            ->assertOk()
            ->assertJson(['snap_token' => 'snap-token-demo-123']);

        $this->assertSame('snap-token-demo-123', $trx->fresh()->snap_token);

        // 2. Sync Status -> otomatis pindah ke siap_diambil_dikirim & QR Pick-Up tampil
        $this->postJson(route('customer.order.midtrans_sync', ['nomor_transaksi' => $trx->nomor_transaksi]))
            ->assertOk()
            ->assertJson(['paid' => true, 'status' => 'settlement']);

        $fresh = $trx->fresh();
        $this->assertSame('siap_diambil_dikirim', $fresh->status);
        $this->assertSame('settlement', $fresh->midtrans_status);

        $this->get(route('customer.order.receipt', ['nomor_transaksi' => $trx->nomor_transaksi]))
            ->assertOk()
            ->assertSee('Tunjukkan Kode atau QR Ini ke Kasir');

        // 3. Webhook signature invalid harus ditolak 403
        $this->postJson(route('midtrans.webhook'), [
            'order_id' => $trx->nomor_transaksi,
            'status_code' => '200',
            'gross_amount' => (string) $trx->total_harga,
            'signature_key' => 'invalid-sig',
            'transaction_status' => 'settlement',
        ])->assertForbidden();
    }
}
