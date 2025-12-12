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
        Schema::create('loai_phong', function (Blueprint $table) {
            $table->id();
            $table->string('ten_loai_phong', 100); // Standard, Deluxe, Suite, VIP, Family, Executive
            $table->text('mo_ta')->nullable();
            $table->integer('suc_chua'); // Số người tối đa
            $table->decimal('dien_tich', 8, 2)->nullable(); // m²
            $table->decimal('gia_mac_dinh', 12, 2); // Giá mặc định (VNĐ/đêm)
            $table->string('loai_giuong', 100)->nullable(); // Loại giường: đôi, queen, king
            $table->integer('so_giuong')->default(1); // Số lượng giường
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loai_phong');
    }
};
