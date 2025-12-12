<?php

namespace Database\Seeders;

use App\Models\LoaiPhong;
use Illuminate\Database\Seeder;

class LoaiPhongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $loaiPhongs = [
            [
                'ten_loai_phong' => 'Phòng Standard',
                'mo_ta' => 'Phòng tiêu chuẩn với đầy đủ tiện nghi cơ bản, phù hợp cho 2 người',
                'suc_chua' => 2,
                'dien_tich' => 25.00,
                'gia_mac_dinh' => 500000.00,
                'loai_giuong' => 'Giường đôi',
                'so_giuong' => 1
            ],
            [
                'ten_loai_phong' => 'Phòng Deluxe',
                'mo_ta' => 'Phòng cao cấp với view đẹp và không gian rộng rãi, thoải mái',
                'suc_chua' => 3,
                'dien_tich' => 35.00,
                'gia_mac_dinh' => 850000.00,
                'loai_giuong' => 'Giường Queen',
                'so_giuong' => 1
            ],
            [
                'ten_loai_phong' => 'Phòng Suite',
                'mo_ta' => 'Phòng suite sang trọng với phòng khách riêng biệt và ban công',
                'suc_chua' => 4,
                'dien_tich' => 50.00,
                'gia_mac_dinh' => 1500000.00,
                'loai_giuong' => 'Giường King',
                'so_giuong' => 1
            ],
            [
                'ten_loai_phong' => 'Phòng VIP',
                'mo_ta' => 'Phòng VIP đẳng cấp với thiết kế hiện đại và dịch vụ cao cấp',
                'suc_chua' => 4,
                'dien_tich' => 60.00,
                'gia_mac_dinh' => 2500000.00,
                'loai_giuong' => 'Giường King',
                'so_giuong' => 1
            ],
            [
                'ten_loai_phong' => 'Phòng Family',
                'mo_ta' => 'Phòng gia đình rộng rãi, lý tưởng cho gia đình có trẻ em',
                'suc_chua' => 5,
                'dien_tich' => 45.00,
                'gia_mac_dinh' => 1200000.00,
                'loai_giuong' => 'Giường đôi',
                'so_giuong' => 2
            ],
            [
                'ten_loai_phong' => 'Phòng Executive',
                'mo_ta' => 'Phòng dành cho doanh nhân với không gian làm việc riêng',
                'suc_chua' => 2,
                'dien_tich' => 40.00,
                'gia_mac_dinh' => 1100000.00,
                'loai_giuong' => 'Giường King',
                'so_giuong' => 1
            ],
        ];

        foreach ($loaiPhongs as $loaiPhong) {
            LoaiPhong::create($loaiPhong);
        }
    }
}
