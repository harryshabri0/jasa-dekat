<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads_with_core_marketplace_sections(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Cari jasa lokal terpercaya tanpa ribet.')
            ->assertSee('Diagnosa Masalah')
            ->assertSee('Smart Match JasaDekat')
            ->assertSee('Kategori populer')
            ->assertSee('Booking jasa dalam tiga langkah.')
            ->assertSee('assets/images/jasadekat-hero.png')
            ->assertSee('assets/images/categories/servis-elektronik.png')
            ->assertSee('assets/css/jasadekat-ui.css')
            ->assertSee('https://www.googletagmanager.com/gtag/js?id=G-5VYL2565HT')
            ->assertSee("gtag('config', 'G-5VYL2565HT'", false)
            ->assertSee('motion-reveal');
    }
}
