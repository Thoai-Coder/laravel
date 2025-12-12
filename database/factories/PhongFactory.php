<?php

namespace Database\Factories;

use App\Models\Phong;
use App\Models\LoaiPhong;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Phong>
 */
class PhongFactory extends Factory
{
    protected $model = Phong::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tang = fake()->numberBetween(1, 10);
        $soPhong = $tang . str_pad(fake()->numberBetween(1, 20), 2, '0', STR_PAD_LEFT);

        return [
            'loai_phong_id' => LoaiPhong::factory(),
            'so_phong' => $soPhong,
            'ten_phong' => 'Phòng ' . $soPhong,
            'tang' => $tang,
            'trang_thai' => fake()->randomElement(['con_trong', 'da_dat']),
            'mo_ta' => fake()->paragraph(2),
            'gia_hien_tai' => fake()->randomElement([500000, 850000, 1200000, 1500000, 2500000]),
            'hinh_anh' => 'https://ak-d.tripcdn.com/images/200q1e000001f1rsy606E_R_300_225_R5.jpg',
            'thu_vien_anh' => [
                'https://ak-d.tripcdn.com/images/200q1e000001f1rsy606E_R_300_225_R5.jpg',
                'https://ak-d.tripcdn.com/images/200q1e000001f1rsy606E_R_300_225_R5.jpg',
            ],
        ];
    }

    /**
     * Indicate that the room is available.
     */
    public function conTrong(): static
    {
        return $this->state(fn (array $attributes) => [
            'trang_thai' => 'con_trong',
        ]);
    }

    /**
     * Indicate that the room is booked.
     */
    public function daDat(): static
    {
        return $this->state(fn (array $attributes) => [
            'trang_thai' => 'da_dat',
        ]);
    }
}
