<?php

namespace Database\Seeders;

use App\Models\Phong;
use App\Models\LoaiPhong;
use App\Models\TienNghi;
use Illuminate\Database\Seeder;

class PhongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $loaiPhongs = LoaiPhong::all();
        
        if ($loaiPhongs->isEmpty()) {
            $this->command->error('Vui lòng chạy LoaiPhongSeeder trước!');
            return;
        }

        // Tạo phòng cho mỗi tầng (1-5)
        for ($tang = 1; $tang <= 5; $tang++) {
            // Mỗi tầng có 10 phòng
            for ($stt = 1; $stt <= 10; $stt++) {
                $soPhong = $tang . str_pad($stt, 2, '0', STR_PAD_LEFT);
                
                // Random loại phòng
                $loaiPhong = $loaiPhongs->random();
                
                // Tạo phòng
                $phong = Phong::create([
                    'loai_phong_id' => $loaiPhong->id,
                    'so_phong' => $soPhong,
                    'ten_phong' => 'Phòng ' . $soPhong,
                    'tang' => $tang,
                    'trang_thai' => 'con_trong',
                    'mo_ta' => $loaiPhong->mo_ta,
                    'gia_hien_tai' => $loaiPhong->gia_mac_dinh,
                    'hinh_anh' => 'https://ak-d.tripcdn.com/images/200q1e000001f1rsy606E_R_300_225_R5.jpg',
                    'thu_vien_anh' => [
                        'https://ak-d.tripcdn.com/images/200q1e000001f1rsy606E_R_300_225_R5.jpg',
                        'https://ak-d.tripcdn.com/images/200q1e000001f1rsy606E_R_300_225_R5.jpg',
                        'https://ak-d.tripcdn.com/images/200q1e000001f1rsy606E_R_300_225_R5.jpg',
                    ]
                ]);

                // Gắn tiện nghi cho phòng
                $this->attachTienNghi($phong, $loaiPhong);
            }
        }

        $this->command->info('Đã tạo ' . Phong::count() . ' phòng');
    }

    /**
     * Gắn tiện nghi cho phòng dựa trên loại phòng
     */
    private function attachTienNghi(Phong $phong, LoaiPhong $loaiPhong)
    {
        // Tiện nghi cơ bản cho tất cả phòng
        $tienNghiCoBan = TienNghi::whereIn('ma_tien_nghi', ['wifi', 'dieu_hoa', 'tv'])->pluck('id');
        
        foreach ($tienNghiCoBan as $tienNghiId) {
            $phong->tienNghis()->attach($tienNghiId, ['so_luong' => 1]);
        }

        // Tiện nghi theo loại phòng
        switch ($loaiPhong->ten_loai_phong) {
            case 'Phòng Standard':
                // Chỉ có tiện nghi cơ bản
                break;
                
            case 'Phòng Deluxe':
                $tienNghis = TienNghi::whereIn('ma_tien_nghi', ['smart_tv', 'minibar'])->pluck('id');
                foreach ($tienNghis as $tienNghiId) {
                    $phong->tienNghis()->attach($tienNghiId, ['so_luong' => 1]);
                }
                break;
                
            case 'Phòng Suite':
                $tienNghis = TienNghi::whereIn('ma_tien_nghi', ['smart_tv', 'minibar', 'bon_tam'])->pluck('id');
                foreach ($tienNghis as $tienNghiId) {
                    $phong->tienNghis()->attach($tienNghiId, ['so_luong' => 1]);
                }
                break;
                
            case 'Phòng VIP':
                $tienNghis = TienNghi::whereIn('ma_tien_nghi', ['smart_tv', 'minibar', 'jacuzzi', 'an_sang'])->pluck('id');
                foreach ($tienNghis as $tienNghiId) {
                    $phong->tienNghis()->attach($tienNghiId, ['so_luong' => 1]);
                }
                break;
                
            case 'Phòng Family':
                $tienNghis = TienNghi::whereIn('ma_tien_nghi', ['smart_tv', 'tre_em'])->pluck('id');
                foreach ($tienNghis as $tienNghiId) {
                    $phong->tienNghis()->attach($tienNghiId, ['so_luong' => 1]);
                }
                break;
                
            case 'Phòng Executive':
                $tienNghis = TienNghi::whereIn('ma_tien_nghi', ['smart_tv', 'minibar', 'ban_lam_viec'])->pluck('id');
                foreach ($tienNghis as $tienNghiId) {
                    $phong->tienNghis()->attach($tienNghiId, ['so_luong' => 1]);
                }
                break;
        }
    }
}
