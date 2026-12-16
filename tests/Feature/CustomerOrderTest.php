<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            ->assertSee('Kirim Pesan WhatsApp')
            ->assertSee('Salin Format Pesan')
            ->assertDontSee('Metode Pembayaran')
            ->assertDontSee('Buat Pesanan &amp; Dapatkan Kode Bukti', false)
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
        $this->assertSame(50000, (int) $transaction->total_harga);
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
        $this->assertSame(50000, (int) $fresh->uang_dibayar);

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
        $this->assertSame(66000, (int) $transaction->total_harga); // 3 * 22000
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

        // menunggu -> diproses
        $this->actingAs($staf)->patch(route('transactions.status.update', $transaction))->assertRedirect();
        $this->assertSame('diproses', $transaction->fresh()->status);
        $this->assertSame($staf->id, $transaction->fresh()->user_id);

        // diproses -> siap_diambil_dikirim (Dikirim) + info kurir & ongkir
        $this->actingAs($staf)->patch(route('transactions.status.update', $transaction), [
            'courier_info' => 'GoSend - Pak Anton (B 4321 XYZ)',
            'ongkir' => 12000,
        ])->assertRedirect();

        $fresh = $transaction->fresh();
        $this->assertSame('siap_diambil_dikirim', $fresh->status);
        $this->assertSame('GoSend - Pak Anton (B 4321 XYZ)', $fresh->courier_info);
        $this->assertSame(12000, (int) $fresh->ongkir);
        $this->assertSame(62000, (int) $fresh->total_harga); // 50000 + 12000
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
}
