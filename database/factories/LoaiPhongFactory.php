<?php

namespace Database\Factories;

use App\Models\LoaiPhong;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LoaiPhong>
 */
class LoaiPhongFactory extends Factory
{
    protected $model = LoaiPhong::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $loaiPhong = [
            [
                'ten' => 'Standard',
                'suc_chua' => 2,
                'dien_tich' => 25,
                'gia' => 500000,
                'giuong' => 'Giường đôi',
                'so_giuong' => 1,
            ],
            [
                'ten' => 'Deluxe',
                'suc_chua' => 3,
                'dien_tich' => 35,
                'gia' => 850000,
                'giuong' => 'Giường Queen',
                'so_giuong' => 1,
            ],
            [
                'ten' => 'Suite',
                'suc_chua' => 4,
                'dien_tich' => 50,
                'gia' => 1500000,
                'giuong' => 'Giường King',
                'so_giuong' => 1,
            ],
            [
                'ten' => 'VIP',
                'suc_chua' => 4,
                'dien_tich' => 60,
                'gia' => 2500000,
                'giuong' => 'Giường King',
                'so_giuong' => 1,
            ],
            [
                'ten' => 'Family',
                'suc_chua' => 5,
                'dien_tich' => 45,
                'gia' => 1200000,
                'giuong' => 'Giường đôi',
                'so_giuong' => 2,
            ],
            [
                'ten' => 'Executive',
                'suc_chua' => 2,
                'dien_tich' => 40,
                'gia' => 1100000,
                'giuong' => 'Giường King',
                'so_giuong' => 1,
            ],
        ];

        $randomType = fake()->randomElement($loaiPhong);

        return [
            'ten_loai_phong' => 'Phòng ' . $randomType['ten'],
            'mo_ta' => fake()->paragraph(3),
            'suc_chua' => $randomType['suc_chua'],
            'dien_tich' => $randomType['dien_tich'],
            'gia_mac_dinh' => $randomType['gia'],
            'loai_giuong' => $randomType['giuong'],
            'so_giuong' => $randomType['so_giuong'],
        ];
    }

    /**
     * Indicate that the room type is standard.
     */
    public function standard(): static
    {
        return $this->state(fn (array $attributes) => [
            'ten_loai_phong' => 'Phòng Standard',
            'mo_ta' => 'Phòng tiêu chuẩn với đầy đủ tiện nghi cơ bản, phù hợp cho 2 người',
            'suc_chua' => 2,
            'dien_tich' => 25,
            'gia_mac_dinh' => 500000,
            'loai_giuong' => 'Giường đôi',
            'so_giuong' => 1,
        ]);
    }

    /**
     * Indicate that the room type is deluxe.
     */
    public function deluxe(): static
    {
        return $this->state(fn (array $attributes) => [
            'ten_loai_phong' => 'Phòng Deluxe',
            'mo_ta' => 'Phòng cao cấp với view đẹp và không gian rộng rãi, thoải mái',
            'suc_chua' => 3,
            'dien_tich' => 35,
            'gia_mac_dinh' => 850000,
            'loai_giuong' => 'Giường Queen',
            'so_giuong' => 1,
        ]);
    }

    /**
     * Indicate that the room type is suite.
     */
    public function suite(): static
    {
        return $this->state(fn (array $attributes) => [
            'ten_loai_phong' => 'Phòng Suite',
            'mo_ta' => 'Phòng suite sang trọng với phòng khách riêng biệt và ban công',
            'suc_chua' => 4,
            'dien_tich' => 50,
            'gia_mac_dinh' => 1500000,
            'loai_giuong' => 'Giường King',
            'so_giuong' => 1,
        ]);
    }

    /**
     * Indicate that the room type is VIP.
     */
    public function vip(): static
    {
        return $this->state(fn (array $attributes) => [
            'ten_loai_phong' => 'Phòng VIP',
            'mo_ta' => 'Phòng VIP đẳng cấp với thiết kế hiện đại và dịch vụ cao cấp',
            'suc_chua' => 4,
            'dien_tich' => 60,
            'gia_mac_dinh' => 2500000,
            'loai_giuong' => 'Giường King',
            'so_giuong' => 1,
        ]);
    }
}
