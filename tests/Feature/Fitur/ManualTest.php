<?php

namespace Tests\Feature\Fitur;

use Database\Seeders\SliderSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FITUR ANGGOTA 3 — Panel slider manual.
 */
class ManualTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SliderSeeder::class]);
    }

    public function test_editor_menampilkan_mode_manual(): void
    {
        $this->get('/editor')->assertOk()->assertSee('data-mode="manual"', false)->assertSee('Simpan preset');
    }
}
