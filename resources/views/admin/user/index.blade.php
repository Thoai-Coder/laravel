@extends('layouts.admin')

@section('title', 'Quản lý người dùng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">Quản lý người dùng</h1>
    <a href="{{ route('admin.user.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Thêm người dùng
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form action="{{ route('admin.user.index') }}" method="GET" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo tên, email, số điện thoại..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="vai_tro" class="form-select">
                    <option value="">Tất cả vai trò</option>
                    <option value="admin" {{ request('vai_tro') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="manager" {{ request('vai_tro') == 'manager' ? 'selected' : '' }}>Manager</option>
                    <option value="customer" {{ request('vai_tro') == 'customer' ? 'selected' : '' }}>Customer</option>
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
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Vai trò</th>
                        <th>Ngày tạo</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td><strong>{{ $user->ho_ten }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->so_dien_thoai ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $user->vai_tro == 'admin' ? 'danger' : ($user->vai_tro == 'manager' ? 'warning' : 'info') }}">
                                    {{ ucfirst($user->vai_tro) }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-sm btn-warning" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($user->id != auth()->id())
                                    <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa người dùng này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Không tìm thấy người dùng nào</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
