<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TienNghi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tien_nghi';

    protected $fillable = [
        'ten_tien_nghi',
        'ma_tien_nghi',
        'mo_ta',
        'nhom_tien_nghi',
    ];

    protected $casts = [];

    /**
     * Relationship: Nhiều phòng có nhiều tiện nghi (Many to Many)
     */
    public function phongs()
    {
        return $this->belongsToMany(Phong::class, 'phong_tien_nghi', 'tien_nghi_id', 'phong_id')
            ->withPivot('so_luong')
            ->withTimestamps();
    }

}
