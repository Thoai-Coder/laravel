<!-- Room Detail Modal Component -->
<div id="roomDetailModal" class="modal-overlay" style="display: none;">
    <div class="modal-container">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h2 class="modal-title" id="modalRoomName"></h2>
                <button type="button" class="modal-close" onclick="closeRoomModal()">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <!-- Image Gallery Section -->
                <div class="modal-gallery">
                    <div class="gallery-main">
                        <img id="modalMainImage" src="" alt="Hình ảnh phòng" class="gallery-main-img">
                        <span id="modalRoomBadge" class="modal-badge"></span>
                    </div>
                    <div id="modalThumbnails" class="gallery-thumbnails">
                        <!-- Thumbnails will be inserted here via JavaScript -->
                    </div>
                </div>

                <!-- Room Information Section -->
                <div class="modal-info">
                    <!-- Room Type & Description -->
                    <div class="info-section">
                        <div class="info-header">
                            <svg class="info-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <h3 class="info-title">Thông tin phòng</h3>
                        </div>
                        <div class="info-content">
                            <p id="modalRoomType" class="room-type-label"></p>
                            <p id="modalRoomDescription" class="room-description"></p>
                        </div>
                    </div>

                    <!-- Room Features Grid -->
                    <div class="info-section">
                        <div class="info-header">
                            <svg class="info-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="9 11 12 14 22 4"></polyline>
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                            </svg>
                            <h3 class="info-title">Đặc điểm</h3>
                        </div>
                        <div class="features-grid" id="modalFeatures">
                            <!-- Features will be inserted here -->
                        </div>
                    </div>

                    <!-- Amenities Section -->
                    <div class="info-section">
                        <div class="info-header">
                            <svg class="info-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <h3 class="info-title">Tiện nghi</h3>
                        </div>
                        <div class="amenities-list" id="modalAmenities">
                            <!-- Amenities will be inserted here -->
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="info-section" id="modalAdditionalInfoSection" style="display: none;">
                        <div class="info-header">
                            <svg class="info-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                            <h3 class="info-title">Thông tin thêm</h3>
                        </div>
                        <div class="info-content">
                            <div class="additional-info-grid">
                                <div id="modalFloorInfo" class="additional-info-item" style="display: none;">
                                    <span class="info-label">Tầng:</span>
                                    <span id="modalFloor" class="info-value"></span>
                                </div>
                                <div id="modalDirectionInfo" class="additional-info-item" style="display: none;">
                                    <span class="info-label">Hướng phòng:</span>
                                    <span id="modalDirection" class="info-value"></span>
                                </div>
                                <div id="modalViewInfo" class="additional-info-item" style="display: none;">
                                    <span class="info-label">View:</span>
                                    <span id="modalView" class="info-value"></span>
                                </div>
                            </div>
                            <div id="modalNoteInfo" class="note-info" style="display: none;">
                                <span class="info-label">Ghi chú:</span>
                                <p id="modalNote" class="info-value"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <div class="modal-price-section">
                    <div class="price-info">
                        <span class="price-label">Giá phòng</span>
                        <div class="price-display">
                            <span id="modalPrice" class="price-amount"></span>
                            <span class="price-unit">VNĐ/đêm</span>
                        </div>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-modal-cancel" onclick="closeRoomModal()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                            Đóng
                        </button>
                        <a id="modalBookButton" href="#" class="btn-modal-book">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            Đặt phòng ngay
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Modal Overlay */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.75);
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    animation: fadeIn 0.3s ease-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

/* Modal Container */
.modal-container {
    width: 100%;
    max-width: 1000px;
    max-height: 90vh;
    background: white;
    border-radius: 16px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
    animation: slideUp 0.3s ease-out;
}

@keyframes slideUp {
    from {
        transform: translateY(50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Modal Header */
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px 30px;
    border-bottom: 2px solid #e8f4f8;
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    flex-shrink: 0;
}

.modal-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: white;
    margin: 0;
    flex: 1;
}

.modal-close {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    color: white;
}

.modal-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
}

/* Modal Body */
.modal-body {
    overflow-y: auto;
    overflow-x: hidden;
    padding: 30px;
    flex: 1 1 auto;
    max-height: calc(90vh - 200px);
}

/* Image Gallery */
.modal-gallery {
    margin-bottom: 30px;
}

.gallery-main {
    position: relative;
    width: 100%;
    height: 400px;
    overflow: hidden;
    margin-bottom: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.gallery-main-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-main:hover .gallery-main-img {
    transform: scale(1.05);
}

.modal-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
    color: white;
    backdrop-filter: blur(10px);
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.gallery-thumbnails {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
    gap: 10px;
}

.gallery-thumbnail {
    width: 100%;
    height: 80px;
    border-radius: 8px;
    overflow: hidden;
    cursor: pointer;
    border: 3px solid transparent;
    transition: all 0.3s ease;
}

.gallery-thumbnail:hover {
    border-color: #3498db;
    transform: translateY(-2px);
}

.gallery-thumbnail.active {
    border-color: #3498db;
}

.gallery-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Modal Info Sections */
.modal-info {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.info-section {
    background: #f8fafc;
    border-radius: 12px;
    padding: 20px;
}

.info-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.info-icon {
    color: #3498db;
    flex-shrink: 0;
}

.info-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #2c3e50;
    margin: 0;
}

.info-content {
    color: #546e7a;
    line-height: 1.6;
}

.room-type-label {
    display: inline-block;
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    color: white;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
    margin-bottom: 10px;
}

.room-description {
    margin: 0;
    font-size: 1rem;
}

/* Features Grid */
.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
}

.feature-item:hover {
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.15);
    transform: translateY(-2px);
}

.feature-icon {
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.125rem;
    flex-shrink: 0;
}

.feature-content {
    flex: 1;
}

.feature-label {
    display: block;
    font-size: 0.75rem;
    color: #90a4ae;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 2px;
}

.feature-value {
    display: block;
    font-size: 1rem;
    font-weight: 600;
    color: #2c3e50;
}

/* Amenities List */
.amenities-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 12px;
}

.amenity-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    transition: all 0.2s ease;
}

.amenity-item:hover {
    box-shadow: 0 3px 10px rgba(52, 152, 219, 0.12);
}

.amenity-icon {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.875rem;
    flex-shrink: 0;
}

.amenity-name {
    font-size: 0.9375rem;
    color: #37474f;
    font-weight: 500;
}

/* Additional Info */
.additional-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 15px;
}

.additional-info-item {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.info-label {
    font-size: 0.875rem;
    color: #78909c;
    font-weight: 500;
}

.info-value {
    font-size: 1rem;
    color: #2c3e50;
    font-weight: 600;
}

.note-info {
    padding-top: 10px;
    border-top: 1px solid #e0e0e0;
}

.note-info .info-value {
    margin-top: 5px;
    font-weight: 400;
    line-height: 1.6;
}

/* Modal Footer */
.modal-footer {
    border-top: 2px solid #e8f4f8;
    padding: 20px 30px;
    background: #f8fafc;
    flex-shrink: 0;
}

.modal-price-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.price-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.price-label {
    font-size: 0.875rem;
    color: #78909c;
    font-weight: 500;
}

.price-display {
    display: flex;
    align-items: baseline;
    gap: 8px;
}

.price-amount {
    font-size: 2rem;
    font-weight: 700;
    color: #3498db;
}

.price-unit {
    font-size: 1rem;
    color: #78909c;
}

/* Modal Actions */
.modal-actions {
    display: flex;
    gap: 12px;
}

.btn-modal-cancel,
.btn-modal-book {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    border: none;
    text-decoration: none;
}

.btn-modal-cancel {
    background: white;
    color: #546e7a;
    border: 2px solid #e0e0e0;
}

.btn-modal-cancel:hover {
    background: #f5f5f5;
    border-color: #bdbdbd;
}

.btn-modal-book {
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
}

.btn-modal-book:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
}

/* Responsive Design */
@media (max-width: 768px) {
    .modal-container {
        max-width: 100%;
        max-height: 100vh;
        border-radius: 0;
    }

    .modal-header {
        padding: 20px;
    }

    .modal-title {
        font-size: 1.5rem;
    }

    .modal-body {
        padding: 20px;
    }

    .gallery-main {
        height: 250px;
    }

    .features-grid,
    .amenities-list {
        grid-template-columns: 1fr;
    }

    .modal-price-section {
        flex-direction: column;
        align-items: stretch;
    }

    .price-amount {
        font-size: 1.5rem;
    }

    .modal-actions {
        width: 100%;
    }

    .btn-modal-cancel,
    .btn-modal-book {
        flex: 1;
        justify-content: center;
    }
}

/* Scrollbar Styling */
.modal-body::-webkit-scrollbar {
    width: 8px;
}

.modal-body::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.modal-body::-webkit-scrollbar-thumb {
    background: #3498db;
    border-radius: 10px;
}

.modal-body::-webkit-scrollbar-thumb:hover {
    background: #2980b9;
}
</style>

<script>
// Open Room Detail Modal
function openRoomModal(roomId) {
    // Show modal with loading state
    const modal = document.getElementById('roomDetailModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';

    // Fetch room details via AJAX
    fetch(`/api/phong/${roomId}`)
        .then(response => response.json())
        .then(data => {
            populateRoomModal(data);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Không thể tải thông tin phòng. Vui lòng thử lại!');
            closeRoomModal();
        });
}

// Close Room Detail Modal
function closeRoomModal() {
    const modal = document.getElementById('roomDetailModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Populate Modal with Room Data
function populateRoomModal(room) {
    // Basic Info
    document.getElementById('modalRoomName').textContent = room.ten_phong;
    document.getElementById('modalRoomType').textContent = room.loai_phong.ten_loai_phong;
    document.getElementById('modalRoomDescription').textContent = room.loai_phong.mo_ta || 'Không có mô tả';
    
    // Badge
    const badge = document.getElementById('modalRoomBadge');
    badge.textContent = room.trang_thai_text;
    badge.className = 'modal-badge';
    badge.style.background = getBadgeColor(room.trang_thai);
    
    // Thumbnails and Main Image (if available)
    const thumbnailsContainer = document.getElementById('modalThumbnails');
    thumbnailsContainer.innerHTML = '';
    
    if (room.thu_vien_anh && room.thu_vien_anh.length > 0) {
        // Set first image from gallery as main image
        document.getElementById('modalMainImage').src = room.thu_vien_anh[0];
        document.getElementById('modalMainImage').alt = room.ten_phong;
        
        // Create thumbnails from gallery
        room.thu_vien_anh.forEach((img, index) => {
            const thumb = document.createElement('div');
            thumb.className = 'gallery-thumbnail' + (index === 0 ? ' active' : '');
            thumb.innerHTML = `<img src="${img}" alt="Thumbnail ${index + 1}">`;
            thumb.onclick = () => {
                document.getElementById('modalMainImage').src = img;
                document.querySelectorAll('.gallery-thumbnail').forEach(t => t.classList.remove('active'));
                thumb.classList.add('active');
            };
            thumbnailsContainer.appendChild(thumb);
        });
    } else {
        // Fallback to default image if no gallery
        document.getElementById('modalMainImage').src = room.hinh_anh;
        document.getElementById('modalMainImage').alt = room.ten_phong;
    }
    
    // Features
    const featuresContainer = document.getElementById('modalFeatures');
    featuresContainer.innerHTML = `
        <div class="feature-item">
            <div class="feature-icon">👥</div>
            <div class="feature-content">
                <span class="feature-label">Sức chứa</span>
                <span class="feature-value">${room.loai_phong.suc_chua} người</span>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">📐</div>
            <div class="feature-content">
                <span class="feature-label">Diện tích</span>
                <span class="feature-value">${room.loai_phong.dien_tich} m²</span>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">🛏️</div>
            <div class="feature-content">
                <span class="feature-label">Giường</span>
                <span class="feature-value">${room.loai_phong.so_giuong} ${room.loai_phong.loai_giuong}</span>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">🚪</div>
            <div class="feature-content">
                <span class="feature-label">Số phòng</span>
                <span class="feature-value">${room.so_phong}</span>
            </div>
        </div>
    `;
    
    // Amenities
    const amenitiesContainer = document.getElementById('modalAmenities');
    amenitiesContainer.innerHTML = '';
    if (room.tien_nghis && room.tien_nghis.length > 0) {
        room.tien_nghis.forEach(amenity => {
            const amenityItem = document.createElement('div');
            amenityItem.className = 'amenity-item';
            amenityItem.innerHTML = `
                <div class="amenity-icon">✓</div>
                <span class="amenity-name">${amenity.ten_tien_nghi}</span>
            `;
            amenitiesContainer.appendChild(amenityItem);
        });
    } else {
        amenitiesContainer.innerHTML = '<p style="color: #90a4ae;">Không có thông tin tiện nghi</p>';
    }
    
    // Additional Info
    const additionalSection = document.getElementById('modalAdditionalInfoSection');
    let hasAdditionalInfo = false;
    
    if (room.tang) {
        document.getElementById('modalFloorInfo').style.display = 'flex';
        document.getElementById('modalFloor').textContent = `Tầng ${room.tang}`;
        hasAdditionalInfo = true;
    }
    
    if (room.huong_phong) {
        document.getElementById('modalDirectionInfo').style.display = 'flex';
        document.getElementById('modalDirection').textContent = room.huong_phong;
        hasAdditionalInfo = true;
    }
    
    if (room.co_view_dep) {
        document.getElementById('modalViewInfo').style.display = 'flex';
        document.getElementById('modalView').textContent = 'View đẹp';
        hasAdditionalInfo = true;
    }
    
    if (room.ghi_chu) {
        document.getElementById('modalNoteInfo').style.display = 'block';
        document.getElementById('modalNote').textContent = room.ghi_chu;
        hasAdditionalInfo = true;
    }
    
    additionalSection.style.display = hasAdditionalInfo ? 'block' : 'none';
    
    // Price
    document.getElementById('modalPrice').textContent = new Intl.NumberFormat('vi-VN').format(room.gia_hien_tai);
    
    // Book Button
    document.getElementById('modalBookButton').href = `/dat-phong/tao/${room.id}`;
}

// Helper function for badge colors
function getBadgeColor(status) {
    switch(status) {
        case 'con_trong':
            return '#27ae60';
        case 'da_dat':
            return '#e74c3c';
        case 'dang_su_dung':
            return '#f39c12';
        case 'bao_tri':
            return '#95a5a6';
        default:
            return '#3498db';
    }
}

// Close modal when clicking outside
document.getElementById('roomDetailModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeRoomModal();
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeRoomModal();
    }
});
</script>
