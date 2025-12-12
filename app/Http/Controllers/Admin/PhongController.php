<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Phong;
use App\Models\LoaiPhong;
use App\Models\TienNghi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PhongController extends Controller
{
    /**
     * Danh sách phòng
     */
    public function index(Request $request)
    {
        $query = Phong::with('loaiPhong');
        
        // Tìm kiếm
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('ten_phong', 'like', "%{$search}%")
                  ->orWhere('so_phong', 'like', "%{$search}%");
            });
        }
        
        // Lọc theo trạng thái
        if ($request->has('trang_thai') && $request->trang_thai != '') {
            $query->where('trang_thai', $request->trang_thai);
        }
        
        // Lọc theo loại phòng
        if ($request->has('loai_phong_id') && $request->loai_phong_id != '') {
            $query->where('loai_phong_id', $request->loai_phong_id);
        }
        
        $phongs = $query->orderBy('so_phong')->paginate(15);
        $loaiPhongs = LoaiPhong::all();
        
        return view('admin.phong.index', compact('phongs', 'loaiPhongs'));
    }

    /**
     * Form tạo phòng mới
     */
    public function create()
    {
        $loaiPhongs = LoaiPhong::all();
        $tienNghis = TienNghi::all();
        
        return view('admin.phong.create', compact('loaiPhongs', 'tienNghis'));
    }

    /**
     * Lưu phòng mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'loai_phong_id' => 'required|exists:loai_phong,id',
            'so_phong' => 'required|string|max:10|unique:phong',
            'ten_phong' => 'required|string|max:255',
            'gia_hien_tai' => 'required|numeric|min:0',
            'tang' => 'nullable|integer',
            'trang_thai' => 'required|in:con_trong,da_dat',
            'mo_ta' => 'nullable|string',
            'tien_nghis' => 'nullable|array',
            'tien_nghis.*' => 'exists:tien_nghi,id',
        ]);

        DB::beginTransaction();
        try {
            $phong = Phong::create($request->only([
                'loai_phong_id',
                'so_phong',
                'ten_phong',
                'gia_hien_tai',
                'tang',
                'trang_thai',
                'mo_ta'
            ]));

            // Gắn tiện nghi
            if ($request->has('tien_nghis')) {
                $phong->tienNghis()->sync($request->tien_nghis);
            }

            DB::commit();
            return redirect()->route('admin.phong.index')
                ->with('success', 'Tạo phòng thành công');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Form chỉnh sửa phòng
     */
    public function edit($id)
    {
        $phong = Phong::with('tienNghis')->findOrFail($id);
        $loaiPhongs = LoaiPhong::all();
        $tienNghis = TienNghi::all();
        
        return view('admin.phong.edit', compact('phong', 'loaiPhongs', 'tienNghis'));
    }

    /**
     * Cập nhật phòng
     */
    public function update(Request $request, $id)
    {
        $phong = Phong::findOrFail($id);
        
        $request->validate([
            'loai_phong_id' => 'required|exists:loai_phong,id',
            'so_phong' => 'required|string|max:10|unique:phong,so_phong,' . $id,
            'ten_phong' => 'required|string|max:255',
            'gia_hien_tai' => 'required|numeric|min:0',
            'tang' => 'nullable|integer',
            'trang_thai' => 'required|in:con_trong,da_dat',
            'mo_ta' => 'nullable|string',
            'tien_nghis' => 'nullable|array',
            'tien_nghis.*' => 'exists:tien_nghi,id',
        ]);

        DB::beginTransaction();
        try {
            $phong->update($request->only([
                'loai_phong_id',
                'so_phong',
                'ten_phong',
                'gia_hien_tai',
                'tang',
                'trang_thai',
                'mo_ta'
            ]));

            // Cập nhật tiện nghi
            if ($request->has('tien_nghis')) {
                $phong->tienNghis()->sync($request->tien_nghis);
            } else {
                $phong->tienNghis()->detach();
            }

            DB::commit();
            return redirect()->route('admin.phong.index')
                ->with('success', 'Cập nhật phòng thành công');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Xóa phòng
     */
    public function destroy($id)
    {
        try {
            $phong = Phong::findOrFail($id);
            
            // Kiểm tra xem phòng có đặt phòng nào không
            if ($phong->datPhongs()->count() > 0) {
                return back()->with('error', 'Không thể xóa phòng đã có lịch sử đặt phòng');
            }
            
            $phong->tienNghis()->detach();
            $phong->delete();
            
            return redirect()->route('admin.phong.index')
                ->with('success', 'Xóa phòng thành công');
        } catch (\Exception $e) {
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}
