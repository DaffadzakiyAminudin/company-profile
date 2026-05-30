<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Seal & Rubber Part', 'slug' => 'seal-rubber-part', 'description' => 'Produk seal, gasket, o-ring, membrane, dan komponen karet teknik.', 'sort_order' => 1],
            ['name' => 'Hydraulic & Pneumatic', 'slug' => 'hydraulic-pneumatic', 'description' => 'Seal dan komponen untuk sistem hidrolik serta pneumatik.', 'sort_order' => 2],
            ['name' => 'Machining & Sparepart', 'slug' => 'machining-sparepart', 'description' => 'Pengerjaan bubut, CNC, serta sparepart mesin dan kapal.', 'sort_order' => 3],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category + ['is_active' => true]);
        }
    }
}
