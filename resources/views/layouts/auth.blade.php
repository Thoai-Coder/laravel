<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Quản Lý Khách Sạn</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}"?v={{ time() }}">
</head>
<body>
    <div class="auth-container">
        <!-- Cột 1: Background Image -->
        <div class="auth-image">
            <div class="overlay">
                <h1 class="welcome-text">Chào Mừng Đến Với</h1>
                <h2 class="brand-name">Hệ Thống Quản Lý Khách Sạn</h2>
            </div>
        </div>

        <!-- Cột 2: Form -->
        <div class="auth-form-container">
            <div class="auth-form-wrapper">
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
