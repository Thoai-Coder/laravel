@extends('layouts.admin')

@section('title', 'Chỉnh sửa người dùng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">Chỉnh sửa người dùng</h1>
    <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Quay lại
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="ho_ten" class="form-label">Họ tên <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('ho_ten') is-invalid @enderror" 
                           id="ho_ten" name="ho_ten" value="{{ old('ho_ten', $user->ho_ten) }}" required>
                    @error('ho_ten')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="mat_khau" class="form-label">Mật khẩu mới</label>
                    <input type="password" class="form-control @error('mat_khau') is-invalid @enderror" 
                           id="mat_khau" name="mat_khau">
                    <small class="text-muted">Để trống nếu không muốn thay đổi mật khẩu</small>
                    @error('mat_khau')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="mat_khau_confirmation" class="form-label">Xác nhận mật khẩu mới</label>
                    <input type="password" class="form-control" 
                           id="mat_khau_confirmation" name="mat_khau_confirmation">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="vai_tro" class="form-label">Vai trò <span class="text-danger">*</span></label>
                    <select class="form-select @error('vai_tro') is-invalid @enderror" 
                            id="vai_tro" name="vai_tro" required>
                        <option value="admin" {{ old('vai_tro', $user->vai_tro) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="manager" {{ old('vai_tro', $user->vai_tro) == 'manager' ? 'selected' : '' }}>Manager</option>
                        <option value="customer" {{ old('vai_tro', $user->vai_tro) == 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                    @error('vai_tro')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="so_dien_thoai" class="form-label">Số điện thoại</label>
                    <input type="text" class="form-control @error('so_dien_thoai') is-invalid @enderror" 
                           id="so_dien_thoai" name="so_dien_thoai" value="{{ old('so_dien_thoai', $user->so_dien_thoai) }}">
                    @error('so_dien_thoai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="dia_chi" class="form-label">Địa chỉ</label>
                <textarea class="form-control @error('dia_chi') is-invalid @enderror" 
                          id="dia_chi" name="dia_chi" rows="3">{{ old('dia_chi', $user->dia_chi) }}</textarea>
                @error('dia_chi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Cập nhật
                </button>
                <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection
