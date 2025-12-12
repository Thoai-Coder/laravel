@extends('layouts.admin')

@section('title', 'Sửa phòng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">Sửa phòng: {{ $phong->ten_phong }}</h1>
    <a href="{{ route('admin.phong.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Quay lại
    </a>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.phong.update', $phong->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="loai_phong_id" class="form-label">Loại phòng <span class="text-danger">*</span></label>
                    <select name="loai_phong_id" id="loai_phong_id" class="form-select @error('loai_phong_id') is-invalid @enderror" required>
                        <option value="">-- Chọn loại phòng --</option>
                        @foreach($loaiPhongs as $loaiPhong)
                            <option value="{{ $loaiPhong->id }}" 
                                data-gia="{{ $loaiPhong->gia_mac_dinh }}"
                                {{ (old('loai_phong_id', $phong->loai_phong_id) == $loaiPhong->id) ? 'selected' : '' }}>
                                {{ $loaiPhong->ten_loai }} - {{ number_format($loaiPhong->gia_mac_dinh, 0, ',', '.') }} VNĐ
                            </option>
                        @endforeach
                    </select>
                    @error('loai_phong_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="so_phong" class="form-label">Số phòng <span class="text-danger">*</span></label>
                    <input type="text" name="so_phong" id="so_phong" class="form-control @error('so_phong') is-invalid @enderror" value="{{ old('so_phong', $phong->so_phong) }}" required>
                    @error('so_phong')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="ten_phong" class="form-label">Tên phòng <span class="text-danger">*</span></label>
                    <input type="text" name="ten_phong" id="ten_phong" class="form-control @error('ten_phong') is-invalid @enderror" value="{{ old('ten_phong', $phong->ten_phong) }}" required>
                    @error('ten_phong')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="gia_hien_tai" class="form-label">Giá hiện tại (VNĐ) <span class="text-danger">*</span></label>
                    <input type="number" name="gia_hien_tai" id="gia_hien_tai" class="form-control @error('gia_hien_tai') is-invalid @enderror" value="{{ old('gia_hien_tai', $phong->gia_hien_tai) }}" min="0" step="1000" required>
                    @error('gia_hien_tai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="tang" class="form-label">Tầng</label>
                    <input type="number" name="tang" id="tang" class="form-control @error('tang') is-invalid @enderror" value="{{ old('tang', $phong->tang) }}" min="1">
                    @error('tang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="trang_thai" class="form-label">Trạng thái <span class="text-danger">*</span></label>
                    <select name="trang_thai" id="trang_thai" class="form-select @error('trang_thai') is-invalid @enderror" required>
                        <option value="con_trong" {{ old('trang_thai', $phong->trang_thai) == 'con_trong' ? 'selected' : '' }}>Còn trống</option>
                        <option value="da_dat" {{ old('trang_thai', $phong->trang_thai) == 'da_dat' ? 'selected' : '' }}>Đã đặt</option>
                    </select>
                    @error('trang_thai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label for="mo_ta" class="form-label">Mô tả</label>
                    <textarea name="mo_ta" id="mo_ta" class="form-control @error('mo_ta') is-invalid @enderror" rows="4">{{ old('mo_ta', $phong->mo_ta) }}</textarea>
                    @error('mo_ta')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Tiện nghi</label>
                    <div class="row">
                        @php
                            $selectedTienNghis = old('tien_nghis', $phong->tienNghis->pluck('id')->toArray());
                        @endphp
                        @foreach($tienNghis as $tienNghi)
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="tien_nghis[]" value="{{ $tienNghi->id }}" id="tien_nghi_{{ $tienNghi->id }}" 
                                        {{ in_array($tienNghi->id, $selectedTienNghis) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="tien_nghi_{{ $tienNghi->id }}">
                                        <i class="{{ $tienNghi->icon }} me-1"></i> {{ $tienNghi->ten_tien_nghi }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.phong.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>Hủy
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Cập nhật
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto fill giá từ loại phòng
    document.getElementById('loai_phong_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const gia = selectedOption.getAttribute('data-gia');
            if (gia) {
                document.getElementById('gia_hien_tai').value = gia;
            }
        }
    });
</script>
@endpush
