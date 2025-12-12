<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class DatPhong extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'dat_phong';

    protected $fillable = [
        'user_id',
        'phong_id',
        'ma_dat_phong',
        'ngay_nhan_phong',
        'ngay_tra_phong',
        'so_dem',
        'so_nguoi',
        'gia_phong',
        'tong_tien',
        'tien_dat_coc',
        'con_lai',
        'trang_thai',
        'yeu_cau_dac_biet',
        'da_thanh_toan',
    ];

    protected $casts = [
        'ngay_nhan_phong' => 'date',
        'ngay_tra_phong' => 'date',
        'gia_phong' => 'decimal:2',
        'tong_tien' => 'decimal:2',
        'tien_dat_coc' => 'decimal:2',
        'con_lai' => 'decimal:2',
        'da_thanh_toan' => 'boolean',
        'so_dem' => 'integer',
        'so_nguoi' => 'integer',
    ];

    /**
     * Boot model events
     */
    protected static function boot()
    {
        parent::boot();

        // Tự động tạo mã đặt phòng khi tạo mới
        static::creating(function ($model) {
            if (empty($model->ma_dat_phong)) {
                $model->ma_dat_phong = 'DP' . date('Ymd') . strtoupper(Str::random(6));
            }
        });
    }

    /**
     * Relationship: Đặt phòng thuộc về một user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: Đặt phòng thuộc về một phòng
     */
    public function phong()
    {
        return $this->belongsTo(Phong::class);
    }

    /**
     * Scope: Lọc theo trạng thái
     */
    public function scopeTrangThai($query, $trangThai)
    {
        return $query->where('trang_thai', $trangThai);
    }

    /**
     * Scope: Đặt phòng chờ xác nhận
     */
    public function scopeChoXacNhan($query)
    {
        return $query->where('trang_thai', 'cho_xac_nhan');
    }

    /**
     * Scope: Đặt phòng đã xác nhận
     */
    public function scopeDaXacNhan($query)
    {
        return $query->where('trang_thai', 'da_xac_nhan');
    }

    /**
     * Scope: Đặt phòng hoàn thành
     */
    public function scopeHoanThanh($query)
    {
        return $query->where('trang_thai', 'hoan_thanh');
    }

    /**
     * Scope: Đặt phòng của user
     */
    public function scopeCuaUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Đặt phòng trong khoảng thời gian
     */
    public function scopeTrongKhoang($query, $tuNgay, $denNgay)
    {
        return $query->where(function ($q) use ($tuNgay, $denNgay) {
            $q->whereBetween('ngay_nhan_phong', [$tuNgay, $denNgay])
              ->orWhereBetween('ngay_tra_phong', [$tuNgay, $denNgay]);
        });
    }

    /**
     * Accessor: Format tổng tiền
     */
    public function getTongTienFormatAttribute()
    {
        return number_format($this->tong_tien, 0, ',', '.') . ' VNĐ';
    }

    /**
     * Accessor: Format tiền đặt cọc
     */
    public function getTienDatCocFormatAttribute()
    {
        return number_format($this->tien_dat_coc, 0, ',', '.') . ' VNĐ';
    }

    /**
     * Accessor: Format tiền còn lại
     */
    public function getConLaiFormatAttribute()
    {
        return number_format($this->con_lai, 0, ',', '.') . ' VNĐ';
    }

    /**
     * Lấy màu trạng thái
     */
    public function getTrangThaiColorAttribute()
    {
        return match($this->trang_thai) {
            'cho_xac_nhan' => 'warning',
            'da_xac_nhan' => 'info',
            'dang_su_dung' => 'primary',
            'hoan_thanh' => 'success',
            'da_huy' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Lấy text tiếng Việt theo trạng thái
     */
    public function getTrangThaiTextAttribute()
    {
        return match($this->trang_thai) {
            'cho_xac_nhan' => 'Chờ xác nhận',
            'da_xac_nhan' => 'Đã xác nhận',
            'dang_su_dung' => 'Đang sử dụng',
            'hoan_thanh' => 'Hoàn thành',
            'da_huy' => 'Đã hủy',
            default => 'Không xác định',
        };
    }

    /**
     * Tính tổng tiền dựa trên giá phòng và số đêm
     */
    public function tinhTongTien()
    {
        $this->tong_tien = $this->gia_phong * $this->so_dem;
        $this->con_lai = $this->tong_tien - $this->tien_dat_coc;
        return $this->tong_tien;
    }

    /**
     * Xác nhận đặt phòng
     */
    public function xacNhan()
    {
        $this->trang_thai = 'da_xac_nhan';
        return $this->save();
    }

    /**
     * Hủy đặt phòng
     */
    public function huy()
    {
        $this->trang_thai = 'da_huy';
        return $this->save();
    }

    /**
     * Check-in
     */
    public function checkIn()
    {
        $this->trang_thai = 'dang_su_dung';
        return $this->save();
    }

    /**
     * Check-out
     */
    public function checkOut()
    {
        $this->trang_thai = 'hoan_thanh';
        $this->da_thanh_toan = true;
        return $this->save();
    }
}
