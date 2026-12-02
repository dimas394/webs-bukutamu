<?php

namespace Tests\Feature;

use App\Models\Tamu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_statistics_and_recent_guests(): void
    {
        $admin = User::factory()->create();

        Tamu::factory()->create([
            'nama' => 'Tamu Hari Ini',
            'tanggal_kunjungan' => today(),
            'check_out_at' => null,
        ]);

        Tamu::factory()->sudahPulang()->create([
            'nama' => 'Tamu Sudah Pulang',
            'tanggal_kunjungan' => today(),
        ]);

        Tamu::factory()->create([
            'nama' => 'Tamu Bulan Lalu',
            'tanggal_kunjungan' => today()->subMonth(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Selamat datang, '.$admin->name);
        $response->assertSee('Kunjungan Terbaru');
        $response->assertSee('Tamu Hari Ini');
        $response->assertSee('Tamu Sudah Pulang');
        $response->assertSee('Tamu Bulan Lalu');
    }
}
