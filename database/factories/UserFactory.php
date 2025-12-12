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
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ho_ten' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'mat_khau' => static::$password ??= Hash::make('password'),
            'vai_tro' => fake()->randomElement(['admin', 'manager', 'customer']),
            'dia_chi' => fake()->address(),
            'so_dien_thoai' => fake()->numerify('09########'), // Format: 09xxxxxxxx
        ];
    }
}
