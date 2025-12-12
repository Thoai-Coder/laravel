<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Danh sách người dùng
     */
    public function index(Request $request)
    {
        $query = User::query();
        
        // Tìm kiếm
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('ho_ten', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('so_dien_thoai', 'like', "%{$search}%");
            });
        }
        
        // Lọc theo vai trò
        if ($request->has('vai_tro') && $request->vai_tro != '') {
            $query->where('vai_tro', $request->vai_tro);
        }
        
        $users = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('admin.user.index', compact('users'));
    }

    /**
     * Form tạo người dùng mới
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Lưu người dùng mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'ho_ten' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'mat_khau' => 'required|string|min:6|confirmed',
            'vai_tro' => 'required|in:admin,manager,customer',
            'so_dien_thoai' => 'nullable|string|max:15',
            'dia_chi' => 'nullable|string|max:255',
        ]);

        User::create([
            'ho_ten' => $request->ho_ten,
            'email' => $request->email,
            'mat_khau' => Hash::make($request->mat_khau),
            'vai_tro' => $request->vai_tro,
            'so_dien_thoai' => $request->so_dien_thoai,
            'dia_chi' => $request->dia_chi,
        ]);

        return redirect()->route('admin.user.index')
            ->with('success', 'Tạo người dùng thành công');
    }

    /**
     * Form chỉnh sửa người dùng
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Cập nhật người dùng
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'ho_ten' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'mat_khau' => 'nullable|string|min:6|confirmed',
            'vai_tro' => 'required|in:admin,manager,customer',
            'so_dien_thoai' => 'nullable|string|max:15',
            'dia_chi' => 'nullable|string|max:255',
        ]);

        $data = [
            'ho_ten' => $request->ho_ten,
            'email' => $request->email,
            'vai_tro' => $request->vai_tro,
            'so_dien_thoai' => $request->so_dien_thoai,
            'dia_chi' => $request->dia_chi,
        ];

        if ($request->filled('mat_khau')) {
            $data['mat_khau'] = Hash::make($request->mat_khau);
        }

        $user->update($data);

        return redirect()->route('admin.user.index')
            ->with('success', 'Cập nhật người dùng thành công');
    }

    /**
     * Xóa người dùng
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Không cho xóa chính mình
            if ($user->id == auth()->id()) {
                return back()->with('error', 'Không thể xóa tài khoản của chính bạn');
            }
            
            // Kiểm tra xem user có đặt phòng nào không
            if ($user->datPhongs()->count() > 0) {
                return back()->with('error', 'Không thể xóa người dùng đã có lịch sử đặt phòng');
            }
            
            $user->delete();
            
            return redirect()->route('admin.user.index')
                ->with('success', 'Xóa người dùng thành công');
        } catch (\Exception $e) {
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}
