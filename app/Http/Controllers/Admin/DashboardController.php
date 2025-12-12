<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Phong;
use App\Models\DatPhong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Hiển thị trang dashboard admin
     */
    public function index()
    {
        $totalRooms = Phong::count();
        $availableRooms = Phong::where('trang_thai', 'con_trong')->count();
        $totalBookings = DatPhong::count();
        $totalCustomers = User::where('vai_tro', 'customer')->count();
        
        // Thống kê đặt phòng theo trạng thái
        $bookingStats = DatPhong::select('trang_thai', DB::raw('count(*) as total'))
            ->groupBy('trang_thai')
            ->get()
            ->pluck('total', 'trang_thai');
        
        // Đặt phòng gần đây
        $recentBookings = DatPhong::with(['user', 'phong'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalRooms',
            'availableRooms',
            'totalBookings',
            'totalCustomers',
            'bookingStats',
            'recentBookings'
        ));
    }
}
