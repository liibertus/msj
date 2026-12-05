<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('msj:about', function () {
    $this->info('Mentawai Surf Journey — Laravel 12 website and CMS.');
})->purpose('Show project information');
