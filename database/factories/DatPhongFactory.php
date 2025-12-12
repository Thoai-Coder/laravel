<?php

namespace Database\Factories;

use App\Models\DatPhong;
use App\Models\User;
use App\Models\Phong;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DatPhong>
 */
class DatPhongFactory extends Factory
{
    protected $model = DatPhong::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $ngayNhan = fake()->dateTimeBetween('now', '+30 days');
        $soDem = fake()->numberBetween(1, 7);
        $ngayTra = (clone $ngayNhan)->modify("+{$soDem} days");
        
        $giaPhong = fake()->randomElement([500000, 850000, 1200000, 1500000, 2500000]);
        $tongTien = $giaPhong * $soDem;
        $tienDatCoc = $tongTien * 0.3; // 30% đặt cọc
        $conLai = $tongTien - $tienDatCoc;

        return [
            'user_id' => User::factory(),
            'phong_id' => Phong::factory(),
            'ma_dat_phong' => 'DP' . date('Ymd') . strtoupper(fake()->bothify('??????')),
            'ngay_nhan_phong' => $ngayNhan,
            'ngay_tra_phong' => $ngayTra,
            'so_dem' => $soDem,
            'so_nguoi' => fake()->numberBetween(1, 4),
            'gia_phong' => $giaPhong,
            'tong_tien' => $tongTien,
            'tien_dat_coc' => $tienDatCoc,
            'con_lai' => $conLai,
            'trang_thai' => fake()->randomElement(['cho_xac_nhan', 'da_xac_nhan', 'dang_su_dung', 'hoan_thanh']),
            'yeu_cau_dac_biet' => fake()->optional()->sentence(),
            'da_thanh_toan' => fake()->boolean(50),
        ];
    }

    /**
     * Indicate that the booking is pending confirmation.
     */
    public function choXacNhan(): static
    {
        return $this->state(fn (array $attributes) => [
            'trang_thai' => 'cho_xac_nhan',
            'da_thanh_toan' => false,
        ]);
    }

    /**
     * Indicate that the booking is confirmed.
     */
    public function daXacNhan(): static
    {
        return $this->state(fn (array $attributes) => [
            'trang_thai' => 'da_xac_nhan',
        ]);
    }

    /**
     * Indicate that the booking is completed.
     */
    public function hoanThanh(): static
    {
        return $this->state(fn (array $attributes) => [
            'trang_thai' => 'hoan_thanh',
            'da_thanh_toan' => true,
        ]);
    }
}
