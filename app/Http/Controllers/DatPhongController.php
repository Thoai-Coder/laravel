<?php

namespace App\Http\Controllers;

use App\Models\DatPhong;
use App\Models\Phong;
use App\Http\Requests\DatPhongRequest;
use App\Services\DatPhongService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DatPhongController extends Controller
{
    protected $datPhongService;

    public function __construct(DatPhongService $datPhongService)
    {
        $this->datPhongService = $datPhongService;
    }

    /**
     * Hiển thị form đặt phòng
     */
    public function create($phongId)
    {
        $phong = Phong::with(['loaiPhong', 'tienNghis'])
            ->findOrFail($phongId);

        return view('customer.booking-form', compact('phong'));
    }

    /**
     * Xử lý đặt phòng
     */
    public function store(DatPhongRequest $request)
    {
        try {
            $phong = Phong::findOrFail($request->phong_id);

            // Kiểm tra phòng có khả dụng không
            if (!$this->datPhongService->kiemTraPhongKhaDung(
                $request->phong_id,
                $request->ngay_nhan_phong,
                $request->ngay_tra_phong
            )) {
                return back()
                    ->withInput()
                    ->with('error', 'Phòng đã được đặt trong khoảng thời gian này!');
            }

            // Tính chi phí
            $chiPhi = $this->datPhongService->tinhChiPhi(
                $phong,
                $request->ngay_nhan_phong,
                $request->ngay_tra_phong
            );

            // Chuẩn bị dữ liệu đặt phòng
            $datPhongData = array_merge([
                'user_id' => Auth::id(),
                'phong_id' => $request->phong_id,
                'ngay_nhan_phong' => $request->ngay_nhan_phong,
                'ngay_tra_phong' => $request->ngay_tra_phong,
                'so_nguoi' => $request->so_nguoi,
                'trang_thai' => 'cho_xac_nhan',
                'yeu_cau_dac_biet' => $request->yeu_cau_dac_biet,
                'da_thanh_toan' => false,
            ], $chiPhi);

            // Tạo đặt phòng
            $datPhong = $this->datPhongService->taoDatPhong($datPhongData);

            // Gửi email xác nhận (optional)
            // $this->datPhongService->guiEmailXacNhan($datPhong);

            return redirect()
                ->route('dat-phong.show', $datPhong->id)
                ->with('success', 'Đặt phòng thành công! Mã đặt phòng: ' . $datPhong->ma_dat_phong);

        } catch (\Exception $e) {
            Log::error('Lỗi đặt phòng: ' . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi đặt phòng. Vui lòng thử lại!');
        }
    }

    /**
     * Hiển thị chi tiết đặt phòng
     */
    public function show($id)
    {
        $datPhong = DatPhong::with(['phong.loaiPhong', 'phong.tienNghis', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('customer.booking-detail', compact('datPhong'));
    }

    /**
     * Danh sách đặt phòng của user
     */
    public function index()
    {
        $datPhongs = DatPhong::with(['phong.loaiPhong'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('customer.my-bookings', compact('datPhongs'));
    }

    /**
     * Hủy đặt phòng
     */
    public function cancel($id)
    {
        try {
            $datPhong = DatPhong::where('user_id', Auth::id())
                ->findOrFail($id);

            // Chỉ cho phép hủy nếu đang chờ xác nhận hoặc đã xác nhận
            if (!in_array($datPhong->trang_thai, ['cho_xac_nhan', 'da_xac_nhan'])) {
                return back()->with('error', 'Không thể hủy đặt phòng này!');
            }

            // Tính tiền hoàn trả
            $tienHoanTra = $this->datPhongService->tinhTienHoanTra($datPhong);

            // Hủy đặt phòng
            $this->datPhongService->huyDatPhong($datPhong);

            $message = 'Đã hủy đặt phòng thành công!';
            if ($tienHoanTra > 0) {
                $message .= ' Số tiền hoàn trả: ' . number_format($tienHoanTra, 0, ',', '.') . ' VNĐ';
            }

            return back()->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Lỗi hủy đặt phòng: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra khi hủy đặt phòng!');
        }
    }

    /**
     * Đánh giá đặt phòng
     */
    public function rate(Request $request, $id)
    {
        $request->validate([
            'danh_gia' => 'required|integer|min:1|max:5',
            'nhan_xet' => 'nullable|string|max:2000',
        ]);

        $datPhong = DatPhong::where('user_id', Auth::id())
            ->where('trang_thai', 'hoan_thanh')
            ->findOrFail($id);

        $datPhong->update([
            'danh_gia' => $request->danh_gia,
            'nhan_xet' => $request->nhan_xet,
            'ngay_danh_gia' => now(),
        ]);

        return back()->with('success', 'Cảm ơn bạn đã đánh giá!');
    }
}
