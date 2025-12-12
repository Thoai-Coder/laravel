@extends('layouts.customer')

@section('title', 'Đặt Phòng - ' . $phong->ten_phong)

@section('content')
<div class="booking-container">
    <div class="booking-header">
        <a href="{{ route('home') }}" class="back-link">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Quay lại
        </a>
        <h1 class="page-title">Đặt Phòng</h1>
    </div>

    <div class="booking-layout">
        <!-- Form đặt phòng -->
        <div class="booking-form-section">
            <div class="form-card">
                <h2 class="form-title">Thông Tin Đặt Phòng</h2>
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <h4>Vui lòng kiểm tra lại thông tin:</h4>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('dat-phong.store') }}" method="POST" id="bookingForm">
                    @csrf
                    <input type="hidden" name="phong_id" value="{{ $phong->id }}">

                    <!-- Thông tin khách hàng -->
                    <div class="form-section">
                        <h3 class="section-title">Thông Tin Khách Hàng</h3>
                        
                        <div class="info-box">
                            <p><strong>Họ và tên:</strong> {{ auth()->user()->ho_ten }}</p>
                            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                            <p><strong>Số điện thoại:</strong> {{ auth()->user()->so_dien_thoai ?? 'Chưa cập nhật' }}</p>
                        </div>
                    </div>

                    <!-- Thời gian đặt phòng -->
                    <div class="form-section">
                        <h3 class="section-title">Thời Gian Đặt Phòng</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="ngay_nhan_phong" class="form-label">
                                    Ngày nhận phòng <span class="required">*</span>
                                </label>
                                <input 
                                    type="date" 
                                    id="ngay_nhan_phong" 
                                    name="ngay_nhan_phong" 
                                    class="form-input @error('ngay_nhan_phong') is-invalid @enderror" 
                                    value="{{ old('ngay_nhan_phong', now()->addDay()->format('Y-m-d')) }}"
                                    min="{{ now()->format('Y-m-d') }}"
                                    required
                                >
                                @error('ngay_nhan_phong')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="ngay_tra_phong" class="form-label">
                                    Ngày trả phòng <span class="required">*</span>
                                </label>
                                <input 
                                    type="date" 
                                    id="ngay_tra_phong" 
                                    name="ngay_tra_phong" 
                                    class="form-input @error('ngay_tra_phong') is-invalid @enderror" 
                                    value="{{ old('ngay_tra_phong', now()->addDays(2)->format('Y-m-d')) }}"
                                    min="{{ now()->addDay()->format('Y-m-d') }}"
                                    required
                                >
                                @error('ngay_tra_phong')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="so_nguoi" class="form-label">
                                Số người <span class="required">*</span>
                            </label>
                            <select 
                                id="so_nguoi" 
                                name="so_nguoi" 
                                class="form-input @error('so_nguoi') is-invalid @enderror"
                                required
                            >
                                @for($i = 1; $i <= $phong->loaiPhong->suc_chua; $i++)
                                    <option value="{{ $i }}" {{ old('so_nguoi', 1) == $i ? 'selected' : '' }}>
                                        {{ $i }} {{ $i > 1 ? 'người' : 'người' }}
                                    </option>
                                @endfor
                            </select>
                            <small class="form-hint">Sức chứa tối đa: {{ $phong->loaiPhong->suc_chua }} người</small>
                            @error('so_nguoi')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="date-summary">
                            <div class="summary-item">
                                <span class="summary-label">Số đêm:</span>
                                <span class="summary-value" id="soDem">1 đêm</span>
                            </div>
                        </div>
                    </div>

                    <!-- Yêu cầu đặc biệt -->
                    <div class="form-section">
                        <h3 class="section-title">Yêu Cầu Đặc Biệt</h3>
                        
                        <div class="form-group">
                            <label for="yeu_cau_dac_biet" class="form-label">
                                Ghi chú (không bắt buộc)
                            </label>
                            <textarea 
                                id="yeu_cau_dac_biet" 
                                name="yeu_cau_dac_biet" 
                                class="form-textarea @error('yeu_cau_dac_biet') is-invalid @enderror" 
                                rows="4"
                            >{{ old('yeu_cau_dac_biet') }}</textarea>
                            @error('yeu_cau_dac_biet')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <input type="hidden" name="phuong_thuc_thanh_toan" value="tien_mat">

                    <!-- Điều khoản -->
                    <div class="form-section">
                        <label class="checkbox-label">
                            <input type="checkbox" required>
                            <span>
                                Tôi đồng ý với <a href="#" class="text-link">Điều khoản & Điều kiện</a> 
                                và <a href="#" class="text-link">Chính sách hủy phòng</a>
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-submit">
                        Xác Nhận Đặt Phòng
                    </button>
                </form>
            </div>
        </div>

        <!-- Thông tin phòng -->
        <div class="room-summary-section">
            <div class="summary-card sticky">
                <h2 class="summary-title">Thông Tin Phòng</h2>
                
                <div class="room-image-container">
                    <img src="{{ $phong->hinh_anh }}" alt="{{ $phong->ten_phong }}" class="room-image">
                    <span class="room-badge {{ $phong->trang_thai_badge }}">
                        {{ $phong->trang_thai_text }}
                    </span>
                </div>

                <div class="room-info">
                    <h3 class="room-name">{{ $phong->ten_phong }}</h3>
                    <p class="room-type">{{ $phong->loaiPhong->ten_loai_phong }}</p>
                    
                    <div class="room-features">
                        <div class="feature-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            <span>{{ $phong->loaiPhong->suc_chua }} người</span>
                        </div>
                        <div class="feature-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                            </svg>
                            <span>{{ $phong->loaiPhong->dien_tich }}m²</span>
                        </div>
                        <div class="feature-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="7" width="20" height="14" rx="2"></rect>
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                            </svg>
                            <span>{{ $phong->loaiPhong->so_giuong }} {{ $phong->loaiPhong->loai_giuong }}</span>
                        </div>
                    </div>

                    @if($phong->tienNghis->count() > 0)
                    <div class="amenities-list">
                        <h4 class="amenities-title">Tiện nghi:</h4>
                        <div class="amenities-grid">
                            @foreach($phong->tienNghis->take(6) as $tienNghi)
                            <div class="amenity-item">
                                ✓ {{ $tienNghi->ten_tien_nghi }}
                            </div>
                            @endforeach
                            @if($phong->tienNghis->count() > 6)
                            <div class="amenity-item">
                                +{{ $phong->tienNghis->count() - 6 }} tiện nghi khác
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>

                <div class="price-summary">
                    <div class="price-row">
                        <span class="price-label">Giá phòng/đêm:</span>
                        <span class="price-value">{{ number_format($phong->gia_hien_tai, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="price-row">
                        <span class="price-label">Số đêm:</span>
                        <span class="price-value" id="soiDemDisplay">1 đêm</span>
                    </div>
                    <div class="price-row subtotal">
                        <span class="price-label">Tạm tính:</span>
                        <span class="price-value" id="tamTinh">{{ number_format($phong->gia_hien_tai, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="price-row deposit">
                        <span class="price-label">Đặt cọc (30%):</span>
                        <span class="price-value" id="datCoc">{{ number_format($phong->gia_hien_tai * 0.3, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="price-row total">
                        <span class="price-label">Tổng cộng:</span>
                        <span class="price-value" id="tongCong">{{ number_format($phong->gia_hien_tai, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="price-row remaining">
                        <span class="price-label">Còn lại:</span>
                        <span class="price-value" id="conLai">{{ number_format($phong->gia_hien_tai * 0.7, 0, ',', '.') }} VNĐ</span>
                    </div>
                </div>

                <div class="info-note">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <p>Bạn cần thanh toán 30% đặt cọc để xác nhận đặt phòng. Số tiền còn lại thanh toán khi nhận phòng.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="{{ asset('css/booking.css') }}">
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const giaPhong = {{ $phong->gia_hien_tai }};
    const ngayNhanInput = document.getElementById('ngay_nhan_phong');
    const ngayTraInput = document.getElementById('ngay_tra_phong');

    function tinhTien() {
        const ngayNhan = new Date(ngayNhanInput.value);
        const ngayTra = new Date(ngayTraInput.value);

        if (ngayNhan && ngayTra && ngayTra > ngayNhan) {
            const soDem = Math.ceil((ngayTra - ngayNhan) / (1000 * 60 * 60 * 24));
            const tamTinh = giaPhong * soDem;
            const datCoc = tamTinh * 0.3;
            const conLai = tamTinh - datCoc;

            // Cập nhật hiển thị
            document.getElementById('soDem').textContent = soDem + ' đêm';
            document.getElementById('soiDemDisplay').textContent = soDem + ' đêm';
            document.getElementById('tamTinh').textContent = formatMoney(tamTinh) + ' VNĐ';
            document.getElementById('datCoc').textContent = formatMoney(datCoc) + ' VNĐ';
            document.getElementById('tongCong').textContent = formatMoney(tamTinh) + ' VNĐ';
            document.getElementById('conLai').textContent = formatMoney(conLai) + ' VNĐ';
        }
    }

    function formatMoney(amount) {
        return new Intl.NumberFormat('vi-VN').format(Math.round(amount));
    }

    // Lắng nghe sự kiện thay đổi ngày
    ngayNhanInput.addEventListener('change', function() {
        const ngayNhan = new Date(this.value);
        const ngayTra = new Date(ngayTraInput.value);
        
        // Cập nhật min cho ngày trả phòng
        const minNgayTra = new Date(ngayNhan);
        minNgayTra.setDate(minNgayTra.getDate() + 1);
        ngayTraInput.min = minNgayTra.toISOString().split('T')[0];
        
        // Nếu ngày trả < ngày nhận + 1, tự động cập nhật
        if (ngayTra <= ngayNhan) {
            ngayTraInput.value = minNgayTra.toISOString().split('T')[0];
        }
        
        tinhTien();
    });

    ngayTraInput.addEventListener('change', function() {
        tinhTien();
    });

    // Validate form trước khi submit
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        const ngayNhan = new Date(ngayNhanInput.value);
        const ngayTra = new Date(ngayTraInput.value);
        
        if (ngayTra <= ngayNhan) {
            e.preventDefault();
            alert('Ngày trả phòng phải sau ngày nhận phòng!');
            return false;
        }
    });

    // Tính tiền ban đầu
    tinhTien();
});
</script>
@endpush
@endsection
