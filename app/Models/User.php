<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the password for the user.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->mat_khau;
    }

    /**
     * Get the name of the unique identifier for the user.
     *
     * @return string
     */
    public function getAuthIdentifierName()
    {
        return 'id';
    }

    /**
     * Get the unique identifier for the user.
     *
     * @return mixed
     */
    public function getAuthIdentifier()
    {
        return $this->id;
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'ho_ten',
        'email',
        'mat_khau',
        'vai_tro',
        'dia_chi',
        'so_dien_thoai',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'mat_khau',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mat_khau' => 'hashed',
        ];
    }

    /**
     * Relationship: Một user có nhiều đặt phòng
     */
    public function datPhongs()
    {
        return $this->hasMany(DatPhong::class);
    }

    /**
     * Kiểm tra có phải admin không
     */
    public function isAdmin()
    {
        return $this->vai_tro === 'admin';
    }

    /**
     * Kiểm tra có phải manager không
     */
    public function isManager()
    {
        return $this->vai_tro === 'manager';
    }

    /**
     * Kiểm tra có phải customer không
     */
    public function isCustomer()
    {
        return $this->vai_tro === 'customer';
    }

    /**
     * Kiểm tra có quyền admin (admin hoặc manager)
     */
    public function hasAdminAccess()
    {
        return in_array($this->vai_tro, ['admin', 'manager']);
    }
}
