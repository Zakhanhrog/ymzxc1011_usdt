<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMerchantIdToSellOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sell_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('merchant_id')->nullable()->after('user_id');
            // Bạn có thể thêm foreign key nếu cần để đảm bảo tính toàn vẹn dữ liệu
            // $table->foreign('merchant_id')->references('id')->on('merchants')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sell_orders', function (Blueprint $table) {
            // $table->dropForeign(['merchant_id']);
            $table->dropColumn('merchant_id');
        });
    }
}