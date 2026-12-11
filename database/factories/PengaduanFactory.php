<?php

namespace Database\Factories;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pengaduan>
 */
class PengaduanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode' => 'ADU-'.now()->format('Ymd').'-'.fake()->unique()->numerify('9##'),
            'user_id' => User::factory(),
            'kategori' => fake()->randomElement(array_keys(Pengaduan::KATEGORI)),
            'judul' => fake()->sentence(4),
            'deskripsi' => fake()->paragraph(),
            'lokasi' => 'RT 01 Dusun I, Desa Pulau Aro',
            'status' => 'menunggu',
        ];
    }
}
