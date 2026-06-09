<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // ========== DRY CONTAINER ==========
            [
                'name'        => 'Dry Container 20 Feet Standard',
                'category'    => 'Dry Container',
                'description' => 'Container kering standar 20 feet (TEU) cocok untuk pengiriman general cargo, penyimpanan barang kering, dan konstruksi basecamp. Material baja corten anti karat dengan lantai kayu multiplex kuat.',
                'price'       => 28000000,
                'specs'       => '20ft, 33m³, 22 Ton Kapasitas',
                'image_path'  => null,
                'is_active'   => true,
            ],
            [
                'name'        => 'Dry Container 40 Feet High Cube',
                'category'    => 'Dry Container',
                'description' => 'Container 40 feet High Cube dengan ketinggian interior lebih tinggi (2.7m) dibanding standar. Ideal untuk volume cargo besar, furniture, atau showroom portable.',
                'price'       => 52000000,
                'specs'       => '40ft HC, 76m³, 26.5 Ton Kapasitas',
                'image_path'  => null,
                'is_active'   => true,
            ],
            [
                'name'        => 'Dry Container 10 Feet Mini',
                'category'    => 'Dry Container',
                'description' => 'Container mini 10 feet yang ringkas dan fleksibel. Sangat cocok untuk kebutuhan penyimpanan area terbatas, booth, atau guard post.',
                'price'       => 16500000,
                'specs'       => '10ft, 15m³, 11 Ton Kapasitas',
                'image_path'  => null,
                'is_active'   => true,
            ],

            // ========== MODIFIKASI ==========
            [
                'name'        => 'Container Office 20ft Deluxe',
                'category'    => 'Modifikasi',
                'description' => 'Container dimodifikasi menjadi ruang kantor profesional lengkap dengan AC split, plafon gypsum, instalasi listrik lengkap, lantai vinyl, jendela kaca tempered, dan pintu aluminium. Siap huni.',
                'price'       => 75000000,
                'specs'       => '20ft, AC Split, Vinyl Floor, CCTV Ready',
                'image_path'  => null,
                'is_active'   => true,
            ],
            [
                'name'        => 'Container Pos Satpam / Guardhouse',
                'category'    => 'Modifikasi',
                'description' => 'Container guardhouse yang dirancang untuk pos keamanan dengan jendela sliding, exhaust fan, colokan listrik, dan cat eksterior premium. Bisa custom ukuran dan warna.',
                'price'       => 22000000,
                'specs'       => '8ft, Jendela Sliding, Exhaust Fan',
                'image_path'  => null,
                'is_active'   => true,
            ],
            [
                'name'        => 'Container Klinik / Medical Unit',
                'category'    => 'Modifikasi',
                'description' => 'Unit medis portable berbasis container dengan standar higienitas tinggi. Dilengkapi dinding FRP mudah dibersihkan, pencahayaan medis, wastafel stainless, dan AC medis grade.',
                'price'       => 145000000,
                'specs'       => '20ft, FRP Wall, Medical AC, Wastafel',
                'image_path'  => null,
                'is_active'   => true,
            ],
            [
                'name'        => 'Container Kantin / Dapur Portable',
                'category'    => 'Modifikasi',
                'description' => 'Container dimodifikasi sebagai fasilitas dapur dan kantin untuk basecamp proyek. Dilengkapi exhaust hood, meja kerja stainless, rak penyimpanan, dan sistem ventilasi premium.',
                'price'       => 88000000,
                'specs'       => '20ft, Exhaust Hood, Stainless Counter',
                'image_path'  => null,
                'is_active'   => true,
            ],
            [
                'name'        => 'Container Mess / Asrama 20ft',
                'category'    => 'Modifikasi',
                'description' => 'Hunian container untuk akomodasi karyawan di area proyek. Tersedia konfigurasi 4–6 tempat tidur dengan lemari built-in, AC, ventilasi dan sistem pencahayaan LED lengkap.',
                'price'       => 95000000,
                'specs'       => '20ft, 4-6 Bed, AC, LED Lighting',
                'image_path'  => null,
                'is_active'   => true,
            ],

            // ========== KNOCK DOWN ==========
            [
                'name'        => 'Bangunan Knock Down Tipe Standar',
                'category'    => 'Knock Down',
                'description' => 'Bangunan knock down sistem bongkar pasang cepat berbahan baja ringan dan panel dinding sandwich. Cocok untuk kantor darurat, basecamp proyek, atau kios komersial. Pemasangan hanya 1-3 hari.',
                'price'       => 65000000,
                'specs'       => '6x4m, Sandwich Panel, 1-3 Hari Pasang',
                'image_path'  => null,
                'is_active'   => true,
            ],
            [
                'name'        => 'Bangunan Knock Down 2 Lantai',
                'category'    => 'Knock Down',
                'description' => 'Struktur knock down dua lantai untuk kebutuhan kantor berlantai dua atau hunian bertingkat. Struktur baja galvanis ringan dengan sistem interlocking untuk kestabilan maksimal.',
                'price'       => 185000000,
                'specs'       => '6x5m per lantai, 2 Lantai, Galvanis',
                'image_path'  => null,
                'is_active'   => true,
            ],
            [
                'name'        => 'Toilet Portable Knock Down',
                'category'    => 'Knock Down',
                'description' => 'Unit toilet portable knock down dengan sistem plumbing lengkap. Tersedia single atau double unit, dinding HDPE anti bakteri, dan atap polycarbonate UV resistant.',
                'price'       => 12500000,
                'specs'       => '1.2x1.2m, HDPE Panel, Single Unit',
                'image_path'  => null,
                'is_active'   => true,
            ],

            // ========== REEFER CONTAINER ==========
            [
                'name'        => 'Reefer Container 20ft Cold Storage',
                'category'    => 'Reefer',
                'description' => 'Container pendingin 20 feet dengan sistem refrigerasi Carrier atau Thermo King. Suhu dapat dikontrol dari -25°C hingga +25°C. Cocok untuk penyimpanan makanan, farmasi, atau produk sensitif suhu.',
                'price'       => 185000000,
                'specs'       => '20ft, -25°C ~ +25°C, Carrier/TK',
                'image_path'  => null,
                'is_active'   => true,
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->updateOrInsert(
                ['name' => $product['name']],
                array_merge($product, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        $this->command->info('✅ ' . count($products) . ' produk berhasil di-seed!');
    }
}
