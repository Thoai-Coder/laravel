@extends('layouts.auth')

@section('title', 'Đăng Nhập')

@section('content')
<div class="auth-card">
    <div class="auth-header">
        <h2 class="auth-title">Đăng Nhập</h2>
        <p class="auth-subtitle">Chào mừng bạn trở lại!</p>
    </div>

    <form class="auth-form" method="POST" action="{{ route('login') }}">
        @csrf

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Email -->
        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                class="form-input" 
                placeholder="Nhập email của bạn"
                value="{{ old('email') }}"
                required
                autofocus
            >
        </div>

        <!-- Mật Khẩu -->
        <div class="form-group">
            <label for="mat_khau" class="form-label">Mật Khẩu</label>
            <input 
                type="password" 
                id="mat_khau" 
                name="mat_khau" 
                class="form-input" 
                placeholder="Nhập mật khẩu"
                required
            >
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-submit">
            Đăng Nhập
        </button>

        <!-- Link to Register -->
        <div class="auth-footer">
            <p class="auth-link">
                Chưa có tài khoản? 
                <a href="{{ route('register') }}" class="link-primary">Đăng ký ngay</a>
            </p>
        </div>
    </form>
</div>
@endsection
