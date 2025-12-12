<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dat_phong', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Khách hàng
            $table->foreignId('phong_id')->constrained('phong')->onDelete('cascade');
            $table->string('ma_dat_phong', 50)->unique(); // Mã đặt phòng tự động
            
            // Thông tin đặt phòng
            $table->date('ngay_nhan_phong');
            $table->date('ngay_tra_phong');
            $table->integer('so_dem'); // Số đêm
            $table->integer('so_nguoi'); // Số người
            
            // Thông tin giá
            $table->decimal('gia_phong', 12, 2); // Giá phòng/đêm tại thời điểm đặt
            $table->decimal('tong_tien', 12, 2); // Tổng tiền
            $table->decimal('tien_dat_coc', 12, 2)->default(0); // Tiền đặt cọc
            $table->decimal('con_lai', 12, 2); // Số tiền còn lại phải trả
            
            // Trạng thái
            $table->enum('trang_thai', [
                'cho_xac_nhan',
                'da_xac_nhan',
                'dang_su_dung',
                'hoan_thanh',
                'da_huy'
            ])->default('cho_xac_nhan');
            
            $table->text('yeu_cau_dac_biet')->nullable();
            
            // Thanh toán
            $table->boolean('da_thanh_toan')->default(false);
            
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'trang_thai']);
            $table->index(['phong_id', 'ngay_nhan_phong', 'ngay_tra_phong']);
            $table->index('ma_dat_phong');
            $table->index('trang_thai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dat_phong');
    }
};
