<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_pemilik_must_upload_image_when_creating_product_and_can_keep_image_on_update(): void
    {
        Storage::fake('public');

        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $category = Category::create(['nama_kategori' => 'Nugget & Sosis']);

        // Wajib upload gambar saat tambah produk
        $this->actingAs($pemilik)
            ->post(route('products.store'), [
                'kode_sku' => 'TST-001',
                'nama_produk' => 'Nugget Test',
                'category_id' => $category->id,
                'harga_normal' => 25000,
                'harga_reseller' => 22000,
                'stok_saat_ini' => 15,
                'stok_minimum' => 5,
                'tanggal_expired' => now()->addMonths(3)->toDateString(),
                'lokasi_penyimpanan' => 'Freezer 1',
            ])
            ->assertSessionHasErrors('gambar');

        // Berhasil simpan jika gambar valid diunggah
        $file = UploadedFile::fake()->image('nugget.jpg', 400, 400);

        $this->actingAs($pemilik)
            ->post(route('products.store'), [
                'kode_sku' => 'TST-001',
                'nama_produk' => 'Nugget Test',
                'gambar' => $file,
                'category_id' => $category->id,
                'harga_normal' => 25000,
                'harga_reseller' => 22000,
                'stok_saat_ini' => 15,
                'stok_minimum' => 5,
                'tanggal_expired' => now()->addMonths(3)->toDateString(),
                'lokasi_penyimpanan' => 'Freezer 1',
            ])
            ->assertRedirect(route('products.index'));

        $product = Product::where('kode_sku', 'TST-001')->firstOrFail();
        $this->assertStringStartsWith('products/', $product->gambar);
        Storage::disk('public')->assertExists($product->gambar);
        $this->assertStringContainsString('/storage/products/', $product->gambar_url);

        $oldPath = $product->gambar;

        // Update tanpa upload gambar baru harus mempertahankan gambar lama
        $this->actingAs($pemilik)
            ->put(route('products.update', $product), [
                'kode_sku' => 'TST-001',
                'nama_produk' => 'Nugget Test Updated',
                'category_id' => $category->id,
                'harga_normal' => 26000,
                'harga_reseller' => 23000,
                'stok_saat_ini' => 20,
                'stok_minimum' => 5,
                'tanggal_expired' => now()->addMonths(3)->toDateString(),
                'lokasi_penyimpanan' => 'Freezer 2',
            ])
            ->assertRedirect(route('products.index'));

        $this->assertSame($oldPath, $product->fresh()->gambar);
    }

    public function test_products_index_renders_stitch_layout_and_respects_staff_readonly(): void
    {
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $staf = User::factory()->create(['role' => 'staf']);
        $category = Category::create(['nama_kategori' => 'Bakso & Olahan Ikan']);

        Product::create([
            'kode_sku' => 'BSO-001',
            'nama_produk' => 'Bakso Sapi 250g',
            'gambar' => 'images/storefront/bakso.jpg',
            'category_id' => $category->id,
            'harga_normal' => 20000,
            'harga_reseller' => 18000,
            'stok_saat_ini' => 24,
            'stok_minimum' => 10,
            'tanggal_expired' => now()->addDays(15)->toDateString(),
            'lokasi_penyimpanan' => 'Freezer 2',
        ]);

        $this->actingAs($pemilik)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Total Produk Aktif')
            ->assertSee('Stok Menipis')
            ->assertSee('Mendekati Expired')
            ->assertSee('Tambah Produk')
            ->assertSee('Bakso Sapi 250g')
            ->assertSee('images/storefront/bakso.jpg');

        $this->actingAs($staf)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Bakso Sapi 250g')
            ->assertDontSee('Tambah Produk');
    }

    public function test_expired_date_rejects_past_dates_on_create_and_allows_keeping_existing_past_date_on_edit(): void
    {
        Storage::fake('public');
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $category = Category::create(['nama_kategori' => 'Nugget & Sosis']);

        // Create dengan tanggal lampau harus ditolak
        $this->actingAs($pemilik)
            ->post(route('products.store'), [
                'kode_sku' => 'EXP-001',
                'nama_produk' => 'Produk Expired Lampau',
                'gambar' => UploadedFile::fake()->image('exp.jpg', 400, 400),
                'category_id' => $category->id,
                'harga_normal' => 25000,
                'harga_reseller' => 22000,
                'stok_saat_ini' => 10,
                'stok_minimum' => 5,
                'tanggal_expired' => now()->subDay()->toDateString(),
                'lokasi_penyimpanan' => 'Freezer 1',
            ])
            ->assertSessionHasErrors('tanggal_expired');

        // Produk yang sudah terlanjur punya tanggal lampau tetap bisa edit field lain jika tanggal tidak diubah
        $pastDate = now()->subDays(3)->toDateString();
        $product = Product::create([
            'kode_sku' => 'EXP-002',
            'nama_produk' => 'Produk Lama',
            'gambar' => 'images/storefront/nugget.jpg',
            'category_id' => $category->id,
            'harga_normal' => 20000,
            'harga_reseller' => 18000,
            'stok_saat_ini' => 10,
            'stok_minimum' => 5,
            'tanggal_expired' => $pastDate,
            'lokasi_penyimpanan' => 'Freezer 1',
        ]);

        $this->actingAs($pemilik)
            ->put(route('products.update', $product), [
                'kode_sku' => 'EXP-002',
                'nama_produk' => 'Produk Lama Direvisi',
                'category_id' => $category->id,
                'harga_normal' => 21000,
                'harga_reseller' => 18500,
                'stok_saat_ini' => 12,
                'stok_minimum' => 5,
                'tanggal_expired' => $pastDate,
                'lokasi_penyimpanan' => 'Freezer 1',
            ])
            ->assertRedirect(route('products.index'));

        // Mengubah ke tanggal lampau lain yang berbeda tetap ditolak
        $this->actingAs($pemilik)
            ->put(route('products.update', $product), [
                'kode_sku' => 'EXP-002',
                'nama_produk' => 'Produk Lama Direvisi',
                'category_id' => $category->id,
                'harga_normal' => 21000,
                'harga_reseller' => 18500,
                'stok_saat_ini' => 12,
                'stok_minimum' => 5,
                'tanggal_expired' => now()->subDay()->toDateString(),
                'lokasi_penyimpanan' => 'Freezer 1',
            ])
            ->assertSessionHasErrors('tanggal_expired');
    }
}
