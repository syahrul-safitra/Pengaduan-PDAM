<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_dan_cek_status_dapat_dibuka(): void
    {
        $this->get('/')->assertOk()->assertSee('Sampaikan keluhan air');
        $this->get('/cek-status')->assertOk();
    }
}
