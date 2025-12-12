@extends('layouts.customer')

@section('title', 'Thông Tin Cá Nhân')

@section('content')
<div class="page-header">
    <h1 class="page-title">Thông Tin Cá Nhân</h1>
</div>

<div class="profile-container">
    <div class="profile-card">
        <div class="profile-avatar-large">
            {{ strtoupper(mb_substr(auth()->user()->ho_ten ?? 'U', 0, 1)) }}
        </div>
        
        <div class="profile-info">
            <div class="info-group">
                <label class="info-label">Họ và tên:</label>
                <div class="info-value">{{ auth()->user()->ho_ten ?? 'N/A' }}</div>
            </div>
            
            <div class="info-group">
                <label class="info-label">Email:</label>
                <div class="info-value">{{ auth()->user()->email ?? 'N/A' }}</div>
            </div>
            
            <div class="info-group">
                <label class="info-label">Số điện thoại:</label>
                <div class="info-value">{{ auth()->user()->so_dien_thoai ?? 'Chưa cập nhật' }}</div>
            </div>
            
            <div class="info-group">
                <label class="info-label">Địa chỉ:</label>
                <div class="info-value">{{ auth()->user()->dia_chi ?? 'Chưa cập nhật' }}</div>
            </div>
            
            <div class="info-group">
                <label class="info-label">Vai trò:</label>
                <div class="info-value">
                    @if(auth()->user()->vai_tro == 'admin')
                        Quản trị viên
                    @elseif(auth()->user()->vai_tro == 'manager')
                        Quản lý
                    @else
                        Khách hàng
                    @endif
                </div>
            </div>
            
            <div class="info-group">
                <label class="info-label">Ngày đăng ký:</label>
                <div class="info-value">{{ auth()->user()->created_at ? auth()->user()->created_at->format('d/m/Y H:i') : 'N/A' }}</div>
            </div>
        </div>
        
        <div class="profile-actions">
            <a href="{{ route('customer.profile.edit') }}" class="btn btn-primary">Chỉnh sửa thông tin</a>
            <a href="{{ route('customer.profile.edit-password') }}" class="btn btn-secondary">Đổi mật khẩu</a>
        </div>
    </div>
</div>

@push('styles')
<style>
    .page-header {
        margin-bottom: 2rem;
        text-align: center;
    }
    
    .page-title {
        font-size: 2rem;
        color: #2c3e50;
        font-weight: 700;
    }
    
    .profile-container {
        display: flex;
        justify-content: center;
    }
    
    .profile-card {
        background: white;
        padding: 3rem;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        max-width: 600px;
        width: 100%;
        text-align: center;
    }
    
    .profile-avatar-large {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: #3498db;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 3rem;
        color: white;
        margin: 0 auto 2rem;
    }
    
    .profile-info {
        text-align: left;
        margin-bottom: 2rem;
    }
    
    .info-group {
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #e0e0e0;
    }
    
    .info-group:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .info-label {
        font-weight: 600;
        color: #7f8c8d;
        font-size: 0.875rem;
        display: block;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .info-value {
        font-size: 1.1rem;
        color: #2c3e50;
        font-weight: 500;
    }
    
    .profile-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
    }
    
    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.95rem;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        color: white;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
    }
    
    .btn-secondary {
        background: white;
        color: #3498db;
        border: 2px solid #3498db;
    }
    
    .btn-secondary:hover {
        background: #3498db;
        color: white;
    }
    
    @media (max-width: 768px) {
        .profile-card {
            padding: 2rem 1.5rem;
        }
        
        .profile-actions {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
        }
    }
</style>
@endpush
@endsection
