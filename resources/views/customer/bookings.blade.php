@extends('layouts.customer')

@section('title', 'Phòng Đã Đăng Ký')

@section('content')
<div class="page-header">
    <h1 class="page-title">Phòng Đã Đăng Ký</h1>
    <p class="page-description">Quản lý các phòng bạn đã đặt tại khách sạn</p>
</div>

<div class="bookings-container">
    <div class="empty-state">
        <div class="empty-icon">📅</div>
        <h3 class="empty-title">Chưa có đặt phòng nào</h3>
        <p class="empty-text">
            Bạn chưa đặt phòng nào trong hệ thống.<br>
            Hãy tìm kiếm và đặt phòng yêu thích của bạn ngay!
        </p>
        <a href="{{ route('home') }}" class="btn btn-primary">Tìm kiếm phòng</a>
    </div>
    
    <!-- Sample booking card (for future development) -->
    <!-- 
    <div class="booking-card">
        <div class="booking-header">
            <div class="booking-status status-confirmed">Đã xác nhận</div>
            <div class="booking-id">#BK12345</div>
        </div>
        
        <div class="booking-body">
            <div class="room-info">
                <h3 class="room-name">Phòng Deluxe</h3>
                <p class="room-type">Phòng đơn - 1 giường đôi</p>
            </div>
            
            <div class="booking-details">
                <div class="detail-item">
                    <span class="detail-label">Nhận phòng:</span>
                    <span class="detail-value">15/11/2024</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Trả phòng:</span>
                    <span class="detail-value">17/11/2024</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Số đêm:</span>
                    <span class="detail-value">2 đêm</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Tổng tiền:</span>
                    <span class="detail-value price">2.500.000 VNĐ</span>
                </div>
            </div>
        </div>
        
        <div class="booking-footer">
            <button class="btn btn-outline">Xem chi tiết</button>
            <button class="btn btn-danger">Hủy đặt phòng</button>
        </div>
    </div>
    -->
</div>

@push('styles')
<style>
    .page-header {
        margin-bottom: 2rem;
    }
    
    .page-title {
        font-size: 2rem;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .page-description {
        color: #7f8c8d;
        font-size: 1rem;
    }
    
    .bookings-container {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    /* Empty State */
    .empty-state {
        background: white;
        padding: 4rem 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        text-align: center;
    }
    
    .empty-icon {
        font-size: 5rem;
        margin-bottom: 1.5rem;
        opacity: 0.5;
    }
    
    .empty-title {
        font-size: 1.5rem;
        color: #2c3e50;
        margin-bottom: 1rem;
        font-weight: 600;
    }
    
    .empty-text {
        color: #7f8c8d;
        font-size: 1rem;
        line-height: 1.6;
        margin-bottom: 2rem;
    }
    
    /* Booking Card (for future use) */
    .booking-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .booking-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 30px rgba(0, 0, 0, 0.12);
    }
    
    .booking-header {
        background: #3498db;
        color: white;
        padding: 1rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .booking-status {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
    }
    
    .status-confirmed {
        background: rgba(255, 255, 255, 0.3);
    }
    
    .booking-id {
        font-weight: 600;
    }
    
    .booking-body {
        padding: 1.5rem;
    }
    
    .room-info {
        margin-bottom: 1.5rem;
    }
    
    .room-name {
        font-size: 1.25rem;
        color: #2c3e50;
        margin-bottom: 0.25rem;
    }
    
    .room-type {
        color: #7f8c8d;
    }
    
    .booking-details {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
    
    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .detail-label {
        font-size: 0.875rem;
        color: #7f8c8d;
        font-weight: 600;
    }
    
    .detail-value {
        font-size: 1rem;
        color: #2c3e50;
        font-weight: 500;
    }
    
    .detail-value.price {
        color: #e74c3c;
        font-weight: 700;
    }
    
    .booking-footer {
        padding: 1rem 1.5rem;
        background: #f8f9fa;
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
    }
    
    /* Buttons */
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
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        color: white;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
    }
    
    .btn-outline {
        background: white;
        color: #3498db;
        border: 2px solid #3498db;
    }
    
    .btn-outline:hover {
        background: #3498db;
        color: white;
    }
    
    .btn-danger {
        background: #e74c3c;
        color: white;
    }
    
    .btn-danger:hover {
        background: #c0392b;
    }
    
    @media (max-width: 768px) {
        .booking-details {
            grid-template-columns: 1fr;
        }
        
        .booking-footer {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
        }
    }
</style>
@endpush
@endsection
