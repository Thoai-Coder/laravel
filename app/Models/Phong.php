<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Phong extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'phong';

    protected $fillable = [
        'loai_phong_id',
        'so_phong',
        'ten_phong',
        'tang',
        'trang_thai',
        'mo_ta',
        'gia_hien_tai',
        'hinh_anh',
        'thu_vien_anh',
    ];

    protected $casts = [
        'gia_hien_tai' => 'decimal:2',
        'thu_vien_anh' => 'array',
        'tang' => 'integer',
    ];

    /**
     * Relationship: Phòng thuộc về một loại phòng
     */
    public function loaiPhong()
    {
        return $this->belongsTo(LoaiPhong::class, 'loai_phong_id');
    }

    /**
     * Relationship: Nhiều phòng có nhiều tiện nghi (Many to Many)
     */
    public function tienNghis()
    {
        return $this->belongsToMany(TienNghi::class, 'phong_tien_nghi', 'phong_id', 'tien_nghi_id')
            ->withPivot('so_luong')
            ->withTimestamps();
    }

    /**
     * Relationship: Một phòng có nhiều đặt phòng
     */
    public function datPhongs()
    {
        return $this->hasMany(DatPhong::class, 'phong_id');
    }

    /**
     * Scope: Lọc theo trạng thái
     */
    public function scopeTrangThai($query, $trangThai)
    {
        return $query->where('trang_thai', $trangThai);
    }

    /**
     * Scope: Chỉ lấy phòng còn trống
     */
    public function scopeConTrong($query)
    {
        return $query->where('trang_thai', 'con_trong');
    }

    /**
     * Scope: Lọc theo loại phòng
     */
    public function scopeLoaiPhong($query, $loaiPhongId)
    {
        return $query->where('loai_phong_id', $loaiPhongId);
    }

    /**
     * Scope: Lọc theo khoảng giá
     */
    public function scopeKhoangGia($query, $min, $max)
    {
        return $query->whereBetween('gia_hien_tai', [$min, $max]);
    }

    /**
     * Accessor: Format giá tiền
     */
    public function getGiaHienTaiFormatAttribute()
    {
        return number_format($this->gia_hien_tai, 0, ',', '.') . ' VNĐ';
    }

    /**
     * Kiểm tra phòng có trống trong khoảng thời gian không
     */
    public function isTrongTrongKhoang($ngayNhan, $ngayTra)
    {
        return !$this->datPhongs()
            ->whereIn('trang_thai', ['da_xac_nhan', 'dang_su_dung'])
            ->where(function ($query) use ($ngayNhan, $ngayTra) {
                $query->whereBetween('ngay_nhan_phong', [$ngayNhan, $ngayTra])
                    ->orWhereBetween('ngay_tra_phong', [$ngayNhan, $ngayTra])
                    ->orWhere(function ($q) use ($ngayNhan, $ngayTra) {
                        $q->where('ngay_nhan_phong', '<=', $ngayNhan)
                          ->where('ngay_tra_phong', '>=', $ngayTra);
                    });
            })
            ->exists();
    }

    /**
     * Lấy badge class theo trạng thái
     */
    public function getTrangThaiBadgeAttribute()
    {
        return match($this->trang_thai) {
            'con_trong' => 'badge',
            'da_dat' => 'badge-popular',
            default => 'badge',
        };
    }

    /**
     * Lấy text tiếng Việt theo trạng thái
     */
    public function getTrangThaiTextAttribute()
    {
        return match($this->trang_thai) {
            'con_trong' => 'Còn trống',
            'da_dat' => 'Đã đặt',
            default => 'Không xác định',
        };
    }
}
