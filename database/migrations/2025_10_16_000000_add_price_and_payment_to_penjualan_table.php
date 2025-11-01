<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('penjualan', function (Blueprint $table) {
            // gunakan decimal untuk uang, dua desimal
            $table->decimal('price', 12, 2)->default(0)->after('quantity');
            $table->decimal('payment', 12, 2)->default(0)->after('price');
        });
    }

    public function down()
    {
        Schema::table('penjualan', function (Blueprint $table) {
            $table->dropColumn(['price','payment']);
        });
    }
};
