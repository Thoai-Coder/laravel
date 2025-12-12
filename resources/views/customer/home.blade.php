@extends('layouts.customer')

@section('title', 'Trang Chủ - Hệ Thống Quản Lý Khách Sạn')

@section('content')
<!-- Include Room Detail Modal Component -->
@include('components.room-detail-modal')

<!-- Two Column Layout -->
<div class="two-column-layout">
    <!-- Filter Sidebar -->
    <aside class="filter-sidebar">
        <div class="filter-card">
            <h2 class="filter-title">🔍 Tìm Kiếm Phòng</h2>
            
            <form class="filter-form" method="GET" action="{{ route('home') }}">
                <!-- Guests -->
                <div class="form-group">
                    <label for="guests" class="form-label">Số khách</label>
                    <select id="guests" name="so_nguoi" class="form-input">
                        <option value="">Tất cả</option>
                        @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ request('so_nguoi') == $i ? 'selected' : '' }}>
                                {{ $i }} {{ $i > 1 ? 'người' : 'người' }}
                            </option>
                        @endfor
                    </select>
                </div>

                <!-- Room Type -->
                <div class="form-group">
                    <label class="form-label">Loại phòng</label>
                    <div class="checkbox-group">
                        @foreach($loaiPhongs as $loaiPhong)
                        <label class="checkbox-label">
                            <input type="checkbox" name="loai_phong[]" value="{{ strtolower(str_replace('Phòng ', '', $loaiPhong->ten_loai_phong)) }}"
                                   {{ in_array(strtolower(str_replace('Phòng ', '', $loaiPhong->ten_loai_phong)), request('loai_phong', [])) ? 'checked' : '' }}>
                            <span>{{ $loaiPhong->ten_loai_phong }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Price Range -->
                <div class="form-group">
                    <label class="form-label">Mức giá (VNĐ/đêm)</label>
                    <div class="form-group">
                        <input type="number" name="gia_min" class="form-input" placeholder="Giá tối thiểu" 
                               value="{{ request('gia_min') }}" min="0" step="100000">
                    </div>
                    <div class="form-group">
                        <input type="number" name="gia_max" class="form-input" placeholder="Giá tối đa" 
                               value="{{ request('gia_max') }}" min="0" step="100000">
                    </div>
                </div>

                <!-- Amenities -->
                <div class="form-group">
                    <label class="form-label">Tiện nghi</label>
                    <div class="checkbox-group">
                        @foreach($tienNghis->take(8) as $tienNghi)
                        <label class="checkbox-label">
                            <input type="checkbox" name="tien_nghi[]" value="{{ $tienNghi->ma_tien_nghi }}"
                                   {{ in_array($tienNghi->ma_tien_nghi, request('tien_nghi', [])) ? 'checked' : '' }}>
                            <span>{{ $tienNghi->ten_tien_nghi }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-filter">
                    🔍 Tìm kiếm
                </button>

                <!-- Reset Button -->
                <a href="{{ route('home') }}" class="btn-reset" style="display: block; text-align: center; text-decoration: none;">
                    🔄 Đặt lại
                </a>
            </form>
        </div>
    </aside>

    <!-- Room Grid -->
    <main class="room-content">
        <!-- Sorting Bar -->
        <div class="sorting-bar">
            <div class="sorting-left">
                <span class="sorting-label">Sắp xếp theo:</span>
                <select class="sorting-select" id="sortSelect" onchange="this.form.submit()">
                    <option value="price-low" {{ request('sap_xep') == 'price-low' ? 'selected' : '' }}>Giá: Thấp đến Cao</option>
                    <option value="price-high" {{ request('sap_xep') == 'price-high' ? 'selected' : '' }}>Giá: Cao đến Thấp</option>
                    <option value="newest" {{ request('sap_xep') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                </select>
            </div>
            <div class="sorting-right">
                <div class="view-toggle">
                    <button class="view-btn active" data-view="grid" title="Xem dạng lưới">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3 3h8v8H3V3zm10 0h8v8h-8V3zM3 13h8v8H3v-8zm10 0h8v8h-8v-8z"/>
                        </svg>
                    </button>
                    <button class="view-btn" data-view="list" title="Xem dạng danh sách">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3 4h18v2H3V4zm0 7h18v2H3v-2zm0 7h18v2H3v-2z"/>
                        </svg>
                    </button>
                </div>
                <span class="result-count">
                    Hiển thị <strong>{{ $phongs->firstItem() }}-{{ $phongs->lastItem() }}</strong> 
                    trong <strong>{{ $phongs->total() }} phòng</strong>
                </span>
            </div>
        </div>

        <form id="sortForm" method="GET" action="{{ route('home') }}" style="display: none;">
            @foreach(request()->except('sap_xep') as $key => $value)
                @if(is_array($value))
                    @foreach($value as $v)
                        <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                    @endforeach
                @else
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
            <input type="hidden" name="sap_xep" id="sapXepInput" value="{{ request('sap_xep', 'recommended') }}">
        </form>

        <div class="room-grid">
            @forelse($phongs as $phong)
            <!-- Room Card -->
            <div class="room-card">
                <div class="room-image">
                    <img src="{{ $phong->hinh_anh }}" alt="{{ $phong->ten_phong }}">
                    <span class="room-badge {{ $phong->trang_thai_badge }}">
                        {{ $phong->trang_thai_text }}
                    </span>
                </div>
                <div class="room-details">
                    <h3 class="room-name">{{ $phong->ten_phong }}</h3>
                    <p class="room-description">{{ $phong->loaiPhong->mo_ta }}</p>
                    
                    <div class="room-features">
                        <span class="room-feature">{{ $phong->loaiPhong->suc_chua }} người</span>
                        <span class="room-feature">{{ $phong->loaiPhong->dien_tich }}m²</span>
                        <span class="room-feature">{{ $phong->loaiPhong->so_giuong }} {{ $phong->loaiPhong->loai_giuong }}</span>
                    </div>

                    <div class="room-amenities">
                        @foreach($phong->tienNghis->take(4) as $tienNghi)
                        <span class="amenity-tag">{{ $tienNghi->ten_tien_nghi }}</span>
                        @endforeach
                        @if($phong->tienNghis->count() > 4)
                        <span class="amenity-tag">+{{ $phong->tienNghis->count() - 4 }} khác</span>
                        @endif
                    </div>

                    <div class="room-footer">
                        <div class="room-price">
                            <span class="price-label">Giá từ</span>
                            <span class="price-amount">{{ number_format($phong->gia_hien_tai, 0, ',', '.') }} VNĐ</span>
                            <span class="price-unit">/đêm</span>
                        </div>
                        <div class="room-actions">
                            <button onclick="openRoomModal({{ $phong->id }})" class="btn-detail">Chi tiết</button>
                            @if($phong->trang_thai == 'da_dat' || $phong->trang_thai == 'dang_su_dung' || $phong->trang_thai == 'bao_tri')
                                <button class="btn-book" disabled style="opacity: 0.5; cursor: not-allowed;">Đặt phòng</button>
                            @else
                                <a href="{{ route('dat-phong.create', $phong->id) }}" class="btn-book">Đặt phòng</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 3rem;">
                <p style="font-size: 1.2rem; color: #7f8c8d;">
                    Không tìm thấy phòng nào phù hợp với tiêu chí tìm kiếm của bạn.
                </p>
                <a href="{{ route('home') }}" class="btn-filter" style="display: inline-block; margin-top: 1rem; text-decoration: none;">
                    Xem tất cả phòng
                </a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($phongs->hasPages())
            {{ $phongs->links('vendor.pagination.custom') }}
        @endif
    </main>
</div>
@endsection

@push('scripts')
<script>
// View Toggle (Grid/List)
document.querySelectorAll('.view-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const view = this.dataset.view;
        const roomGrid = document.querySelector('.room-grid');
        if (view === 'list') {
            roomGrid.classList.add('list-view');
        } else {
            roomGrid.classList.remove('list-view');
        }
    });
});

// Pagination Click Handlers
document.querySelectorAll('.page-number').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.page-number').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});

// Page Go Button
document.querySelector('.page-go-btn')?.addEventListener('click', function() {
    const pageInput = document.querySelector('.page-input');
    const pageNum = parseInt(pageInput.value);
    const maxPage = parseInt(pageInput.getAttribute('max')) || 10;
    if (pageNum >= 1 && pageNum <= maxPage) {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});

// Sort Select Change
document.getElementById('sortSelect')?.addEventListener('change', function() {
    const sortForm = document.getElementById('sortForm');
    const sapXepInput = document.getElementById('sapXepInput');
    if (sapXepInput) {
        sapXepInput.value = this.value;
        sortForm.submit();
    }
});

// Date Validation for Check-in/Check-out
const checkinInput = document.getElementById('checkin');
const checkoutInput = document.getElementById('checkout');

if (checkinInput && checkoutInput) {
    checkinInput.addEventListener('change', function() {
        const checkinDate = new Date(this.value);
        const checkoutDate = new Date(checkoutInput.value);
        
        // Set minimum checkout date to day after checkin
        const minCheckout = new Date(checkinDate);
        minCheckout.setDate(minCheckout.getDate() + 1);
        checkoutInput.min = minCheckout.toISOString().split('T')[0];
        
        // If checkout is before new minimum, update it
        if (checkoutInput.value && checkoutDate <= checkinDate) {
            checkoutInput.value = minCheckout.toISOString().split('T')[0];
        }
    });
    
    checkoutInput.addEventListener('change', function() {
        const checkinDate = new Date(checkinInput.value);
        const checkoutDate = new Date(this.value);
        
        // Validate checkout is after checkin
        if (checkinInput.value && checkoutDate <= checkinDate) {
            alert('Ngày trả phòng phải sau ngày nhận phòng!');
            this.value = '';
        }
    });
}
</script>
@endpush
