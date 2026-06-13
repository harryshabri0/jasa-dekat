<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:jasadekat', function (): void {
    $this->info('JasaDekat marketplace is ready to build.');
})->purpose('Show JasaDekat project information');

