<?php

namespace Database\Seeders;

use App\Models\TienNghi;
use Illuminate\Database\Seeder;

class TienNghiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tienNghis = [
            // Tiện nghi cơ bản
            [
                'ten_tien_nghi' => 'WiFi miễn phí',
                'ma_tien_nghi' => 'wifi',
                'mo_ta' => 'Kết nối WiFi tốc độ cao miễn phí',
                'nhom_tien_nghi' => 'co_ban'
            ],
            [
                'ten_tien_nghi' => 'Điều hòa',
                'ma_tien_nghi' => 'dieu_hoa',
                'mo_ta' => 'Hệ thống điều hòa nhiệt độ',
                'nhom_tien_nghi' => 'co_ban'
            ],
            [
                'ten_tien_nghi' => 'TV',
                'ma_tien_nghi' => 'tv',
                'mo_ta' => 'TV màn hình phẳng',
                'nhom_tien_nghi' => 'co_ban'
            ],
            [
                'ten_tien_nghi' => 'Smart TV',
                'ma_tien_nghi' => 'smart_tv',
                'mo_ta' => 'TV thông minh kết nối internet',
                'nhom_tien_nghi' => 'cao_cap'
            ],
            
            // Tiện nghi cao cấp
            [
                'ten_tien_nghi' => 'Minibar',
                'ma_tien_nghi' => 'minibar',
                'mo_ta' => 'Tủ lạnh mini với đồ uống',
                'nhom_tien_nghi' => 'cao_cap'
            ],
            [
                'ten_tien_nghi' => 'Bồn tắm',
                'ma_tien_nghi' => 'bon_tam',
                'mo_ta' => 'Bồn tắm riêng biệt',
                'nhom_tien_nghi' => 'cao_cap'
            ],
            
            // Tiện nghi đặc biệt
            [
                'ten_tien_nghi' => 'Jacuzzi',
                'ma_tien_nghi' => 'jacuzzi',
                'mo_ta' => 'Bồn tắm massage Jacuzzi',
                'nhom_tien_nghi' => 'dac_biet'
            ],
            [
                'ten_tien_nghi' => 'Ăn sáng miễn phí',
                'ma_tien_nghi' => 'an_sang',
                'mo_ta' => 'Bữa sáng buffet miễn phí',
                'nhom_tien_nghi' => 'dac_biet'
            ],
            [
                'ten_tien_nghi' => 'Bàn làm việc',
                'ma_tien_nghi' => 'ban_lam_viec',
                'mo_ta' => 'Bàn làm việc và ghế ergonomic',
                'nhom_tien_nghi' => 'cao_cap'
            ],
            [
                'ten_tien_nghi' => 'Tiện nghi trẻ em',
                'ma_tien_nghi' => 'tre_em',
                'mo_ta' => 'Giường cũi, đồ chơi cho trẻ em',
                'nhom_tien_nghi' => 'dac_biet'
            ],
            
            // Tiện nghi chung của khách sạn
            [
                'ten_tien_nghi' => 'Hồ bơi',
                'ma_tien_nghi' => 'ho_boi',
                'mo_ta' => 'Hồ bơi ngoài trời',
                'nhom_tien_nghi' => 'dac_biet'
            ],
            [
                'ten_tien_nghi' => 'Phòng gym',
                'ma_tien_nghi' => 'gym',
                'mo_ta' => 'Phòng tập gym hiện đại',
                'nhom_tien_nghi' => 'dac_biet'
            ],
            [
                'ten_tien_nghi' => 'Bãi đỗ xe',
                'ma_tien_nghi' => 'bai_do_xe',
                'mo_ta' => 'Bãi đỗ xe miễn phí',
                'nhom_tien_nghi' => 'co_ban'
            ],
            [
                'ten_tien_nghi' => 'Nhà hàng',
                'ma_tien_nghi' => 'nha_hang',
                'mo_ta' => 'Nhà hàng phục vụ các món Á - Âu',
                'nhom_tien_nghi' => 'dac_biet'
            ],
        ];

        foreach ($tienNghis as $tienNghi) {
            TienNghi::create($tienNghi);
        }
    }
}
