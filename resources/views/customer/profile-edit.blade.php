@extends('layouts.customer')

@section('title', 'Chỉnh Sửa Thông Tin')

@section('content')
<div class="page-header">
    <h1 class="page-title">Chỉnh Sửa Thông Tin</h1>
</div>

<div class="profile-container">
    <div class="profile-card">
        <form action="{{ route('customer.profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="ho_ten" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                <input 
                    type="text" 
                    class="form-control @error('ho_ten') is-invalid @enderror" 
                    id="ho_ten" 
                    name="ho_ten" 
                    value="{{ old('ho_ten', auth()->user()->ho_ten) }}"
                    required
                >
                @error('ho_ten')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input 
                    type="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    id="email" 
                    name="email" 
                    value="{{ old('email', auth()->user()->email) }}"
                    required
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="so_dien_thoai" class="form-label">Số điện thoại</label>
                <input 
                    type="text" 
                    class="form-control @error('so_dien_thoai') is-invalid @enderror" 
                    id="so_dien_thoai" 
                    name="so_dien_thoai" 
                    value="{{ old('so_dien_thoai', auth()->user()->so_dien_thoai) }}"
                >
                @error('so_dien_thoai')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="dia_chi" class="form-label">Địa chỉ</label>
                <textarea 
                    class="form-control @error('dia_chi') is-invalid @enderror" 
                    id="dia_chi" 
                    name="dia_chi" 
                    rows="3"
                >{{ old('dia_chi', auth()->user()->dia_chi) }}</textarea>
                @error('dia_chi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                <a href="{{ route('customer.profile') }}" class="btn btn-secondary">Hủy</a>
            </div>
        </form>
    </div>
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
    }
    
    .profile-container {
        display: flex;
        justify-content: center;
    }
    
    .profile-card {
        background: white;
        padding: 3rem;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        max-width: 600px;
        width: 100%;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        display: block;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }
    
    .text-danger {
        color: #e74c3c;
    }
    
    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    }
    
    .form-control.is-invalid {
        border-color: #e74c3c;
    }
    
    .invalid-feedback {
        color: #e74c3c;
        font-size: 0.875rem;
        margin-top: 0.25rem;
        display: block;
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }
    
    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }
    
    .btn {
        padding: 0.75rem 2rem;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.95rem;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        color: white;
        flex: 1;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
    }
    
    .btn-secondary {
        background: white;
        color: #3498db;
        border: 2px solid #3498db;
        flex: 1;
    }
    
    .btn-secondary:hover {
        background: #3498db;
        color: white;
    }
    
    @media (max-width: 768px) {
        .profile-card {
            padding: 2rem 1.5rem;
        }
        
        .form-actions {
            flex-direction: column;
        }
    }
</style>
@endpush
@endsection
