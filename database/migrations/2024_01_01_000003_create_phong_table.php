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
        Schema::create('phong', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loai_phong_id')->constrained('loai_phong')->onDelete('cascade');
            $table->string('so_phong', 20)->unique(); // Số phòng: 101, 102, 201, etc
            $table->string('ten_phong', 100); // Tên phòng
            $table->integer('tang'); // Tầng
            $table->enum('trang_thai', ['con_trong', 'da_dat'])->default('con_trong');
            $table->text('mo_ta')->nullable();
            $table->decimal('gia_hien_tai', 12, 2); // Giá hiện tại (có thể khác giá mặc định)
            $table->string('hinh_anh')->nullable(); // URL hình ảnh chính
            $table->json('thu_vien_anh')->nullable(); // Mảng các URL hình ảnh
            $table->timestamps();
            $table->softDeletes();

            $table->index('trang_thai');
            $table->index('loai_phong_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phong');
    }
};
