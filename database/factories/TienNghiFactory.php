<?php

namespace Database\Factories;

use App\Models\TienNghi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TienNghi>
 */
class TienNghiFactory extends Factory
{
    protected $model = TienNghi::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ten_tien_nghi' => fake()->randomElement(['WiFi', 'Điều hòa', 'TV', 'Minibar']),
            'ma_tien_nghi' => fake()->unique()->slug(2),
            'mo_ta' => fake()->sentence(),
            'nhom_tien_nghi' => fake()->randomElement(['co_ban', 'cao_cap', 'dac_biet']),
        ];
    }
}
