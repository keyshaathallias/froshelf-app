<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionIntegrationTest extends TestCase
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

    public function test_staf_can_create_toko_transaction_and_stock_is_deducted(): void
    {
        $staf = User::factory()->create(['role' => 'staf']);
        $product = $this->seedProduct(20);

        $response = $this->actingAs($staf)->post(route('transactions.store'), [
            'kanal' => 'toko',
            'tipe_harga' => 'normal',
            'metode_bayar' => 'tunai',
            'uang_dibayar' => 60000,
            'items' => [
                ['product_id' => $product->id, 'qty' => 2],
            ],
        ]);

        $transaction = Transaction::first();
        $this->assertNotNull($transaction);
        $response->assertRedirect(route('transactions.show', $transaction));

        $this->assertSame(50000, (int) $transaction->total_harga);
        $this->assertSame(10000, (int) $transaction->kembalian);
        $this->assertSame('selesai', $transaction->status);
        $this->assertSame(18, $product->fresh()->stok_saat_ini);
    }

    public function test_wa_gosend_order_advances_status_and_updates_owner_dashboard(): void
    {
        $pemilik = User::factory()->create(['name' => 'Ibu Shelly', 'role' => 'pemilik']);
        $product = $this->seedProduct(15);

        $this->actingAs($pemilik)->post(route('transactions.store'), [
            'kanal' => 'wa',
            'tipe_harga' => 'reseller',
            'metode_bayar' => 'qris',
            'nama_pemesan' => 'Ibu Rina',
            'nomor_wa' => '081234567890',
            'metode_pengiriman' => 'gosend',
            'alamat_pengiriman' => 'Jl. Melati No. 7',
            'ongkir' => 15000,
            'items' => [
                ['product_id' => $product->id, 'qty' => 3],
            ],
        ])->assertRedirect();

        $transaction = Transaction::firstOrFail();
        $this->assertSame(81000, (int) $transaction->total_harga); // 3 * 22000 + 15000
        $this->assertSame('menunggu', $transaction->status);
        $this->assertSame(12, $product->fresh()->stok_saat_ini);

        // Dashboard Pemilik harus tampil normal dengan omzet Rp 81.000 & 1 WA aktif
        $this->actingAs($pemilik)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Rp 81.000')
            ->assertSee('0 di toko · 1 via WhatsApp');

        // Majukan status: menunggu -> diproses -> siap_diambil_dikirim -> selesai
        $this->actingAs($pemilik)->patch(route('transactions.status.update', $transaction))->assertRedirect();
        $this->assertSame('diproses', $transaction->fresh()->status);

        $this->actingAs($pemilik)->patch(route('transactions.status.update', $transaction))->assertRedirect();
        $this->assertSame('siap_diambil_dikirim', $transaction->fresh()->status);

        $this->actingAs($pemilik)->patch(route('transactions.status.update', $transaction))->assertRedirect();
        $this->assertSame('selesai', $transaction->fresh()->status);
    }

    public function test_transaction_rejects_quantity_exceeding_stock(): void
    {
        $staf = User::factory()->create(['role' => 'staf']);
        $product = $this->seedProduct(3);

        $this->actingAs($staf)
            ->from(route('transactions.create'))
            ->post(route('transactions.store'), [
                'kanal' => 'toko',
                'tipe_harga' => 'normal',
                'metode_bayar' => 'qris',
                'items' => [
                    ['product_id' => $product->id, 'qty' => 5],
                ],
            ])
            ->assertRedirect(route('transactions.create'))
            ->assertSessionHasErrors('items');

        $this->assertSame(0, Transaction::count());
        $this->assertSame(3, $product->fresh()->stok_saat_ini);
    }
}
