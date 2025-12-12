<?php

namespace App\Services;

use App\Models\DatPhong;
use App\Models\Phong;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DatPhongService
{
    /**
     * Tính toán chi phí đặt phòng
     */
    public function tinhChiPhi(Phong $phong, string $ngayNhan, string $ngayTra): array
    {
        $ngayNhanPhong = Carbon::parse($ngayNhan);
        $ngayTraPhong = Carbon::parse($ngayTra);
        
        $soDem = $ngayNhanPhong->diffInDays($ngayTraPhong);
        $giaPhong = $phong->gia_hien_tai;
        $tongTien = $giaPhong * $soDem;
        $tienDatCoc = $tongTien * 0.3; // 30% đặt cọc
        $conLai = $tongTien - $tienDatCoc;

        return [
            'so_dem' => $soDem,
            'gia_phong' => $giaPhong,
            'tong_tien' => $tongTien,
            'tien_dat_coc' => $tienDatCoc,
            'con_lai' => $conLai,
        ];
    }

    /**
     * Tạo đặt phòng mới
     */
    public function taoDatPhong(array $data): DatPhong
    {
        return DB::transaction(function () use ($data) {
            // Tạo đặt phòng
            $datPhong = DatPhong::create($data);

            // Cập nhật trạng thái phòng
            $phong = Phong::find($data['phong_id']);
            if ($phong) {
                $phong->update(['trang_thai' => 'da_dat']);
            }

            return $datPhong;
        });
    }

    /**
     * Kiểm tra phòng có khả dụng trong khoảng thời gian không
     */
    public function kiemTraPhongKhaDung(int $phongId, string $ngayNhan, string $ngayTra): bool
    {
        $phong = Phong::find($phongId);
        
        if (!$phong) {
            return false;
        }

        return $phong->isTrongTrongKhoang($ngayNhan, $ngayTra);
    }

    /**
     * Hủy đặt phòng
     */
    public function huyDatPhong(DatPhong $datPhong): bool
    {
        return DB::transaction(function () use ($datPhong) {
            // Cập nhật trạng thái đặt phòng
            $datPhong->update(['trang_thai' => 'da_huy']);

            // Cập nhật lại trạng thái phòng
            $phong = $datPhong->phong;
            
            // Kiểm tra xem có booking nào khác đang active không
            $hasActiveBooking = DatPhong::where('phong_id', $phong->id)
                ->whereIn('trang_thai', ['da_xac_nhan', 'dang_su_dung'])
                ->where('id', '!=', $datPhong->id)
                ->exists();

            if (!$hasActiveBooking) {
                $phong->update(['trang_thai' => 'con_trong']);
            }

            return true;
        });
    }

    /**
     * Xác nhận đặt phòng
     */
    public function xacNhanDatPhong(DatPhong $datPhong): bool
    {
        return $datPhong->xacNhan();
    }

    /**
     * Check-in
     */
    public function checkIn(DatPhong $datPhong): bool
    {
        return DB::transaction(function () use ($datPhong) {
            $result = $datPhong->checkIn();
            
            if ($result) {
                // Cập nhật trạng thái phòng
                $datPhong->phong->update(['trang_thai' => 'dang_su_dung']);
            }
            
            return $result;
        });
    }

    /**
     * Check-out
     */
    public function checkOut(DatPhong $datPhong): bool
    {
        return DB::transaction(function () use ($datPhong) {
            $result = $datPhong->checkOut();
            
            if ($result) {
                // Cập nhật trạng thái phòng
                $phong = $datPhong->phong;
                
                // Kiểm tra có booking nào khác đang chờ không
                $hasNextBooking = DatPhong::where('phong_id', $phong->id)
                    ->where('trang_thai', 'da_xac_nhan')
                    ->where('ngay_nhan_phong', '<=', now()->addDay())
                    ->exists();

                if (!$hasNextBooking) {
                    $phong->update(['trang_thai' => 'con_trong']);
                } else {
                    $phong->update(['trang_thai' => 'da_dat']);
                }
            }
            
            return $result;
        });
    }

    /**
     * Tính tiền hoàn trả khi hủy phòng
     */
    public function tinhTienHoanTra(DatPhong $datPhong): float
    {
        $ngayNhan = Carbon::parse($datPhong->ngay_nhan_phong);
        $ngayHienTai = Carbon::now();
        $soNgayConLai = $ngayHienTai->diffInDays($ngayNhan);

        // Chính sách hoàn tiền
        if ($soNgayConLai >= 7) {
            // Hủy trước 7 ngày: Hoàn 100% tiền cọc
            return (float) $datPhong->tien_dat_coc;
        } elseif ($soNgayConLai >= 3) {
            // Hủy trước 3-6 ngày: Hoàn 50% tiền cọc
            return (float) ($datPhong->tien_dat_coc * 0.5);
        } else {
            // Hủy trong 3 ngày: Không hoàn tiền
            return 0.0;
        }
    }

    /**
     * Lấy thống kê đặt phòng của user
     */
    public function thongKeDatPhongCuaUser(int $userId): array
    {
        $tongDatPhong = DatPhong::where('user_id', $userId)->count();
        $choXacNhan = DatPhong::where('user_id', $userId)->choXacNhan()->count();
        $daXacNhan = DatPhong::where('user_id', $userId)->daXacNhan()->count();
        $hoanThanh = DatPhong::where('user_id', $userId)->hoanThanh()->count();
        $daHuy = DatPhong::where('user_id', $userId)->where('trang_thai', 'da_huy')->count();
        
        $tongChiTieu = DatPhong::where('user_id', $userId)
            ->whereIn('trang_thai', ['hoan_thanh'])
            ->sum('tong_tien');

        return [
            'tong_dat_phong' => $tongDatPhong,
            'cho_xac_nhan' => $choXacNhan,
            'da_xac_nhan' => $daXacNhan,
            'hoan_thanh' => $hoanThanh,
            'da_huy' => $daHuy,
            'tong_chi_tieu' => $tongChiTieu,
        ];
    }

    /**
     * Gửi email xác nhận đặt phòng
     */
    public function guiEmailXacNhan(DatPhong $datPhong): void
    {
        // TODO: Implement email notification
        // Mail::to($datPhong->email)->send(new DatPhongXacNhan($datPhong));
    }

    /**
     * Gửi email nhắc nhở check-in
     */
    public function guiEmailNhacNhoCheckIn(DatPhong $datPhong): void
    {
        // TODO: Implement email reminder
        // Mail::to($datPhong->email)->send(new NhacNhoCheckIn($datPhong));
    }
}
