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
        Schema::table('products', function (Blueprint $table) {
        $table->string('movement')->nullable();
        $table->string('style')->nullable();
        $table->string('diameter')->nullable();
        $table->string('ref_number')->nullable();
        $table->string('gender')->nullable();
        $table->string('water_resistance')->nullable();
        $table->string('calibre')->nullable();
        $table->string('power_reserve')->nullable();
        $table->string('material')->nullable();
        $table->string('function')->nullable();
        $table->string('strap')->nullable();
        $table->string('dial')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
        $table->dropColumn(['movement', 'style', 'diameter', 'ref_number', 'gender', 'water_resistance', 'calibre', 'power_reserve', 'material', 'function', 'strap', 'dial']);
        });
    }
};
