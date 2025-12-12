<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tạo user mẫu
        User::factory()->create([
            'ho_ten' => 'Admin User',
            'email' => 'admin@example.com',
            'vai_tro' => 'admin',
        ]);

        User::factory()->create([
            'ho_ten' => 'Manager User',
            'email' => 'manager@example.com',
            'vai_tro' => 'manager',
        ]);

        User::factory(10)->create([
            'vai_tro' => 'customer',
        ]);

        // Seed dữ liệu khách sạn
        $this->call([
            LoaiPhongSeeder::class,
            TienNghiSeeder::class,
            PhongSeeder::class,
        ]);
    }
}
