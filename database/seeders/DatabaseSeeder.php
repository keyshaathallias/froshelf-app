<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed akun demo Pemilik & Staf Kasir FroShelf (UMKM Frozen Shelly)
     * beserta data master: kategori, supplier, customer, dan produk.
     */
    public function run(): void
    {
        // ============================================================
        // 1. AKUN DEMO 
        // ============================================================
        User::updateOrCreate(
            ['email' => 'pemilik@froshelf.test'],
            [
                'name' => 'Ibu Shelly',
                'password' => Hash::make('password'),
                'role' => 'pemilik',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf@froshelf.test'],
            [
                'name' => 'Staf Kasir 1',
                'password' => Hash::make('password'),
                'role' => 'staf',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf2@froshelf.test'],
            [
                'name' => 'Staf Kasir 2',
                'password' => Hash::make('password'),
                'role' => 'staf',
                'email_verified_at' => now(),
            ]
        );

        // ============================================================
        // 2. DATA MASTER: KATEGORI (F-03 — Vany)
        // ============================================================
        $kategori = [
            ['nama_kategori' => 'Nugget & Sosis', 'deskripsi' => 'Produk nugget dan sosis beku'],
            ['nama_kategori' => 'Bakso & Olahan Ikan', 'deskripsi' => 'Bakso, otak-otak, dan olahan ikan'],
            ['nama_kategori' => 'Kentang & Camilan Beku', 'deskripsi' => 'Kentang goreng dan camilan beku'],
            ['nama_kategori' => 'Saus & Bumbu Gudang', 'deskripsi' => 'Saus dan bumbu di gudang kering'],
        ];
        foreach ($kategori as $k) {
            Category::updateOrCreate(
                ['nama_kategori' => $k['nama_kategori']],
                $k
            );
        }

        // ============================================================
        // 3. DATA MASTER: SUPPLIER (F-03 — Vany)
        // ============================================================
        Supplier::updateOrCreate(
            ['nama_supplier' => 'PT Sumber Pangan Beku'],
            [
                'nomor_telepon' => '081234567890',
                'produk_dipasok' => 'Nugget, Sosis, Bakso',
                'termin_pembayaran' => 'transfer',
            ]
        );

        Supplier::updateOrCreate(
            ['nama_supplier' => 'CV Laut Segar'],
            [
                'nomor_telepon' => '081298765432',
                'produk_dipasok' => 'Olahan Ikan, Otak-otak',
                'termin_pembayaran' => 'tempo',
            ]
        );

        Supplier::updateOrCreate(
            ['nama_supplier' => 'Toko Bumbu Jaya'],
            [
                'nomor_telepon' => '081211112222',
                'produk_dipasok' => 'Saus, Bumbu',
                'termin_pembayaran' => 'tunai',
            ]
        );

        // ============================================================
        // 4. DATA MASTER: CUSTOMER (F-03 — Vany)
        // ============================================================
        Customer::updateOrCreate(
            ['nama_pelanggan' => 'Ibu Siti'],
            [
                'tipe_pelanggan' => 'umum',
                'nomor_whatsapp' => '081312345678',
                'alamat_pengiriman' => 'Jl. Merdeka No. 10, Jakarta',
            ]
        );

        Customer::updateOrCreate(
            ['nama_pelanggan' => 'Reseller Berkah Jaya'],
            [
                'tipe_pelanggan' => 'reseller',
                'nomor_whatsapp' => '081398765432',
                'alamat_pengiriman' => 'Jl. Sudirman No. 25, Jakarta',
            ]
        );

        Customer::updateOrCreate(
            ['nama_pelanggan' => 'Warung Makan Pak Budi'],
            [
                'tipe_pelanggan' => 'reseller',
                'nomor_whatsapp' => '081355556666',
                'alamat_pengiriman' => 'Jl. Ahmad Yani No. 5, Jakarta',
            ]
        );

        Customer::updateOrCreate(
            ['nama_pelanggan' => 'Ibu Dewi Anggraini'],
            [
                'tipe_pelanggan' => 'umum',
                'nomor_whatsapp' => '087833445566',
                'alamat_pengiriman' => 'Jl. Tebet Barat Dalam No. 19, Jakarta Selatan',
            ]
        );

        Customer::updateOrCreate(
            ['nama_pelanggan' => 'Kedai Frozen Harapan'],
            [
                'tipe_pelanggan' => 'reseller',
                'nomor_whatsapp' => '081122334455',
                'alamat_pengiriman' => 'Jl. Boulevard Raya Blok QA3, Kelapa Gading',
            ]
        );

        Customer::updateOrCreate(
            ['nama_pelanggan' => 'Mba Rina'],
            [
                'tipe_pelanggan' => 'umum',
                'nomor_whatsapp' => '081944556677',
                'alamat_pengiriman' => 'Jl. Kemang Timur No. 14, Jakarta Selatan',
            ]
        );

        // ============================================================
        // 5. DATA MASTER: PRODUK (F-03 — Vany)
        //    ⚠️ Nama kolom harus PERSIS agar terbaca Dashboard & Transaksi
        // ============================================================
        // Ambil ID kategori berdasarkan nama (biar tidak hardcode 1,2,3,4)
        $catNugget  = Category::where('nama_kategori', 'Nugget & Sosis')->first()->id;
        $catBakso   = Category::where('nama_kategori', 'Bakso & Olahan Ikan')->first()->id;
        $catKentang = Category::where('nama_kategori', 'Kentang & Camilan Beku')->first()->id;
        $catSaus    = Category::where('nama_kategori', 'Saus & Bumbu Gudang')->first()->id;

        $produk = [
            [
                'kode_sku' => 'NGS-001', 'nama_produk' => 'Nugget Ayam 500g',
                'gambar' => 'images/storefront/nugget.jpg',
                'category_id' => $catNugget,
                'harga_normal' => 25000, 'harga_reseller' => 22000,
                'stok_saat_ini' => 50, 'stok_minimum' => 10,
                'tanggal_expired' => '2026-12-31', 'lokasi_penyimpanan' => 'Freezer 1',
            ],
            [
                'kode_sku' => 'NGS-002', 'nama_produk' => 'Nugget Sapi 500g',
                'gambar' => 'images/storefront/nugget-sapi.jpg',
                'category_id' => $catNugget,
                'harga_normal' => 30000, 'harga_reseller' => 27000,
                'stok_saat_ini' => 40, 'stok_minimum' => 10,
                'tanggal_expired' => '2026-12-30', 'lokasi_penyimpanan' => 'Freezer 1',
            ],
            [
                'kode_sku' => 'SOS-001', 'nama_produk' => 'Sosis Ayam 500g',
                'gambar' => 'images/storefront/sosis.jpg',
                'category_id' => $catNugget,
                'harga_normal' => 28000, 'harga_reseller' => 25000,
                'stok_saat_ini' => 6, 'stok_minimum' => 8,
                'tanggal_expired' => now()->addDays(12)->toDateString(), 'lokasi_penyimpanan' => 'Freezer 2',
            ],
            [
                'kode_sku' => 'BSO-001', 'nama_produk' => 'Bakso Sapi 250g',
                'gambar' => 'images/storefront/bakso.jpg',
                'category_id' => $catBakso,
                'harga_normal' => 20000, 'harga_reseller' => 18000,
                'stok_saat_ini' => 60, 'stok_minimum' => 15,
                'tanggal_expired' => now()->addDays(22)->toDateString(), 'lokasi_penyimpanan' => 'Freezer 2',
            ],
            [
                'kode_sku' => 'OTK-001', 'nama_produk' => 'Otak-otak Ikan 200g',
                'gambar' => 'images/storefront/otak.jpg',
                'category_id' => $catBakso,
                'harga_normal' => 15000, 'harga_reseller' => 13000,
                'stok_saat_ini' => 9, 'stok_minimum' => 12,
                'tanggal_expired' => now()->addDays(8)->toDateString(), 'lokasi_penyimpanan' => 'Freezer 2',
            ],
            [
                'kode_sku' => 'KNT-001', 'nama_produk' => 'Kentang Goreng 1kg',
                'gambar' => 'images/storefront/kentang.jpg',
                'category_id' => $catKentang,
                'harga_normal' => 22000, 'harga_reseller' => 19000,
                'stok_saat_ini' => 70, 'stok_minimum' => 20,
                'tanggal_expired' => '2026-12-29', 'lokasi_penyimpanan' => 'Freezer 1',
            ],
            [
                'kode_sku' => 'KNT-002', 'nama_produk' => 'Kentang Wedges 500g',
                'gambar' => 'images/storefront/wedges.jpg',
                'category_id' => $catKentang,
                'harga_normal' => 18000, 'harga_reseller' => 16000,
                'stok_saat_ini' => 55, 'stok_minimum' => 15,
                'tanggal_expired' => '2026-12-27', 'lokasi_penyimpanan' => 'Freezer 1',
            ],
            [
                'kode_sku' => 'SSS-001', 'nama_produk' => 'Saus Sambal 250ml',
                'gambar' => 'images/storefront/saus-sambal.jpg',
                'category_id' => $catSaus,
                'harga_normal' => 8000, 'harga_reseller' => 7000,
                'stok_saat_ini' => 100, 'stok_minimum' => 25,
                'tanggal_expired' => '2027-06-30', 'lokasi_penyimpanan' => 'Gudang Kering',
            ],
            [
                'kode_sku' => 'SSS-002', 'nama_produk' => 'Saus Tomat 250ml',
                'gambar' => 'images/storefront/saus-tomat.jpg',
                'category_id' => $catSaus,
                'harga_normal' => 8000, 'harga_reseller' => 7000,
                'stok_saat_ini' => 90, 'stok_minimum' => 25,
                'tanggal_expired' => '2027-06-30', 'lokasi_penyimpanan' => 'Gudang Kering',
            ],
            [
                'kode_sku' => 'BMB-001', 'nama_produk' => 'Bumbu Kaldu 100g',
                'gambar' => 'images/storefront/bumbu.jpg',
                'category_id' => $catSaus,
                'harga_normal' => 5000, 'harga_reseller' => 4000,
                'stok_saat_ini' => 120, 'stok_minimum' => 30,
                'tanggal_expired' => '2027-08-31', 'lokasi_penyimpanan' => 'Gudang Kering',
            ],
        ];

        foreach ($produk as $p) {
            Product::updateOrCreate(
                ['kode_sku' => $p['kode_sku']],
                $p
            );
        }

        // ============================================================
        // 6. DATA DUMMY TRANSAKSI 7 HARI TERAKHIR (Admin & Kasir Demo)
        // ============================================================
        $staf1 = User::where('email', 'staf@froshelf.test')->first();
        $pemilik = User::where('email', 'pemilik@froshelf.test')->first();

        $custSiti = Customer::where('nama_pelanggan', 'Ibu Siti')->first();
        $custBerkah = Customer::where('nama_pelanggan', 'Reseller Berkah Jaya')->first();
        $custBudi = Customer::where('nama_pelanggan', 'Warung Makan Pak Budi')->first();
        $custDewi = Customer::where('nama_pelanggan', 'Ibu Dewi Anggraini')->first();
        $custHarapan = Customer::where('nama_pelanggan', 'Kedai Frozen Harapan')->first();
        $custRina = Customer::where('nama_pelanggan', 'Mba Rina')->first();

        $prodMap = Product::all()->keyBy('kode_sku');

        $demoOrders = [
            // Hari ini — berbagai status (Menunggu, Siap/GoSend, Selesai, Dibatalkan)
            [
                'nomor' => 'FS-DEMO-0001', 'days_ago' => 0, 'mins_ago' => 18,
                'user_id' => null, 'customer' => $custSiti, 'kanal' => 'web',
                'metode_pengiriman' => 'ambil', 'tipe_harga' => 'normal', 'metode_bayar' => 'qris',
                'bank_tujuan' => null, 'ongkir' => 0, 'pickup_code' => 'PK-7H4K9M',
                'courier_info' => null, 'status' => 'menunggu', 'catatan' => 'Ambil jam 4 sore',
                'items' => [['NGS-001', 3], ['BSO-001', 2], ['OTK-001', 2]],
            ],
            [
                'nomor' => 'FS-DEMO-0002', 'days_ago' => 0, 'mins_ago' => 35,
                'user_id' => null, 'customer' => $custBerkah, 'kanal' => 'web',
                'metode_pengiriman' => 'gosend', 'tipe_harga' => 'reseller', 'metode_bayar' => 'transfer',
                'bank_tujuan' => 'BCA', 'ongkir' => 15000, 'pickup_code' => null,
                'courier_info' => null, 'status' => 'menunggu', 'catatan' => 'Tolong tambahkan es batu',
                'items' => [['NGS-001', 8], ['NGS-002', 6], ['KNT-001', 6]],
            ],
            [
                'nomor' => 'FS-DEMO-0003', 'days_ago' => 0, 'mins_ago' => 55,
                'user_id' => $staf1?->id, 'customer' => $custDewi, 'kanal' => 'web',
                'metode_pengiriman' => 'ambil', 'tipe_harga' => 'normal', 'metode_bayar' => 'transfer',
                'bank_tujuan' => 'Mandiri', 'ongkir' => 0, 'pickup_code' => 'PK-8M2P5Q',
                'courier_info' => null, 'status' => 'siap_diambil_dikirim', 'catatan' => null,
                'items' => [['SOS-001', 2], ['KNT-002', 3], ['SSS-001', 1]],
            ],
            [
                'nomor' => 'FS-DEMO-0004', 'days_ago' => 0, 'mins_ago' => 80,
                'user_id' => $staf1?->id, 'customer' => $custRina, 'kanal' => 'web',
                'metode_pengiriman' => 'gosend', 'tipe_harga' => 'normal', 'metode_bayar' => 'qris',
                'bank_tujuan' => null, 'ongkir' => 15000, 'pickup_code' => null,
                'courier_info' => 'GoSend - Pak Budi (B 4123 XYZ)', 'status' => 'siap_diambil_dikirim', 'catatan' => null,
                'items' => [['NGS-002', 3], ['OTK-001', 2]],
            ],
            [
                'nomor' => 'FS-DEMO-0005', 'days_ago' => 0, 'mins_ago' => 110,
                'user_id' => $staf1?->id, 'customer' => $custBudi, 'kanal' => 'toko',
                'metode_pengiriman' => null, 'tipe_harga' => 'reseller', 'metode_bayar' => 'tunai',
                'bank_tujuan' => null, 'ongkir' => 0, 'pickup_code' => null,
                'courier_info' => null, 'status' => 'selesai', 'catatan' => null,
                'items' => [['NGS-001', 6], ['BSO-001', 5], ['KNT-001', 4]],
            ],
            [
                'nomor' => 'FS-DEMO-0006', 'days_ago' => 0, 'mins_ago' => 145,
                'user_id' => $staf1?->id, 'customer' => null, 'kanal' => 'toko',
                'metode_pengiriman' => null, 'tipe_harga' => 'normal', 'metode_bayar' => 'qris',
                'bank_tujuan' => null, 'ongkir' => 0, 'pickup_code' => null,
                'courier_info' => null, 'status' => 'selesai', 'catatan' => null,
                'items' => [['NGS-001', 2], ['KNT-001', 2], ['BMB-001', 2]],
            ],
            [
                'nomor' => 'FS-DEMO-0007', 'days_ago' => 0, 'mins_ago' => 190,
                'user_id' => null, 'customer' => null, 'kanal' => 'web',
                'metode_pengiriman' => 'ambil', 'tipe_harga' => 'normal', 'metode_bayar' => 'qris',
                'bank_tujuan' => null, 'ongkir' => 0, 'pickup_code' => 'PK-9X1C3V',
                'courier_info' => null, 'status' => 'dibatalkan',
                'catatan' => 'Dibatalkan otomatis: melewati batas waktu 2 jam.',
                'items' => [['NGS-001', 3]],
            ],
            // 1–6 hari lalu (mengisi grafik tren 7 hari & laporan)
            [
                'nomor' => 'FS-DEMO-0008', 'days_ago' => 1, 'mins_ago' => 0,
                'user_id' => $staf1?->id, 'customer' => $custHarapan, 'kanal' => 'toko',
                'metode_pengiriman' => null, 'tipe_harga' => 'reseller', 'metode_bayar' => 'transfer',
                'bank_tujuan' => 'BCA', 'ongkir' => 0, 'pickup_code' => null,
                'courier_info' => null, 'status' => 'selesai', 'catatan' => null,
                'items' => [['NGS-001', 12], ['BSO-001', 10], ['KNT-001', 8]],
            ],
            [
                'nomor' => 'FS-DEMO-0009', 'days_ago' => 2, 'mins_ago' => 0,
                'user_id' => $pemilik?->id, 'customer' => $custDewi, 'kanal' => 'web',
                'metode_pengiriman' => 'gosend', 'tipe_harga' => 'normal', 'metode_bayar' => 'transfer',
                'bank_tujuan' => 'BRI', 'ongkir' => 18000, 'pickup_code' => null,
                'courier_info' => 'GoSend - Hendra', 'status' => 'selesai', 'catatan' => null,
                'items' => [['NGS-002', 5], ['SOS-001', 4], ['SSS-001', 4]],
            ],
            [
                'nomor' => 'FS-DEMO-0010', 'days_ago' => 3, 'mins_ago' => 0,
                'user_id' => $staf1?->id, 'customer' => $custSiti, 'kanal' => 'toko',
                'metode_pengiriman' => null, 'tipe_harga' => 'normal', 'metode_bayar' => 'qris',
                'bank_tujuan' => null, 'ongkir' => 0, 'pickup_code' => null,
                'courier_info' => null, 'status' => 'selesai', 'catatan' => null,
                'items' => [['NGS-001', 4], ['BSO-001', 4], ['KNT-002', 3]],
            ],
            [
                'nomor' => 'FS-DEMO-0011', 'days_ago' => 4, 'mins_ago' => 0,
                'user_id' => $pemilik?->id, 'customer' => $custBerkah, 'kanal' => 'web',
                'metode_pengiriman' => 'ambil', 'tipe_harga' => 'reseller', 'metode_bayar' => 'transfer',
                'bank_tujuan' => 'BCA', 'ongkir' => 0, 'pickup_code' => 'PK-4T6Y8U',
                'courier_info' => null, 'status' => 'selesai', 'catatan' => null,
                'items' => [['NGS-001', 15], ['NGS-002', 10], ['OTK-001', 8]],
            ],
            [
                'nomor' => 'FS-DEMO-0012', 'days_ago' => 5, 'mins_ago' => 0,
                'user_id' => $staf1?->id, 'customer' => $custBudi, 'kanal' => 'toko',
                'metode_pengiriman' => null, 'tipe_harga' => 'reseller', 'metode_bayar' => 'tunai',
                'bank_tujuan' => null, 'ongkir' => 0, 'pickup_code' => null,
                'courier_info' => null, 'status' => 'selesai', 'catatan' => null,
                'items' => [['SOS-001', 8], ['KNT-001', 10], ['SSS-002', 6]],
            ],
            [
                'nomor' => 'FS-DEMO-0013', 'days_ago' => 6, 'mins_ago' => 0,
                'user_id' => $staf1?->id, 'customer' => $custRina, 'kanal' => 'web',
                'metode_pengiriman' => 'gosend', 'tipe_harga' => 'normal', 'metode_bayar' => 'qris',
                'bank_tujuan' => null, 'ongkir' => 15000, 'pickup_code' => null,
                'courier_info' => 'GoSend - Agus', 'status' => 'selesai', 'catatan' => null,
                'items' => [['NGS-002', 4], ['BSO-001', 5], ['KNT-002', 4]],
            ],
        ];

        foreach ($demoOrders as $ord) {
            $ts = $ord['days_ago'] > 0
                ? now()->subDays($ord['days_ago'])->setTime(13, 30)
                : now()->subMinutes($ord['mins_ago']);

            $subtotal = 0;
            $lines = [];
            foreach ($ord['items'] as [$sku, $qty]) {
                $prod = $prodMap->get($sku);
                if (! $prod) {
                    continue;
                }
                $price = $ord['tipe_harga'] === 'reseller' ? (int) $prod->harga_reseller : (int) $prod->harga_normal;
                $lineSub = $price * $qty;
                $subtotal += $lineSub;
                $lines[] = [
                    'product_id' => $prod->id,
                    'qty' => $qty,
                    'harga_satuan' => $price,
                    'subtotal' => $lineSub,
                ];
            }

            $pajak = (int) round($subtotal * Transaction::TAX_RATE);
            $total = $subtotal + $pajak + (int) $ord['ongkir'];
            $paid = $ord['status'] === 'selesai' ? $total : ($ord['metode_bayar'] === 'tunai' ? 0 : $total);

            $trx = Transaction::updateOrCreate(
                ['nomor_transaksi' => $ord['nomor']],
                [
                    'tanggal' => $ts->toDateString(),
                    'user_id' => $ord['user_id'],
                    'customer_id' => $ord['customer']?->id,
                    'kanal' => $ord['kanal'],
                    'metode_pengiriman' => $ord['metode_pengiriman'],
                    'nama_pemesan' => $ord['customer']?->nama_pelanggan ?? ($ord['kanal'] === 'web' ? 'Pelanggan Online' : null),
                    'nomor_wa' => $ord['customer']?->nomor_whatsapp,
                    'alamat_pengiriman' => $ord['metode_pengiriman'] === 'gosend' ? $ord['customer']?->alamat_pengiriman : null,
                    'tipe_harga' => $ord['tipe_harga'],
                    'metode_bayar' => $ord['metode_bayar'],
                    'bank_tujuan' => $ord['bank_tujuan'],
                    'ongkir' => $ord['ongkir'],
                    'pajak' => $pajak,
                    'pickup_code' => $ord['pickup_code'],
                    'courier_info' => $ord['courier_info'],
                    'total_harga' => $total,
                    'uang_dibayar' => $paid,
                    'kembalian' => 0,
                    'status' => $ord['status'],
                    'catatan' => $ord['catatan'],
                ]
            );

            Transaction::whereKey($trx->id)->update([
                'created_at' => $ts,
                'updated_at' => $ts,
            ]);

            $trx->details()->delete();
            foreach ($lines as $line) {
                TransactionDetail::create($line + ['transaction_id' => $trx->id]);
            }
        }
    }
}
