@extends('layouts.customer')

@section('title', 'Đặt Phòng Của Tôi')

@section('content')
<div class="my-bookings-container">
    <div class="page-header">
        <h1 class="page-title">Đặt Phòng Của Tôi</h1>
        <p class="page-description">Quản lý tất cả các đặt phòng của bạn</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="15" y1="9" x2="9" y2="15"></line>
                <line x1="9" y1="9" x2="15" y2="15"></line>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <button class="tab-btn active" data-filter="all">Tất cả ({{ $datPhongs->total() }})</button>
        <button class="tab-btn" data-filter="cho_xac_nhan">Chờ xác nhận</button>
        <button class="tab-btn" data-filter="da_xac_nhan">Đã xác nhận</button>
        <button class="tab-btn" data-filter="da_huy">Đã hủy</button>
    </div>

    @if($datPhongs->count() > 0)
    <div class="bookings-grid">
        @foreach($datPhongs as $datPhong)
        <div class="booking-card" data-status="{{ $datPhong->trang_thai }}">
            <div class="booking-header">
                <div class="booking-info">
                    <h3 class="booking-code">{{ $datPhong->ma_dat_phong }}</h3>
                    <p class="booking-date">{{ $datPhong->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <span class="status-badge status-{{ $datPhong->trang_thai_color }}">
                    {{ $datPhong->trang_thai_text }}
                </span>
            </div>

            <div class="booking-body">
                <div class="room-preview">
                    <img src="{{ $datPhong->phong->hinh_anh }}" alt="{{ $datPhong->phong->ten_phong }}" class="room-thumb">
                    <div class="room-info">
                        <h4 class="room-name">{{ $datPhong->phong->ten_phong }}</h4>
                        <p class="room-type">{{ $datPhong->phong->loaiPhong->ten_loai_phong }}</p>
                        <div class="room-features">
                            <span class="feature-tag">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                </svg>
                                {{ $datPhong->so_nguoi }} người
                            </span>
                            <span class="feature-tag">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                {{ $datPhong->so_dem }} đêm
                            </span>
                        </div>
                    </div>
                </div>

                <div class="booking-timeline">
                    <div class="timeline-item">
                        <div class="timeline-icon checkin">📅</div>
                        <div class="timeline-content">
                            <div class="timeline-label">Nhận phòng</div>
                            <div class="timeline-value">{{ \Carbon\Carbon::parse($datPhong->ngay_nhan_phong)->format('d/m/Y') }}</div>
                        </div>
                    </div>
                    <div class="timeline-arrow">→</div>
                    <div class="timeline-item">
                        <div class="timeline-icon checkout">📅</div>
                        <div class="timeline-content">
                            <div class="timeline-label">Trả phòng</div>
                            <div class="timeline-value">{{ \Carbon\Carbon::parse($datPhong->ngay_tra_phong)->format('d/m/Y') }}</div>
                        </div>
                    </div>
                </div>

                <div class="booking-price">
                    <div class="price-row">
                        <span class="price-label">Tổng tiền:</span>
                        <span class="price-value">{{ number_format($datPhong->tong_tien, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="price-row">
                        <span class="price-label">Trạng thái thanh toán:</span>
                        <span class="payment-badge {{ $datPhong->da_thanh_toan ? 'paid' : 'unpaid' }}">
                            {{ $datPhong->da_thanh_toan ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="booking-footer">
                <a href="{{ route('dat-phong.show', $datPhong->id) }}" class="btn btn-primary">
                    Xem Chi Tiết
                </a>
                
                @if(in_array($datPhong->trang_thai, ['cho_xac_nhan', 'da_xac_nhan']))
                <form action="{{ route('dat-phong.cancel', $datPhong->id) }}" method="POST" class="inline-form" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đặt phòng này?')">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        Hủy Đặt Phòng
                    </button>
                </form>
                @endif

                @if($datPhong->trang_thai == 'hoan_thanh' && !$datPhong->danh_gia)
                <a href="{{ route('dat-phong.show', $datPhong->id) }}" class="btn btn-outline">
                    Đánh Giá
                </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($datPhongs->hasPages())
    <div class="pagination-wrapper">
        {{ $datPhongs->links('vendor.pagination.custom') }}
    </div>
    @endif

    @else
    <div class="empty-state">
        <div class="empty-icon">📋</div>
        <h3 class="empty-title">Chưa có đặt phòng nào</h3>
        <p class="empty-text">
            Bạn chưa có đặt phòng nào trong hệ thống.<br>
            Hãy khám phá và đặt phòng yêu thích của bạn ngay!
        </p>
        <a href="{{ route('home') }}" class="btn btn-primary">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            Tìm Kiếm Phòng
        </a>
    </div>
    @endif
</div>

@push('styles')
<link rel="stylesheet" href="{{ asset('css/my-bookings.css') }}">
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.tab-btn');
    const bookingCards = document.querySelectorAll('.booking-card');

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const filter = this.dataset.filter;
            
            // Update active tab
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            // Filter bookings
            bookingCards.forEach(card => {
                if (filter === 'all' || card.dataset.status === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endpush
@endsection
