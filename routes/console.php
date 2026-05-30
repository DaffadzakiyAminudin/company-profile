<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('cvass:info', function () {
    $this->info('Website Laravel CV Anugerah Sukses Sejahtera siap digunakan.');
})->purpose('Menampilkan info aplikasi CVASS');
