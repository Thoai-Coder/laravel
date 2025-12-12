<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DatPhong;
use App\Models\Phong;
use App\Models\User;
use Illuminate\Http\Request;

class DatPhongController extends Controller
{
    /**
     * Danh sách đặt phòng
     */
    public function index(Request $request)
    {
        $query = DatPhong::with(['user', 'phong']);
        
        // Tìm kiếm
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($mainQuery) use ($search) {
                $mainQuery->whereHas('user', function($q) use ($search) {
                    $q->where('ho_ten', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('phong', function($q) use ($search) {
                    $q->where('ten_phong', 'like', "%{$search}%")
                      ->orWhere('so_phong', 'like', "%{$search}%");
                });
            });
        }
        
        // Lọc theo trạng thái
        if ($request->has('trang_thai') && $request->trang_thai != '') {
            $query->where('trang_thai', $request->trang_thai);
        }
        
        $datPhongs = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('admin.dat-phong.index', compact('datPhongs'));
    }

    /**
     * Chi tiết đặt phòng
     */
    public function show($id)
    {
        $datPhong = DatPhong::with(['user', 'phong.loaiPhong', 'phong.tienNghis'])
            ->findOrFail($id);
        
        return view('admin.dat-phong.show', compact('datPhong'));
    }

    /**
     * Cập nhật trạng thái đặt phòng
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'trang_thai' => 'required|in:cho_xac_nhan,da_xac_nhan,dang_su_dung,hoan_thanh,da_huy',
        ]);

        $datPhong = DatPhong::findOrFail($id);
        $oldStatus = $datPhong->trang_thai;
        $datPhong->trang_thai = $request->trang_thai;
        
        // Cập nhật thanh toán nếu hoàn thành
        if ($request->trang_thai == 'hoan_thanh') {
            $datPhong->da_thanh_toan = true;
            $datPhong->ngay_thanh_toan = now();
        }
        
        $datPhong->save();

        // Cập nhật trạng thái phòng
        if ($request->trang_thai == 'hoan_thanh' || $request->trang_thai == 'da_huy') {
            $datPhong->phong->update(['trang_thai' => 'con_trong']);
        } elseif ($request->trang_thai == 'da_xac_nhan' || $request->trang_thai == 'dang_su_dung') {
            $datPhong->phong->update(['trang_thai' => 'da_dat']);
        }

        return back()->with('success', 'Cập nhật trạng thái thành công');
    }
}
