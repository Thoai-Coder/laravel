<header class="header">
    <div class="header-container">
        <a href="{{ route('home') }}" class="header-title" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 0.75rem;">
            <span class="hotel-icon">🏨</span>
            <span class="hotel-name">Hệ Thống Quản Lý Khách Sạn</span>
        </a>
        
        <div class="header-user">
            <div class="user-dropdown">
                <button class="user-avatar-btn" id="userDropdownBtn">
                    <div class="user-avatar">
                        {{ strtoupper(mb_substr(Auth::user()->ho_ten ?? 'U', 0, 1)) }}
                    </div>
                    <span class="user-name-display">{{ Auth::user()->ho_ten ?? 'User' }}</span>
                    <svg class="dropdown-arrow" width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
                
                <div class="dropdown-menu" id="userDropdownMenu">
                    <div class="dropdown-header">
                        <div class="dropdown-avatar">
                            {{ strtoupper(mb_substr(Auth::user()->ho_ten ?? 'U', 0, 1)) }}
                        </div>
                        <div class="dropdown-user-info">
                            <div class="dropdown-user-name">{{ Auth::user()->ho_ten ?? 'User' }}</div>
                            <div class="dropdown-user-role">{{ ucfirst(Auth::user()->vai_tro ?? 'khach_hang') }}</div>
                        </div>
                    </div>
                    
                    <a href="{{ route('customer.profile') }}" class="dropdown-item">
                        <svg class="dropdown-icon" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8 8C10.21 8 12 6.21 12 4C12 1.79 10.21 0 8 0C5.79 0 4 1.79 4 4C4 6.21 5.79 8 8 8ZM8 10C5.33 10 0 11.34 0 14V16H16V14C16 11.34 10.67 10 8 10Z" fill="currentColor"/>
                        </svg>
                        <span>Thông tin khách hàng</span>
                    </a>
                    
                    <a href="{{ route('dat-phong.index') }}" class="dropdown-item">
                        <svg class="dropdown-icon" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M14 2H12V0H10V2H6V0H4V2H2C0.9 2 0 2.9 0 4V14C0 15.1 0.9 16 2 16H14C15.1 16 16 15.1 16 14V4C16 2.9 15.1 2 14 2ZM14 14H2V7H14V14ZM2 5V4H14V5H2Z" fill="currentColor"/>
                        </svg>
                        <span>Phòng đã đăng ký</span>
                    </a>
                    
                    <div class="dropdown-divider"></div>
                    
                    <form action="{{ route('logout') }}" method="POST" class="dropdown-form">
                        @csrf
                        <button type="submit" class="dropdown-item dropdown-item-logout">
                            <svg class="dropdown-icon" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M6 14H2V2H6V0H2C0.9 0 0 0.9 0 2V14C0 15.1 0.9 16 2 16H6V14ZM11.5 3.5L10.09 4.91L12.17 7H5V9H12.17L10.09 11.09L11.5 12.5L16 8L11.5 3.5Z" fill="currentColor"/>
                            </svg>
                            <span>Đăng xuất</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

@push('scripts')
<script>
    // Dropdown toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const dropdownBtn = document.getElementById('userDropdownBtn');
        const dropdownMenu = document.getElementById('userDropdownMenu');
        
        if (dropdownBtn && dropdownMenu) {
            dropdownBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdownMenu.classList.toggle('show');
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!dropdownBtn.contains(e.target) && !dropdownMenu.contains(e.target)) {
                    dropdownMenu.classList.remove('show');
                }
            });
        }
    });
</script>
@endpush
