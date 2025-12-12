<?php

namespace App\Http\Controllers;

use App\Models\Phong;
use App\Models\LoaiPhong;
use App\Models\TienNghi;
use Illuminate\Http\Request;
use App\Http\Requests\TimKiemPhongRequest;

class CustomerController extends Controller
{
    /**
     * Hiển thị trang chủ với danh sách phòng
     */
    public function index(TimKiemPhongRequest $request)
    {
        $query = Phong::with(['loaiPhong', 'tienNghis']);

        // Lọc theo ngày nếu có
        if ($request->filled(['ngay_nhan_phong', 'ngay_tra_phong'])) {
            $ngayNhan = $request->ngay_nhan_phong;
            $ngayTra = $request->ngay_tra_phong;
            
            // Lọc các phòng còn trống trong khoảng thời gian
            $query->whereDoesntHave('datPhongs', function ($q) use ($ngayNhan, $ngayTra) {
                $q->whereIn('trang_thai', ['da_xac_nhan', 'dang_su_dung'])
                  ->where(function ($q) use ($ngayNhan, $ngayTra) {
                      $q->whereBetween('ngay_nhan_phong', [$ngayNhan, $ngayTra])
                        ->orWhereBetween('ngay_tra_phong', [$ngayNhan, $ngayTra])
                        ->orWhere(function ($q) use ($ngayNhan, $ngayTra) {
                            $q->where('ngay_nhan_phong', '<=', $ngayNhan)
                              ->where('ngay_tra_phong', '>=', $ngayTra);
                        });
                  });
            });
        }

        // Lọc theo số người
        if ($request->filled('so_nguoi')) {
            $query->whereHas('loaiPhong', function ($q) use ($request) {
                $q->where('suc_chua', '>=', $request->so_nguoi);
            });
        }

        // Lọc theo loại phòng
        if ($request->filled('loai_phong')) {
            $loaiPhongIds = [];
            foreach ($request->loai_phong as $loai) {
                $loaiPhong = LoaiPhong::where('ten_loai_phong', 'LIKE', "%{$loai}%")->first();
                if ($loaiPhong) {
                    $loaiPhongIds[] = $loaiPhong->id;
                }
            }
            if (!empty($loaiPhongIds)) {
                $query->whereIn('loai_phong_id', $loaiPhongIds);
            }
        }

        // Lọc theo khoảng giá
        if ($request->filled('gia_min')) {
            $query->where('gia_hien_tai', '>=', $request->gia_min);
        }
        if ($request->filled('gia_max')) {
            $query->where('gia_hien_tai', '<=', $request->gia_max);
        }

        // Lọc theo tiện nghi
        if ($request->filled('tien_nghi')) {
            foreach ($request->tien_nghi as $maTienNghi) {
                $query->whereHas('tienNghis', function ($q) use ($maTienNghi) {
                    $q->where('ma_tien_nghi', $maTienNghi);
                });
            }
        }

        // Sắp xếp
        $sapXep = $request->get('sap_xep', 'recommended');
        switch ($sapXep) {
            case 'price-low':
                $query->orderBy('gia_hien_tai', 'asc');
                break;
            case 'price-high':
                $query->orderBy('gia_hien_tai', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'recommended':
            default:
                $query->orderBy('loai_phong_id', 'asc')
                      ->orderBy('gia_hien_tai', 'asc');
                break;
        }

        // Phân trang
        $phongs = $query->paginate(12)->withQueryString();

        // Lấy dữ liệu cho filter
        $loaiPhongs = LoaiPhong::all();
        $tienNghis = TienNghi::whereIn('nhom_tien_nghi', ['co_ban', 'cao_cap', 'dac_biet'])
            ->get();

        return view('customer.home', compact('phongs', 'loaiPhongs', 'tienNghis'));
    }

    /**
     * Hiển thị chi tiết phòng
     */
    public function show($id)
    {
        $phong = Phong::with(['loaiPhong', 'tienNghis'])
            ->findOrFail($id);

        // Lấy các phòng liên quan (cùng loại)
        $phongLienQuan = Phong::with(['loaiPhong', 'tienNghis'])
            ->where('loai_phong_id', $phong->loai_phong_id)
            ->where('id', '!=', $id)
            ->conTrong()
            ->limit(3)
            ->get();

        return view('customer.room-detail', compact('phong', 'phongLienQuan'));
    }

    /**
     * API: Lấy thông tin chi tiết phòng cho modal
     */
    public function getDetailApi($id)
    {
        $phong = Phong::with(['loaiPhong', 'tienNghis'])
            ->findOrFail($id);

        return response()->json([
            'id' => $phong->id,
            'so_phong' => $phong->so_phong,
            'ten_phong' => $phong->ten_phong,
            'tang' => $phong->tang,
            'trang_thai' => $phong->trang_thai,
            'trang_thai_text' => $phong->trang_thai_text,
            'trang_thai_badge' => $phong->trang_thai_badge,
            'mo_ta' => $phong->mo_ta,
            'gia_hien_tai' => $phong->gia_hien_tai,
            'hinh_anh' => $phong->hinh_anh,
            'thu_vien_anh' => $phong->thu_vien_anh ?: [$phong->hinh_anh],
            'huong_phong' => $phong->huong_phong,
            'co_view_dep' => $phong->co_view_dep,
            'ghi_chu' => $phong->ghi_chu,
            'loai_phong' => [
                'id' => $phong->loaiPhong->id,
                'ten_loai_phong' => $phong->loaiPhong->ten_loai_phong,
                'mo_ta' => $phong->loaiPhong->mo_ta,
                'suc_chua' => $phong->loaiPhong->suc_chua,
                'dien_tich' => $phong->loaiPhong->dien_tich,
                'so_giuong' => $phong->loaiPhong->so_giuong,
                'loai_giuong' => $phong->loaiPhong->loai_giuong,
            ],
            'tien_nghis' => $phong->tienNghis->map(function($tienNghi) {
                return [
                    'id' => $tienNghi->id,
                    'ma_tien_nghi' => $tienNghi->ma_tien_nghi,
                    'ten_tien_nghi' => $tienNghi->ten_tien_nghi,
                    'nhom_tien_nghi' => $tienNghi->nhom_tien_nghi,
                ];
            }),
        ]);
    }
}
