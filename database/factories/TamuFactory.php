<?php

namespace Database\Factories;

use App\Models\Tamu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tamu>
 */
class TamuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'telepon' => '08'.fake()->numerify('##########'),
            'instansi' => fake()->randomElement([
                'Dinas Pendidikan',
                'Universitas Nusantara',
                'PT Maju Bersama',
                'Sekolah Menengah Atas 1',
                'Kantor Kelurahan',
                'Bank Daerah',
                'Komunitas Literasi',
            ]),
            'keperluan' => fake()->randomElement([
                'Menghadiri rapat koordinasi',
                'Mengurus administrasi',
                'Bertemu pimpinan untuk kerja sama',
                'Mengantar undangan kegiatan',
                'Melakukan survei lapangan',
                'Konsultasi program',
            ]),
            'bertemu_dengan' => fake()->randomElement([
                'Kepala Bagian Umum',
                'Sekretaris',
                'Kepala Dinas',
                'Manajer Operasional',
                'Staf Administrasi',
            ]),
            'tanggal_kunjungan' => fake()->dateTimeBetween('-14 days', 'now')->format('Y-m-d'),
            'catatan' => fake()->optional(0.4)->sentence(),
            'check_out_at' => null,
        ];
    }

    /**
     * Indicate that the guest has already checked out.
     */
    public function sudahPulang(): static
    {
        return $this->state(fn (): array => [
            'check_out_at' => fake()->dateTimeBetween('-2 hours', 'now'),
        ]);
    }
}
