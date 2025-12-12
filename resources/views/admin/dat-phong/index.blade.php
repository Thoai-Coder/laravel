@extends('layouts.admin')

@section('title', 'Quản lý đặt phòng')

@section('content')
<div class="mb-4">
    <h1 class="page-title mb-0">Quản lý đặt phòng</h1>
</div>

<div class="card">
    <div class="card-header">
        <form action="{{ route('admin.dat-phong.index') }}" method="GET" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo tên khách hàng, phòng..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="trang_thai" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    <option value="cho_xac_nhan" {{ request('trang_thai') == 'cho_xac_nhan' ? 'selected' : '' }}>Chờ xác nhận</option>
                    <option value="da_xac_nhan" {{ request('trang_thai') == 'da_xac_nhan' ? 'selected' : '' }}>Đã xác nhận</option>
                    <option value="da_huy" {{ request('trang_thai') == 'da_huy' ? 'selected' : '' }}>Đã hủy</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i>Tìm
                </button>
            </div>
        </form>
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
                        <th>Số đêm</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($datPhongs as $datPhong)
                        <tr>
                            <td><strong>{{ $datPhong->ma_dat_phong }}</strong></td>
                            <td>
                                {{ $datPhong->user->ho_ten }}<br>
                                <small class="text-muted">{{ $datPhong->user->email }}</small>
                            </td>
                            <td>{{ $datPhong->phong->ten_phong }}</td>
                            <td>{{ $datPhong->ngay_nhan_phong->format('d/m/Y') }}</td>
                            <td>{{ $datPhong->ngay_tra_phong->format('d/m/Y') }}</td>
                            <td>{{ $datPhong->so_dem }} đêm</td>
                            <td><strong>{{ number_format($datPhong->tong_tien, 0, ',', '.') }} VNĐ</strong></td>
                            <td>
                                <span class="badge bg-{{ $datPhong->trang_thai_color }}">
                                    {{ $datPhong->trang_thai_text }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.dat-phong.show', $datPhong->id) }}" class="btn btn-sm btn-info" title="Xem chi tiết">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">Không tìm thấy đặt phòng nào</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($datPhongs->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $datPhongs->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
