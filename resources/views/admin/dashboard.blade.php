@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1 class="page-title">Dashboard</h1>

<!-- Stats Cards -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card info">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-uppercase text-info fw-bold mb-1" style="font-size: 0.7rem;">
                            Tổng số phòng
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">{{ $totalRooms }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bed fa-2x text-info opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card success">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-uppercase text-success fw-bold mb-1" style="font-size: 0.7rem;">
                            Phòng còn trống
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">{{ $availableRooms }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-door-open fa-2x text-success opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card warning">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-uppercase text-warning fw-bold mb-1" style="font-size: 0.7rem;">
                            Tổng đặt phòng
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">{{ $totalBookings }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-check fa-2x text-warning opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card danger">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-uppercase text-danger fw-bold mb-1" style="font-size: 0.7rem;">
                            Khách hàng
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">{{ $totalCustomers }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-danger opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Booking Statistics -->
    <div class="col-lg-12 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-pie me-2"></i>Thống kê đặt phòng theo trạng thái
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tbody>
                        <tr>
                            <td><span class="badge bg-warning">Chờ xác nhận</span></td>
                            <td class="text-end fw-bold">{{ $bookingStats['cho_xac_nhan'] ?? 0 }}</td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-info">Đã xác nhận</span></td>
                            <td class="text-end fw-bold">{{ $bookingStats['da_xac_nhan'] ?? 0 }}</td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-danger">Đã hủy</span></td>
                            <td class="text-end fw-bold">{{ $bookingStats['da_huy'] ?? 0 }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-list me-2"></i>Đặt phòng gần đây</span>
        <a href="{{ route('admin.dat-phong.index') }}" class="btn btn-sm btn-primary">Xem tất cả</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Mã đặt phòng</th>
                        <th>Khách hàng</th>
                        <th>Phòng</th>
                        <th>Ngày nhận</th>
                        <th>Ngày trả</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBookings as $booking)
                        <tr>
                            <td><strong>{{ $booking->ma_dat_phong }}</strong></td>
                            <td>{{ $booking->user->ho_ten }}</td>
                            <td>{{ $booking->phong->ten_phong }}</td>
                            <td>{{ $booking->ngay_nhan_phong->format('d/m/Y') }}</td>
                            <td>{{ $booking->ngay_tra_phong->format('d/m/Y') }}</td>
                            <td><strong>{{ number_format($booking->tong_tien, 0, ',', '.') }} VNĐ</strong></td>
                            <td>
                                <span class="badge bg-{{ $booking->trang_thai_color }}">
                                    {{ $booking->trang_thai_text }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.dat-phong.show', $booking->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Chưa có đặt phòng nào</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
