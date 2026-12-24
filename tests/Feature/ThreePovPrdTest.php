<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ThreePovPrdTest extends TestCase
{
    use RefreshDatabase;

    private function seedProduct(Category $category, string $sku = 'KNZ-001', int $stok = 30): Product
    {
        return Product::create([
            'kode_sku' => $sku,
            'nama_produk' => 'Kanzler Nugget 450g',
            'gambar' => 'images/storefront/nugget.jpg',
            'category_id' => $category->id,
            'harga_normal' => 45000,
            'harga_reseller' => 40000,
            'stok_saat_ini' => $stok,
            'stok_minimum' => 5,
            'tanggal_expired' => now()->addMonths(6)->toDateString(),
            'lokasi_penyimpanan' => 'Freezer 1',
        ]);
    }

    public function test_pov_customer_can_browse_checkout_track_and_view_receipt(): void
    {
        $category = Category::create(['nama_kategori' => 'Nugget & Sosis', 'deskripsi' => 'Olahan beku']);
        $product = $this->seedProduct($category, 'CUST-01', 20);
        Customer::create([
            'nama_pelanggan' => 'Reseller Maju',
            'tipe_pelanggan' => 'reseller',
            'nomor_whatsapp' => '081234567890',
            'alamat_pengiriman' => 'Jl. Mawar No. 10',
        ]);

        // 1. Root & Katalog
        $this->get('/')->assertRedirect(route('customer.order'));
        $this->get(route('customer.order'))
            ->assertOk()
            ->assertSee('Kanzler Nugget 450g');

        // 2. Keranjang & Cek Reseller
        $this->get(route('customer.order.checkout'))->assertOk();
        $this->getJson(route('customer.order.check_reseller', ['nomor_wa' => '081234567890']))
            ->assertOk()
            ->assertJson(['is_reseller' => true]);

        // 3. Buat pesanan Ambil di Toko sebagai Reseller
        $response = $this->post(route('customer.order.store'), [
            'nama_pemesan' => 'Reseller Maju',
            'nomor_wa' => '081234567890',
            'metode_pengiriman' => 'ambil',
            'metode_bayar' => 'tunai',
            'items' => [
                ['product_id' => $product->id, 'qty' => 2],
            ],
        ]);

        $trx = Transaction::latest('id')->firstOrFail();
        $response->assertRedirect(route('customer.order.receipt', ['nomor_transaksi' => $trx->nomor_transaksi]));

        $this->assertSame('reseller', $trx->tipe_harga);
        $this->assertSame(8800, (int) $trx->pajak); // 11% * 80000
        $this->assertSame(88800, (int) $trx->total_harga);
        $this->assertSame(18, $product->fresh()->stok_saat_ini);
        $this->assertNotNull($trx->pickup_code);

        // 4. Bukti pesanan & Lacak pesanan
        $this->get(route('customer.order.receipt', ['nomor_transaksi' => $trx->nomor_transaksi]))
            ->assertOk()
            ->assertSee($trx->nomor_transaksi);

        $this->get(route('customer.order.track', ['kode' => $trx->nomor_transaksi]))
            ->assertOk()
            ->assertSee($trx->nomor_transaksi);
    }

    public function test_pov_admin_pemilik_can_run_all_crud_reports_and_exports(): void
    {
        Storage::fake('public');
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $category = Category::create(['nama_kategori' => 'Bakso & Ikan', 'deskripsi' => 'Bakso beku']);
        $this->seedProduct($category, 'ADM-001', 25);

        $this->actingAs($pemilik);

        // 1. Dashboard & Panduan
        $this->get(route('dashboard'))->assertOk();
        $this->get(route('guidance.index'))->assertOk();

        // 2. CRUD Kategori
        $this->get(route('categories.index'))->assertOk();
        $this->get(route('categories.create'))->assertOk();
        $this->post(route('categories.store'), [
            'nama_kategori' => 'Kentang & Camilan',
            'deskripsi' => 'Camilan goreng beku',
        ])->assertRedirect(route('categories.index'));
        $newCat = Category::where('nama_kategori', 'Kentang & Camilan')->firstOrFail();
        $this->get(route('categories.show', $newCat))->assertOk();
        $this->get(route('categories.edit', $newCat))->assertOk();
        $this->put(route('categories.update', $newCat), [
            'nama_kategori' => 'Kentang & Snack',
            'deskripsi' => 'Snack beku',
        ])->assertRedirect(route('categories.index'));
        $this->delete(route('categories.destroy', $newCat))->assertRedirect(route('categories.index'));

        // 3. CRUD Produk (dengan gambar & tanggal expired valid)
        $this->get(route('products.index'))->assertOk();
        $this->get(route('products.create'))->assertOk();
        $this->post(route('products.store'), [
            'kode_sku' => 'ADM-002',
            'nama_produk' => 'Fiesta Nugget 500g',
            'gambar' => UploadedFile::fake()->image('fiesta.jpg', 400, 400),
            'category_id' => $category->id,
            'harga_normal' => 42000,
            'harga_reseller' => 38000,
            'stok_saat_ini' => 15,
            'stok_minimum' => 5,
            'tanggal_expired' => now()->addMonths(4)->toDateString(),
            'lokasi_penyimpanan' => 'Freezer 2',
        ])->assertRedirect(route('products.index'));
        $newProd = Product::where('kode_sku', 'ADM-002')->firstOrFail();
        $this->get(route('products.show', $newProd))->assertOk();
        $this->get(route('products.edit', $newProd))->assertOk();
        $this->put(route('products.update', $newProd), [
            'kode_sku' => 'ADM-002',
            'nama_produk' => 'Fiesta Nugget 500g Revisi',
            'category_id' => $category->id,
            'harga_normal' => 43000,
            'harga_reseller' => 39000,
            'stok_saat_ini' => 20,
            'stok_minimum' => 5,
            'tanggal_expired' => now()->addMonths(4)->toDateString(),
            'lokasi_penyimpanan' => 'Gudang Kering',
        ])->assertRedirect(route('products.index'));
        $this->delete(route('products.destroy', $newProd))->assertRedirect(route('products.index'));

        // 4. CRUD Supplier
        $this->get(route('suppliers.index'))->assertOk();
        $this->get(route('suppliers.create'))->assertOk();
        $this->post(route('suppliers.store'), [
            'nama_supplier' => 'PT Beku Jaya',
            'nomor_telepon' => '081211112222',
            'produk_dipasok' => 'Nugget, Sosis',
            'termin_pembayaran' => 'transfer',
        ])->assertRedirect(route('suppliers.index'));
        $sup = Supplier::where('nama_supplier', 'PT Beku Jaya')->firstOrFail();
        $this->get(route('suppliers.show', $sup))->assertOk();
        $this->get(route('suppliers.edit', $sup))->assertOk();
        $this->put(route('suppliers.update', $sup), [
            'nama_supplier' => 'PT Beku Jaya Abadi',
            'nomor_telepon' => '081211112222',
            'produk_dipasok' => 'Nugget, Bakso',
            'termin_pembayaran' => 'tempo',
        ])->assertRedirect(route('suppliers.index'));
        $this->delete(route('suppliers.destroy', $sup))->assertRedirect(route('suppliers.index'));

        // 5. CRUD Pelanggan
        $this->get(route('customers.index'))->assertOk();
        $this->get(route('customers.create'))->assertOk();
        $this->post(route('customers.store'), [
            'nama_pelanggan' => 'Ibu Ani',
            'tipe_pelanggan' => 'reseller',
            'nomor_whatsapp' => '081399998888',
            'alamat_pengiriman' => 'Jl. Melati No. 5',
        ])->assertRedirect(route('customers.index'));
        $cust = Customer::where('nama_pelanggan', 'Ibu Ani')->firstOrFail();
        $this->get(route('customers.show', $cust))->assertOk();
        $this->get(route('customers.edit', $cust))->assertOk();
        $this->put(route('customers.update', $cust), [
            'nama_pelanggan' => 'Ibu Ani Putri',
            'tipe_pelanggan' => 'umum',
            'nomor_whatsapp' => '081399998888',
            'alamat_pengiriman' => 'Jl. Melati No. 7',
        ])->assertRedirect(route('customers.index'));
        $this->delete(route('customers.destroy', $cust))->assertRedirect(route('customers.index'));

        // 6. Rekap Laporan & Export CSV/PDF
        $this->get(route('reports.index'))->assertOk();
        $this->get(route('reports.index', ['tab' => 'produk']))->assertOk();
        $this->get(route('reports.index', ['tab' => 'stok']))->assertOk();
        $this->get(route('reports.export.csv'))->assertOk();
        $this->get(route('reports.export.pdf'))->assertOk();
    }

    public function test_pov_kasir_staf_can_transact_update_orders_and_is_blocked_from_owner_routes(): void
    {
        $staf = User::factory()->create(['role' => 'staf']);
        $category = Category::create(['nama_kategori' => 'Nugget & Sosis']);
        $product = $this->seedProduct($category, 'KSR-001', 20);

        $this->actingAs($staf);

        // 1. Kasir & Transaksi: buat transaksi Toko Tunai
        $this->get(route('transactions.index'))->assertOk();
        $this->get(route('transactions.create'))->assertOk();
        $this->post(route('transactions.store'), [
            'kanal' => 'toko',
            'tipe_harga' => 'normal',
            'metode_bayar' => 'tunai',
            'uang_dibayar' => 100000,
            'items' => [
                ['product_id' => $product->id, 'qty' => 2],
            ],
        ])->assertRedirect();

        $trx = Transaction::latest('id')->firstOrFail();
        $this->assertSame(9900, (int) $trx->pajak); // 11% * 90000
        $this->assertSame(99900, (int) $trx->total_harga);
        $this->assertSame(100, (int) $trx->kembalian);
        $this->assertSame(18, $product->fresh()->stok_saat_ini);
        $this->get(route('transactions.show', $trx))->assertOk();

        // 2. Produk & Stok (read-only) & Panduan
        $this->get(route('products.index'))->assertOk()->assertDontSee('Tambah Produk');
        $this->get(route('products.show', $product))->assertOk()->assertDontSee('Edit Produk');
        $this->get(route('guidance.index'))->assertOk();

        // 3. RBAC: Rute khusus Pemilik wajib diblokir 403
        $this->get(route('dashboard'))->assertForbidden();
        $this->get(route('reports.index'))->assertForbidden();
        $this->get(route('reports.export.csv'))->assertForbidden();
        $this->get(route('reports.export.pdf'))->assertForbidden();
        $this->get(route('categories.index'))->assertForbidden();
        $this->get(route('suppliers.index'))->assertForbidden();
        $this->get(route('customers.index'))->assertForbidden();
        $this->get(route('products.create'))->assertForbidden();
        $this->get(route('products.edit', $product))->assertForbidden();
        $this->delete(route('products.destroy', $product))->assertForbidden();
    }
}
