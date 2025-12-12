@extends('layouts.admin')

@section('title', 'Tạo đặt phòng mới')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">Tạo đặt phòng mới</h1>
    <a href="{{ route('admin.dat-phong.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Quay lại
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.dat-phong.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="user_id" class="form-label">Khách hàng <span class="text-danger">*</span></label>
                    <select class="form-select @error('user_id') is-invalid @enderror" 
                            id="user_id" name="user_id" required>
                        <option value="">-- Chọn khách hàng --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->ho_ten }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="phong_id" class="form-label">Phòng <span class="text-danger">*</span></label>
                    <select class="form-select @error('phong_id') is-invalid @enderror" 
                            id="phong_id" name="phong_id" required>
                        <option value="">-- Chọn phòng --</option>
                        @foreach($phongs as $phong)
                            <option value="{{ $phong->id }}" {{ old('phong_id') == $phong->id ? 'selected' : '' }}>
                                {{ $phong->ten_phong }} - {{ number_format($phong->gia_hien_tai, 0, ',', '.') }} VNĐ/đêm
                            </option>
                        @endforeach
                    </select>
                    @error('phong_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="ngay_nhan_phong" class="form-label">Ngày nhận phòng <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('ngay_nhan_phong') is-invalid @enderror" 
                           id="ngay_nhan_phong" name="ngay_nhan_phong" value="{{ old('ngay_nhan_phong') }}" required>
                    @error('ngay_nhan_phong')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="ngay_tra_phong" class="form-label">Ngày trả phòng <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('ngay_tra_phong') is-invalid @enderror" 
                           id="ngay_tra_phong" name="ngay_tra_phong" value="{{ old('ngay_tra_phong') }}" required>
                    @error('ngay_tra_phong')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="so_nguoi" class="form-label">Số người <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('so_nguoi') is-invalid @enderror" 
                           id="so_nguoi" name="so_nguoi" value="{{ old('so_nguoi', 1) }}" min="1" required>
                    @error('so_nguoi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="yeu_cau_dac_biet" class="form-label">Yêu cầu đặc biệt</label>
                <textarea class="form-control @error('yeu_cau_dac_biet') is-invalid @enderror" 
                          id="yeu_cau_dac_biet" name="yeu_cau_dac_biet" rows="3">{{ old('yeu_cau_dac_biet') }}</textarea>
                @error('yeu_cau_dac_biet')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Tạo đặt phòng
                </button>
                <a href="{{ route('admin.dat-phong.index') }}" class="btn btn-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection
