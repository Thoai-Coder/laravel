@extends('layouts.admin')

@section('title', 'Chi tiết đặt phòng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">Chi tiết đặt phòng #{{ $datPhong->ma_dat_phong }}</h1>
    <a href="{{ route('admin.dat-phong.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Quay lại
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-info-circle me-2"></i>Thông tin đặt phòng
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Mã đặt phòng:</strong><br>
                        <span class="text-primary">{{ $datPhong->ma_dat_phong }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong>Trạng thái:</strong><br>
                        <span class="badge bg-{{ $datPhong->trang_thai_color }}">
                            {{ $datPhong->trang_thai_text }}
                        </span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Ngày nhận phòng:</strong><br>
                        {{ $datPhong->ngay_nhan_phong->format('d/m/Y') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Ngày trả phòng:</strong><br>
                        {{ $datPhong->ngay_tra_phong->format('d/m/Y') }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Số đêm:</strong><br>
                        {{ $datPhong->so_dem }} đêm
                    </div>
                    <div class="col-md-6">
                        <strong>Số người:</strong><br>
                        {{ $datPhong->so_nguoi }} người
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Giá phòng/đêm:</strong><br>
                        {{ number_format($datPhong->gia_phong, 0, ',', '.') }} VNĐ
                    </div>
                    <div class="col-md-6">
                        <strong>Tổng tiền:</strong><br>
                        <span class="text-success fw-bold">{{ number_format($datPhong->tong_tien, 0, ',', '.') }} VNĐ</span>
                    </div>
                </div>

                @if($datPhong->yeu_cau_dac_biet)
                    <div class="mb-3">
                        <strong>Yêu cầu đặc biệt:</strong><br>
                        <p class="text-muted mb-0">{{ $datPhong->yeu_cau_dac_biet }}</p>
                    </div>
                @endif

                @if($datPhong->ghi_chu_nhan_vien)
                    <div class="mb-3">
                        <strong>Ghi chú nhân viên:</strong><br>
                        <p class="text-muted mb-0">{{ $datPhong->ghi_chu_nhan_vien }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-bed me-2"></i>Thông tin phòng
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Tên phòng:</strong><br>
                        {{ $datPhong->phong->ten_phong }}
                    </div>
                    <div class="col-md-6">
                        <strong>Số phòng:</strong><br>
                        {{ $datPhong->phong->so_phong }}
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <strong>Loại phòng:</strong><br>
                        {{ $datPhong->phong->loaiPhong->ten_loai ?? 'N/A' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Tầng:</strong><br>
                        {{ $datPhong->phong->tang ?? 'N/A' }}
                    </div>
                </div>

                @if($datPhong->phong->tienNghis->count() > 0)
                    <div class="mt-3">
                        <strong>Tiện nghi:</strong><br>
                        <div class="mt-2">
                            @foreach($datPhong->phong->tienNghis as $tienNghi)
                                <span class="badge bg-secondary me-1 mb-1">
                                    <i class="{{ $tienNghi->icon ?? 'fas fa-check' }} me-1"></i>
                                    {{ $tienNghi->ten_tien_nghi }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-user me-2"></i>Thông tin khách hàng
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Họ tên:</strong><br>
                    {{ $datPhong->user->ho_ten }}
                </div>
                <div class="mb-3">
                    <strong>Email:</strong><br>
                    <a href="mailto:{{ $datPhong->user->email }}">{{ $datPhong->user->email }}</a>
                </div>
                <div class="mb-3">
                    <strong>Số điện thoại:</strong><br>
                    {{ $datPhong->user->so_dien_thoai ?? 'N/A' }}
                </div>
                <div class="mb-0">
                    <strong>Địa chỉ:</strong><br>
                    {{ $datPhong->user->dia_chi ?? 'N/A' }}
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-cog me-2"></i>Cập nhật trạng thái
            </div>
            <div class="card-body">
                <form action="{{ route('admin.dat-phong.update-status', $datPhong->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="trang_thai" class="form-select" required>
                            <option value="cho_xac_nhan" {{ $datPhong->trang_thai == 'cho_xac_nhan' ? 'selected' : '' }}>Chờ xác nhận</option>
                            <option value="da_xac_nhan" {{ $datPhong->trang_thai == 'da_xac_nhan' ? 'selected' : '' }}>Đã xác nhận</option>
                            <option value="da_huy" {{ $datPhong->trang_thai == 'da_huy' ? 'selected' : '' }}>Đã hủy</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-2"></i>Cập nhật
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
