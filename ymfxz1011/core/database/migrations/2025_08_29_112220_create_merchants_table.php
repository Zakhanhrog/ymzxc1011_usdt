<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMerchantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('merchants', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên thương nhân
            $table->string('username')->unique(); // Username hiển thị
            $table->string('avatar')->nullable(); // Avatar thương nhân
            $table->integer('total_orders')->default(0); // Tổng số lệnh
            $table->decimal('success_rate', 5, 2)->default(0); // Tỷ lệ thành công (%)
            $table->decimal('like_rate', 5, 2)->default(0); // Tỷ lệ like (%)
            $table->decimal('rate', 10, 8)->default(26.713); // Rate USDT
            $table->decimal('min_limit', 15, 2)->default(300000); // Giới hạn tối thiểu (VND)
            $table->decimal('max_limit', 15, 2)->default(1500000); // Giới hạn tối đa (VND)
            $table->decimal('available_amount', 15, 8)->default(0); // Số tiền khả dụng (USDT)
            $table->integer('time_limit')->default(15); // Thời gian giao dịch (phút)
            $table->boolean('is_featured')->default(false); // Được quảng cáo
            $table->boolean('is_verified')->default(false); // Đã xác minh
            $table->boolean('status')->default(true); // Trạng thái hoạt động
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('merchants');
    }
}
