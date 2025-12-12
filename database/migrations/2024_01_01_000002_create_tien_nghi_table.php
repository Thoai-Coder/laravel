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
        Schema::create('tien_nghi', function (Blueprint $table) {
            $table->id();
            $table->string('ten_tien_nghi', 100); // WiFi, Điều hòa, TV, Minibar, Bồn tắm, Jacuzzi, etc
            $table->string('ma_tien_nghi', 50)->unique(); // wifi, dieu_hoa, tv, minibar
            $table->text('mo_ta')->nullable();
            $table->string('nhom_tien_nghi', 50)->nullable(); // co_ban, cao_cap, dac_biet
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tien_nghi');
    }
};
