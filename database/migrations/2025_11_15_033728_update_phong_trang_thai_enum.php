<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Cập nhật các phòng có trạng thái dang_su_dung hoặc bao_tri về con_trong
        DB::table('phong')
            ->whereIn('trang_thai', ['dang_su_dung', 'bao_tri'])
            ->update(['trang_thai' => 'con_trong']);
        
        // Thay đổi ENUM để chỉ còn 2 giá trị
        DB::statement("ALTER TABLE phong MODIFY COLUMN trang_thai ENUM('con_trong', 'da_dat') DEFAULT 'con_trong'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Khôi phục lại ENUM với 4 giá trị
        DB::statement("ALTER TABLE phong MODIFY COLUMN trang_thai ENUM('con_trong', 'da_dat', 'dang_su_dung', 'bao_tri') DEFAULT 'con_trong'");
    }
};
