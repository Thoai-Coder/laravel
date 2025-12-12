@extends('layouts.auth')

@section('title', 'Đăng Ký')

@section('content')
<div class="auth-card">
    <div class="auth-header">
        <h2 class="auth-title">Đăng Ký Tài Khoản</h2>
        <p class="auth-subtitle">Điền thông tin để tạo tài khoản mới</p>
    </div>

    <form class="auth-form" method="POST" action="{{ route('register') }}">
        @csrf

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Họ Tên -->
        <div class="form-group">
            <label for="ho_ten" class="form-label">Họ và Tên</label>
            <input 
                type="text" 
                id="ho_ten" 
                name="ho_ten" 
                class="form-input @error('ho_ten') is-invalid @enderror" 
                placeholder="Nhập họ và tên"
                value="{{ old('ho_ten') }}"
                required
            >
            @error('ho_ten')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                class="form-input @error('email') is-invalid @enderror" 
                placeholder="Nhập email của bạn"
                value="{{ old('email') }}"
                required
            >
            @error('email')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Số Điện Thoại -->
        <div class="form-group">
            <label for="so_dien_thoai" class="form-label">Số Điện Thoại</label>
            <input 
                type="tel" 
                id="so_dien_thoai" 
                name="so_dien_thoai" 
                class="form-input @error('so_dien_thoai') is-invalid @enderror" 
                placeholder="Nhập số điện thoại"
                value="{{ old('so_dien_thoai') }}"
            >
            @error('so_dien_thoai')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Địa Chỉ -->
        <div class="form-group">
            <label for="dia_chi" class="form-label">Địa Chỉ</label>
            <input 
                type="text" 
                id="dia_chi" 
                name="dia_chi" 
                class="form-input @error('dia_chi') is-invalid @enderror" 
                placeholder="Nhập địa chỉ"
                value="{{ old('dia_chi') }}"
            >
            @error('dia_chi')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Mật Khẩu -->
        <div class="form-group">
            <label for="mat_khau" class="form-label">Mật Khẩu</label>
            <input 
                type="password" 
                id="mat_khau" 
                name="mat_khau" 
                class="form-input @error('mat_khau') is-invalid @enderror" 
                placeholder="Nhập mật khẩu"
                required
            >
            @error('mat_khau')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Xác Nhận Mật Khẩu -->
        <div class="form-group">
            <label for="mat_khau_confirmation" class="form-label">Xác Nhận Mật Khẩu</label>
            <input 
                type="password" 
                id="mat_khau_confirmation" 
                name="mat_khau_confirmation" 
                class="form-input" 
                placeholder="Nhập lại mật khẩu"
                required
            >
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-submit">
            Đăng Ký
        </button>

        <!-- Link to Login -->
        <div class="auth-footer">
            <p class="auth-link">
                Đã có tài khoản? 
                <a href="{{ route('login') }}" class="link-primary">Đăng nhập ngay</a>
            </p>
        </div>
    </form>
</div>
@endsection
