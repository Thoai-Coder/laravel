<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoaiPhong extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'loai_phong';

    protected $fillable = [
        'ten_loai_phong',
        'mo_ta',
        'suc_chua',
        'dien_tich',
        'gia_mac_dinh',
        'loai_giuong',
        'so_giuong',
    ];

    protected $casts = [
        'dien_tich' => 'decimal:2',
        'gia_mac_dinh' => 'decimal:2',
        'suc_chua' => 'integer',
        'so_giuong' => 'integer',
    ];

    /**
     * Relationship: Một loại phòng có nhiều phòng
     */
    public function phongs()
    {
        return $this->hasMany(Phong::class, 'loai_phong_id');
    }

    /**
     * Accessor: Alias cho ten_loai_phong
     */
    public function getTenLoaiAttribute()
    {
        return $this->ten_loai_phong;
    }

    /**
     * Accessor: Format giá tiền
     */
    public function getGiaMacDinhFormatAttribute()
    {
        return number_format($this->gia_mac_dinh, 0, ',', '.') . ' VNĐ';
    }

    /**
     * Lấy số phòng trống của loại phòng này
     */
    public function getSoPhongTrongAttribute()
    {
        return $this->phongs()->where('trang_thai', 'con_trong')->count();
    }
}
