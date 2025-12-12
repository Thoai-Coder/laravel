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
        Schema::create('phong_tien_nghi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('phong_id')->constrained('phong')->onDelete('cascade');
            $table->foreignId('tien_nghi_id')->constrained('tien_nghi')->onDelete('cascade');
            $table->integer('so_luong')->default(1); // Số lượng (ví dụ: 2 TV)
            $table->timestamps();

            $table->unique(['phong_id', 'tien_nghi_id']);
            $table->index('phong_id');
            $table->index('tien_nghi_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phong_tien_nghi');
    }
};
