<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /** Default: akun pelanggan aktif. */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'no_pelanggan' => 'PA-'.fake()->unique()->numerify('####'),
            'email' => fake()->unique()->safeEmail(),
            'no_hp' => fake()->numerify('08##-####-####'),
            'alamat' => 'RT '.fake()->numerify('0#').' Dusun '.fake()->randomElement(['I', 'II', 'III', 'IV']).', Desa Pulau Aro',
            'role' => 'pelanggan',
            'is_active' => true,
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role' => 'admin',
            'no_pelanggan' => null,
            'alamat' => null,
        ]);
    }

    public function nonaktif(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
