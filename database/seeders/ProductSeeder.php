<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [

            [
                'category' => 'Seal & Rubber Part',
                'name' => 'Rubber Gasket',
                'slug' => 'rubber-gasket',
                'tag' => 'Custom seal statis',
                'short_description' => 'Gasket karet custom untuk menutup celah antar komponen dan membantu mencegah kebocoran pada sistem industri.',
                'description' => 'Gasket karet custom untuk menutup celah antar komponen dan membantu mencegah kebocoran pada sistem industri. Produk dapat disesuaikan berdasarkan sampel, gambar kerja, ukuran, material, media kerja, tekanan, dan temperatur penggunaan.',
                'specs' => ['Bentuk mengikuti sampel atau drawing', 'Material sesuai media dan temperatur', 'Cocok untuk flange, pintu oven, cold storage'],
                'image_path' => 'images/products/rubber-gasket.svg',
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'category' => 'Seal & Rubber Part',
                'name' => 'O-Ring',
                'slug' => 'o-ring',
                'tag' => 'Seal ekonomis & fleksibel',
                'short_description' => 'O-ring untuk aplikasi seal statis maupun dinamis pada sistem hidrolik, pneumatik, cairan, gas, dan kimia tertentu.',
                'description' => 'O-ring untuk aplikasi seal statis maupun dinamis pada sistem hidrolik, pneumatik, cairan, gas, dan kimia tertentu. Produk dapat disesuaikan berdasarkan sampel, gambar kerja, ukuran, material, media kerja, tekanan, dan temperatur penggunaan.',
                'specs' => ['Ukuran standar atau custom', 'Pilihan material NBR, HNBR, Viton, dan lainnya', 'Dapat dibuat berdasarkan sampel'],
                'image_path' => 'images/products/o-ring.svg',
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'category' => 'Hydraulic & Pneumatic',
                'name' => 'Rotary Seal',
                'slug' => 'rotary-seal',
                'tag' => 'Shaft & oil seal',
                'short_description' => 'Rotary seal untuk mencegah kebocoran pada shaft yang berputar, termasuk kebutuhan oil seal dan aplikasi berkecepatan tinggi.',
                'description' => 'Rotary seal untuk mencegah kebocoran pada shaft yang berputar, termasuk kebutuhan oil seal dan aplikasi berkecepatan tinggi. Produk dapat disesuaikan berdasarkan sampel, gambar kerja, ukuran, material, media kerja, tekanan, dan temperatur penggunaan.',
                'specs' => ['Tahan gesekan dan pelumas', 'Cengkeraman bibir seal presisi', 'Dapat disesuaikan dengan shaft dan media'],
                'image_path' => 'images/products/rotary-seal.svg',
                'sort_order' => 3,
                'is_featured' => true,
            ],
            [
                'category' => 'Hydraulic & Pneumatic',
                'name' => 'Metal Rod Wiper Seal',
                'slug' => 'metal-rod-wiper-seal',
                'tag' => 'Hydraulic rod protection',
                'short_description' => 'Wiper seal untuk menjaga area rod dari kotoran dan membantu mempertahankan performa sistem hidrolik atau pneumatik.',
                'description' => 'Wiper seal untuk menjaga area rod dari kotoran dan membantu mempertahankan performa sistem hidrolik atau pneumatik. Produk dapat disesuaikan berdasarkan sampel, gambar kerja, ukuran, material, media kerja, tekanan, dan temperatur penggunaan.',
                'specs' => ['Material rubber NBR/HNBR sesuai kebutuhan', 'Tingkat kekerasan dapat disesuaikan', 'Untuk repair maupun penggantian part'],
                'image_path' => 'images/products/metal-rod-wiper-seal.svg',
                'sort_order' => 4,
                'is_featured' => true,
            ],
            [
                'category' => 'Seal & Rubber Part',
                'name' => 'Seal Valve',
                'slug' => 'seal-valve',
                'tag' => 'Solusi valve bocor',
                'short_description' => 'Seal valve membantu menutup celah agar aliran cairan pada valve/kran tetap terkontrol dan tidak bocor.',
                'description' => 'Seal valve membantu menutup celah agar aliran cairan pada valve/kran tetap terkontrol dan tidak bocor. Produk dapat disesuaikan berdasarkan sampel, gambar kerja, ukuran, material, media kerja, tekanan, dan temperatur penggunaan.',
                'specs' => ['Alternatif lebih hemat daripada ganti valve unit', 'Dibuat mengikuti bentuk seal lama', 'Material menyesuaikan media kerja'],
                'image_path' => 'images/products/seal-valve.svg',
                'sort_order' => 5,
                'is_featured' => true,
            ],
            [
                'category' => 'Seal & Rubber Part',
                'name' => 'Rubber Membrane',
                'slug' => 'rubber-membrane',
                'tag' => 'Diaphragm custom',
                'short_description' => 'Membrane atau diaphragm karet untuk aplikasi valve, sensor, blower, dan sistem yang membutuhkan penerusan tekanan antar ruang.',
                'description' => 'Membrane atau diaphragm karet untuk aplikasi valve, sensor, blower, dan sistem yang membutuhkan penerusan tekanan antar ruang. Produk dapat disesuaikan berdasarkan sampel, gambar kerja, ukuran, material, media kerja, tekanan, dan temperatur penggunaan.',
                'specs' => ['Dapat memakai lapisan penguat', 'Elastis dan tahan sobek', 'Material menyesuaikan kondisi ekstrem'],
                'image_path' => 'images/products/rubber-membrane.svg',
                'sort_order' => 6,
                'is_featured' => true,
            ],
            [
                'category' => 'Seal & Rubber Part',
                'name' => 'V-Ring',
                'slug' => 'v-ring',
                'tag' => 'Seal fluida & pelumas',
                'short_description' => 'V-ring sebagai penghalang keluar-masuknya cairan, fluida proses, maupun pelumas pada konstruksi alat dan mesin.',
                'description' => 'V-ring sebagai penghalang keluar-masuknya cairan, fluida proses, maupun pelumas pada konstruksi alat dan mesin. Produk dapat disesuaikan berdasarkan sampel, gambar kerja, ukuran, material, media kerja, tekanan, dan temperatur penggunaan.',
                'specs' => ['Material NBR, HNBR, Viton, dan lainnya', 'Dapat dibuat sesuai ukuran', 'Cocok untuk maintenance mesin'],
                'image_path' => 'images/products/v-ring.svg',
                'sort_order' => 7,
                'is_featured' => true,
            ],
            [
                'category' => 'Seal & Rubber Part',
                'name' => 'Rubber Coupling',
                'slug' => 'rubber-coupling',
                'tag' => 'Peredam torsi',
                'short_description' => 'Karet coupling untuk meredam hentakan pada sambungan dua shaft dan membantu menyalurkan gerak atau torsi dengan stabil.',
                'description' => 'Karet coupling untuk meredam hentakan pada sambungan dua shaft dan membantu menyalurkan gerak atau torsi dengan stabil. Produk dapat disesuaikan berdasarkan sampel, gambar kerja, ukuran, material, media kerja, tekanan, dan temperatur penggunaan.',
                'specs' => ['Jenis menyesuaikan tipe coupling', 'Berdasarkan sampel atau spesifikasi', 'Untuk mesin produksi dan perawatan pabrik'],
                'image_path' => 'images/products/rubber-coupling.svg',
                'sort_order' => 8,
                'is_featured' => true,
            ],
            [
                'category' => 'Machining & Sparepart',
                'name' => 'Spring / Per',
                'slug' => 'spring-per',
                'tag' => 'Pegas custom',
                'short_description' => 'Pembuatan spring atau pegas tarik dan tekan dengan berbagai ukuran serta bahan sesuai kebutuhan industri.',
                'description' => 'Pembuatan spring atau pegas tarik dan tekan dengan berbagai ukuran serta bahan sesuai kebutuhan industri. Produk dapat disesuaikan berdasarkan sampel, gambar kerja, ukuran, material, media kerja, tekanan, dan temperatur penggunaan.',
                'specs' => ['Pegas tarik dan tekan', 'Ukuran custom', 'Material menyesuaikan aplikasi'],
                'image_path' => 'images/products/spring-per.svg',
                'sort_order' => 9,
                'is_featured' => false,
            ],
            [
                'category' => 'Machining & Sparepart',
                'name' => 'Filter Kapal',
                'slug' => 'filter-kapal',
                'tag' => 'Sparepart mesin kapal',
                'short_description' => 'Pembuatan kebutuhan sparepart mesin kapal dan body kapal berdasarkan contoh agar menjadi alternatif yang ekonomis.',
                'description' => 'Pembuatan kebutuhan sparepart mesin kapal dan body kapal berdasarkan contoh agar menjadi alternatif yang ekonomis. Produk dapat disesuaikan berdasarkan sampel, gambar kerja, ukuran, material, media kerja, tekanan, dan temperatur penggunaan.',
                'specs' => ['Bisa dibuat dari sampel part lama', 'Untuk mesin dan body kapal', 'Fokus pada presisi dan efisiensi biaya'],
                'image_path' => 'images/products/filter-kapal.svg',
                'sort_order' => 10,
                'is_featured' => false,
            ],
            [
                'category' => 'Machining & Sparepart',
                'name' => 'Pengerjaan Mesin Bubut',
                'slug' => 'mesin-bubut',
                'tag' => 'Machining & CNC',
                'short_description' => 'Jasa pengerjaan bubut untuk komponen presisi seperti flange, pin drat, poros, bushing, pulley, sprocket, dan part mekanik.',
                'description' => 'Jasa pengerjaan bubut untuk komponen presisi seperti flange, pin drat, poros, bushing, pulley, sprocket, dan part mekanik. Produk dapat disesuaikan berdasarkan sampel, gambar kerja, ukuran, material, media kerja, tekanan, dan temperatur penggunaan.',
                'specs' => ['Pengerjaan part besi, baja, dan logam lain', 'Repair atau pembuatan baru', 'Dukungan teknisi dan operator berpengalaman'],
                'image_path' => 'images/products/mesin-bubut.svg',
                'sort_order' => 11,
                'is_featured' => true,
            ],
        ];

        foreach ($products as $item) {
            $category = Category::where('name', $item['category'])->first();
            Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $category?->id,
                    'name' => $item['name'],
                    'tag' => $item['tag'],
                    'short_description' => $item['short_description'],
                    'description' => $item['description'],
                    'specs' => $item['specs'],
                    'image_path' => $item['image_path'],
                    'sort_order' => $item['sort_order'],
                    'is_featured' => $item['is_featured'],
                    'is_active' => true,
                ]
            );
        }
    }
}
