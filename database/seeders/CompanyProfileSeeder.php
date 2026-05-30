<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'CV Anugerah Sukses Sejahtera',
                'brand_name' => 'Bengkel Seal Surabaya',
                'subtitle' => 'Bengkel Seal & Sparepart Karet Teknik',
                'description' => 'CV Anugerah Sukses Sejahtera melayani produksi dan modifikasi sparepart karet teknik, hydraulic seal, pneumatic seal, mechanical seal, o-ring, rubber gasket, serta pengerjaan bubut untuk kebutuhan industri dan kapal.',
                'address' => 'Ketintang Barat 3 No. 182, Surabaya',
                'city' => 'Surabaya',
                'phone' => '08xx-xxxx-xxxx',
                'whatsapp' => '6280000000000',
                'email' => 'info@domain-anda.com',
                'maps_url' => 'https://maps.google.com/?q=Ketintang+Barat+3+No.+182+Surabaya',
                'business_hours' => 'Senin - Sabtu, 08.00 - 17.00 WIB',
                'founded_year' => 2007,
                'meta_title' => 'CV Anugerah Sukses Sejahtera | Bengkel Seal Surabaya',
                'meta_description' => 'Produksi dan modifikasi sparepart karet teknik, hydraulic seal, pneumatic seal, o-ring, gasket, mechanical seal, dan jasa bubut di Surabaya.',
            ]
        );
    }
}
