<?php

namespace Tests\Feature;

use App\Models\Tamu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TamuManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
    }

    /**
     * @return array<string, string>
     */
    private function dataTamu(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'telepon' => '081234567890',
            'instansi' => 'Dinas Pendidikan',
            'keperluan' => 'Menghadiri rapat koordinasi',
            'bertemu_dengan' => 'Kepala Bagian Umum',
            'tanggal_kunjungan' => now()->format('Y-m-d'),
            'catatan' => 'Membawa surat tugas.',
        ], $overrides);
    }

    public function test_guest_is_redirected_from_guest_list(): void
    {
        $response = $this->get(route('admin.tamu.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_see_guest_list(): void
    {
        $tamu = Tamu::factory()->create(['nama' => 'Siti Aminah']);

        $response = $this->actingAs($this->admin)->get(route('admin.tamu.index'));

        $response->assertOk();
        $response->assertSee('Siti Aminah');
        $response->assertSee($tamu->instansi);
    }

    public function test_admin_can_see_create_guest_form(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.tamu.create'));

        $response->assertOk();
        $response->assertSee('Tambah Data Tamu');
        $response->assertSee('Ingin Bertemu Dengan');
    }

    public function test_admin_can_see_guest_detail(): void
    {
        $tamu = Tamu::factory()->create(['nama' => 'Detail Tamu']);

        $response = $this->actingAs($this->admin)->get(route('admin.tamu.show', $tamu));

        $response->assertOk();
        $response->assertSee('Detail Tamu');
        $response->assertSee($tamu->keperluan);
    }

    public function test_admin_can_see_edit_guest_form(): void
    {
        $tamu = Tamu::factory()->create(['nama' => 'Tamu Diedit']);

        $response = $this->actingAs($this->admin)->get(route('admin.tamu.edit', $tamu));

        $response->assertOk();
        $response->assertSee('Edit Data Tamu');
        $response->assertSee($tamu->nama);
    }

    public function test_admin_can_create_a_guest(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.tamu.store'), $this->dataTamu());

        $response->assertRedirect(route('admin.tamu.index'));
        $response->assertSessionHas('sukses');
        $this->assertDatabaseHas('tamu', [
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'instansi' => 'Dinas Pendidikan',
        ]);
    }

    public function test_guest_creation_requires_all_mandatory_fields(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.tamu.store'), []);

        $response->assertSessionHasErrors([
            'nama',
            'telepon',
            'instansi',
            'keperluan',
            'bertemu_dengan',
            'tanggal_kunjungan',
        ]);
    }

    public function test_guest_creation_rejects_invalid_email(): void
    {
        $response = $this->actingAs($this->admin)->post(
            route('admin.tamu.store'),
            $this->dataTamu(['email' => 'bukan-email']),
        );

        $response->assertSessionHasErrors('email');
    }

    public function test_admin_can_update_a_guest(): void
    {
        $tamu = Tamu::factory()->create();

        $response = $this->actingAs($this->admin)->put(
            route('admin.tamu.update', $tamu),
            $this->dataTamu(['nama' => 'Nama Diperbarui']),
        );

        $response->assertRedirect(route('admin.tamu.show', $tamu));
        $response->assertSessionHas('sukses');
        $this->assertDatabaseHas('tamu', [
            'id' => $tamu->id,
            'nama' => 'Nama Diperbarui',
        ]);
    }

    public function test_admin_can_mark_guest_as_checked_out(): void
    {
        $tamu = Tamu::factory()->create(['check_out_at' => null]);

        $response = $this->actingAs($this->admin)->post(route('admin.tamu.checkout', $tamu));

        $response->assertRedirect();
        $response->assertSessionHas('sukses');
        $this->assertNotNull($tamu->fresh()->check_out_at);
    }

    public function test_admin_can_search_guests_by_name(): void
    {
        Tamu::factory()->create(['nama' => 'Andi Wijaya']);
        Tamu::factory()->create(['nama' => 'Rina Kartika']);

        $response = $this->actingAs($this->admin)->get(route('admin.tamu.index', ['q' => 'Andi']));

        $response->assertOk();
        $response->assertSee('Andi Wijaya');
        $response->assertDontSee('Rina Kartika');
    }

    public function test_admin_can_filter_guests_by_status(): void
    {
        Tamu::factory()->create(['nama' => 'Masih Hadir', 'check_out_at' => null]);
        Tamu::factory()->sudahPulang()->create(['nama' => 'Sudah Pulang']);

        $response = $this->actingAs($this->admin)->get(
            route('admin.tamu.index', ['status' => 'pulang']),
        );

        $response->assertOk();
        $response->assertSee('Sudah Pulang');
        $response->assertDontSee('Masih Hadir');
    }

    public function test_admin_can_delete_a_guest(): void
    {
        $tamu = Tamu::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('admin.tamu.destroy', $tamu));

        $response->assertRedirect(route('admin.tamu.index'));
        $response->assertSessionHas('sukses');
        $this->assertDatabaseMissing('tamu', ['id' => $tamu->id]);
    }

    public function test_admin_can_export_guests_as_csv(): void
    {
        Tamu::factory()->create(['nama' => 'Tamu Ekspor']);

        $response = $this->actingAs($this->admin)->get(route('admin.tamu.export'));

        $response->assertOk();
        $response->assertDownload();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Tamu Ekspor', $response->streamedContent());
    }
}
