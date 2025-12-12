@extends('layouts.admin')

@section('title', 'Quản lý phòng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">Quản lý phòng</h1>
    <a href="{{ route('admin.phong.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Thêm phòng mới
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form action="{{ route('admin.phong.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo tên, số phòng..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="loai_phong_id" class="form-select">
                    <option value="">Tất cả loại phòng</option>
                    @foreach($loaiPhongs as $loaiPhong)
                        <option value="{{ $loaiPhong->id }}" {{ request('loai_phong_id') == $loaiPhong->id ? 'selected' : '' }}>
                            {{ $loaiPhong->ten_loai }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="trang_thai" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    <option value="con_trong" {{ request('trang_thai') == 'con_trong' ? 'selected' : '' }}>Còn trống</option>
                    <option value="da_dat" {{ request('trang_thai') == 'da_dat' ? 'selected' : '' }}>Đã đặt</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i>Tìm
                </button>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Số phòng</th>
                        <th>Tên phòng</th>
                        <th>Loại phòng</th>
                        <th>Giá</th>
                        <th>Tầng</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($phongs as $phong)
                        <tr>
                            <td><strong>{{ $phong->so_phong }}</strong></td>
                            <td>{{ $phong->ten_phong }}</td>
                            <td>{{ $phong->loaiPhong->ten_loai ?? 'N/A' }}</td>
                            <td><strong>{{ number_format($phong->gia_hien_tai, 0, ',', '.') }} VNĐ</strong></td>
                            <td>{{ $phong->tang ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $phong->trang_thai == 'con_trong' ? 'success' : 'warning' }}">
                                    {{ $phong->trang_thai_text }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.phong.edit', $phong->id) }}" class="btn btn-sm btn-warning" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.phong.destroy', $phong->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa phòng này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Không tìm thấy phòng nào</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($phongs->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $phongs->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
