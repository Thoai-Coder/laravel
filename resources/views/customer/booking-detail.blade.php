@extends('layouts.customer')

@section('title', 'Chi Tiết Đặt Phòng - ' . $datPhong->ma_dat_phong)

@section('content')
<div class="booking-detail-container">
    <div class="booking-detail-header">
        <a href="{{ route('dat-phong.index') }}" class="back-link">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Quay lại danh sách
        </a>
        <h1 class="page-title">Chi Tiết Đặt Phòng</h1>
    </div>

    <div class="booking-detail-layout">
        <!-- Cột trái: Thông tin đặt phòng -->
        <div class="booking-info-section">
            <!-- Mã đặt phòng & Trạng thái -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2 class="booking-code">{{ $datPhong->ma_dat_phong }}</h2>
                        <p class="booking-date">Đặt ngày: {{ $datPhong->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <span class="status-badge status-{{ $datPhong->trang_thai_color }}">
                        {{ $datPhong->trang_thai_text }}
                    </span>
                </div>
            </div>

            <!-- Thông tin phòng -->
            <div class="card">
                <h3 class="card-title">Thông Tin Phòng</h3>
                <div class="room-detail-card">
                    <img src="{{ $datPhong->phong->hinh_anh }}" alt="{{ $datPhong->phong->ten_phong }}" class="room-image">
                    <div class="room-info">
                        <h4 class="room-name">{{ $datPhong->phong->ten_phong }}</h4>
                        <p class="room-type">{{ $datPhong->phong->loaiPhong->ten_loai_phong }}</p>
                        <div class="room-features">
                            <span class="feature-badge">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                                {{ $datPhong->phong->loaiPhong->suc_chua }} người
                            </span>
                            <span class="feature-badge">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                </svg>
                                {{ $datPhong->phong->loaiPhong->dien_tich }}m²
                            </span>
                            <span class="feature-badge">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="7" width="20" height="14" rx="2"></rect>
                                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                </svg>
                                {{ $datPhong->phong->loaiPhong->so_giuong }} {{ $datPhong->phong->loaiPhong->loai_giuong }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thông tin khách hàng -->
            <div class="card">
                <h3 class="card-title">Thông Tin Khách Hàng</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Họ và tên:</span>
                        <span class="info-value">{{ $datPhong->user->ho_ten }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span class="info-value">{{ $datPhong->user->email }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Số điện thoại:</span>
                        <span class="info-value">{{ $datPhong->user->so_dien_thoai ?? 'Chưa cập nhật' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Số người:</span>
                        <span class="info-value">{{ $datPhong->so_nguoi }} người</span>
                    </div>
                </div>
                @if($datPhong->yeu_cau_dac_biet)
                <div class="info-note">
                    <strong>Yêu cầu đặc biệt:</strong>
                    <p>{{ $datPhong->yeu_cau_dac_biet }}</p>
                </div>
                @endif
            </div>

            <!-- Thời gian đặt phòng -->
            <div class="card">
                <h3 class="card-title">Thời Gian</h3>
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-icon checkin">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                                <polyline points="10 17 15 12 10 7"></polyline>
                                <line x1="15" y1="12" x2="3" y2="12"></line>
                            </svg>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-label">Nhận phòng</div>
                            <div class="timeline-value">{{ \Carbon\Carbon::parse($datPhong->ngay_nhan_phong)->format('d/m/Y') }}</div>
                            <div class="timeline-time">Từ 14:00</div>
                        </div>
                    </div>
                    <div class="timeline-divider">
                        <span class="timeline-nights">{{ $datPhong->so_dem }} đêm</span>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon checkout">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-label">Trả phòng</div>
                            <div class="timeline-value">{{ \Carbon\Carbon::parse($datPhong->ngay_tra_phong)->format('d/m/Y') }}</div>
                            <div class="timeline-time">Trước 12:00</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ghi chú -->
            @if($datPhong->ghi_chu_nhan_vien)
            <div class="card">
                <h3 class="card-title">Ghi Chú Từ Khách Sạn</h3>
                <div class="note-box">
                    {{ $datPhong->ghi_chu_nhan_vien }}
                </div>
            </div>
            @endif
        </div>

        <!-- Cột phải: Chi phí & Actions -->
        <div class="booking-actions-section">
            <!-- Chi phí -->
            <div class="card price-card sticky">
                <h3 class="card-title">Chi Phí</h3>
                <div class="price-breakdown">
                    <div class="price-row">
                        <span class="price-label">Giá phòng/đêm</span>
                        <span class="price-value">{{ number_format($datPhong->gia_phong, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="price-row">
                        <span class="price-label">Số đêm</span>
                        <span class="price-value">{{ $datPhong->so_dem }} đêm</span>
                    </div>
                    <div class="price-row subtotal">
                        <span class="price-label">Tạm tính</span>
                        <span class="price-value">{{ number_format($datPhong->tong_tien, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="price-row highlight">
                        <span class="price-label">Đặt cọc (30%)</span>
                        <span class="price-value">{{ number_format($datPhong->tien_dat_coc, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="price-row total">
                        <span class="price-label">Tổng cộng</span>
                        <span class="price-value">{{ number_format($datPhong->tong_tien, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="price-row remaining">
                        <span class="price-label">Còn lại (thanh toán tại khách sạn)</span>
                        <span class="price-value">{{ number_format($datPhong->con_lai, 0, ',', '.') }} VNĐ</span>
                    </div>
                </div>

                <div class="payment-info">
                    <div class="payment-status">
                        <span class="payment-label">Phương thức thanh toán:</span>
                        <span class="payment-method">
                            @switch($datPhong->phuong_thuc_thanh_toan)
                                @case('tien_mat')
                                    💵 Tiền mặt
                                    @break
                                @case('chuyen_khoan')
                                    🏦 Chuyển khoản
                                    @break
                                @case('the_tin_dung')
                                    💳 Thẻ tín dụng
                                    @break
                                @case('vi_dien_tu')
                                    📱 Ví điện tử
                                    @break
                            @endswitch
                        </span>
                    </div>
                    <div class="payment-status">
                        <span class="payment-label">Trạng thái thanh toán:</span>
                        <span class="payment-badge {{ $datPhong->da_thanh_toan ? 'paid' : 'unpaid' }}">
                            {{ $datPhong->da_thanh_toan ? '✓ Đã thanh toán' : '⏳ Chưa thanh toán' }}
                        </span>
                    </div>
                    @if($datPhong->da_thanh_toan && $datPhong->ngay_thanh_toan)
                    <div class="payment-status">
                        <span class="payment-label">Ngày thanh toán:</span>
                        <span class="payment-value">{{ $datPhong->ngay_thanh_toan->format('d/m/Y H:i') }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Hành động -->
            <div class="card actions-card">
                <h3 class="card-title">Hành Động</h3>
                
                @if(in_array($datPhong->trang_thai, ['cho_xac_nhan', 'da_xac_nhan']))
                <form action="{{ route('dat-phong.cancel', $datPhong->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đặt phòng này?')">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-block">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                        Hủy Đặt Phòng
                    </button>
                </form>
                <div class="cancel-policy">
                    <p><strong>Chính sách hủy:</strong></p>
                    <ul>
                        <li>Hủy trước 7 ngày: Hoàn 100% tiền cọc</li>
                        <li>Hủy trước 3-6 ngày: Hoàn 50% tiền cọc</li>
                        <li>Hủy trong 3 ngày: Không hoàn tiền</li>
                    </ul>
                </div>
                @endif

                @if($datPhong->trang_thai == 'hoan_thanh' && !$datPhong->danh_gia)
                <button type="button" class="btn btn-primary btn-block" onclick="openRatingModal()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                    </svg>
                    Đánh Giá
                </button>
                @endif

                @if($datPhong->danh_gia)
                <div class="rating-display">
                    <h4>Đánh giá của bạn</h4>
                    <div class="stars">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="star {{ $i <= $datPhong->danh_gia ? 'filled' : '' }}">★</span>
                        @endfor
                    </div>
                    @if($datPhong->nhan_xet)
                    <p class="review-text">{{ $datPhong->nhan_xet }}</p>
                    @endif
                    <p class="review-date">{{ $datPhong->ngay_danh_gia->format('d/m/Y H:i') }}</p>
                </div>
                @endif

                <a href="{{ route('home') }}" class="btn btn-outline btn-block">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    Về Trang Chủ
                </a>
            </div>

            <!-- Liên hệ -->
            <div class="card contact-card">
                <h3 class="card-title">Cần Hỗ Trợ?</h3>
                <p class="contact-text">Liên hệ với chúng tôi để được hỗ trợ tốt nhất</p>
                <div class="contact-info">
                    <a href="tel:0987654321" class="contact-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                        0987 654 321
                    </a>
                    <a href="mailto:support@hotel.com" class="contact-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                        support@hotel.com
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rating Modal -->
@if($datPhong->trang_thai == 'hoan_thanh' && !$datPhong->danh_gia)
<div id="ratingModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Đánh Giá Dịch Vụ</h2>
            <button type="button" class="close-btn" onclick="closeRatingModal()">&times;</button>
        </div>
        <form action="{{ route('dat-phong.rate', $datPhong->id) }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Đánh giá của bạn</label>
                    <div class="star-rating">
                        <input type="radio" id="star5" name="danh_gia" value="5" required>
                        <label for="star5" title="5 sao">★</label>
                        <input type="radio" id="star4" name="danh_gia" value="4">
                        <label for="star4" title="4 sao">★</label>
                        <input type="radio" id="star3" name="danh_gia" value="3">
                        <label for="star3" title="3 sao">★</label>
                        <input type="radio" id="star2" name="danh_gia" value="2">
                        <label for="star2" title="2 sao">★</label>
                        <input type="radio" id="star1" name="danh_gia" value="1">
                        <label for="star1" title="1 sao">★</label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="nhan_xet" class="form-label">Nhận xét (không bắt buộc)</label>
                    <textarea id="nhan_xet" name="nhan_xet" class="form-textarea" rows="4" placeholder="Chia sẻ trải nghiệm của bạn..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeRatingModal()">Hủy</button>
                <button type="submit" class="btn btn-primary">Gửi Đánh Giá</button>
            </div>
        </form>
    </div>
</div>
@endif

@push('styles')
<link rel="stylesheet" href="{{ asset('css/booking-detail.css') }}">
@endpush

@push('scripts')
<script>
function openRatingModal() {
    document.getElementById('ratingModal').style.display = 'block';
}

function closeRatingModal() {
    document.getElementById('ratingModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('ratingModal');
    if (event.target == modal) {
        closeRatingModal();
    }
}
</script>
@endpush
@endsection
