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
        Schema::create('evchargerlocations', function (Blueprint $table) {
            $table->increments('id');
            $table->string('district_en', 100)->nullable();
            $table->string('location_en', 100)->nullable();
            $table->string('address_en', 255)->nullable();
            $table->string('district_tc', 100)->nullable();
            $table->string('location_tc', 100)->nullable();
            $table->string('address_tc', 255)->nullable();
            $table->string('district_sc', 100)->nullable();
            $table->string('location_sc', 100)->nullable();
            $table->string('address_sc', 255)->nullable();
            $table->integer('standard_bs1363_no')->nullable();
            $table->integer('medium_iec62196_no')->nullable();
            $table->integer('medium_sa_ej1772_no')->nullable();
            $table->integer('medium_others_no')->nullable();
            $table->integer('quick_chademo_no')->nullable();
            $table->integer('quick_ccs_dc_combo_no')->nullable();
            $table->integer('quick_iec62196_no')->nullable();
            $table->integer('quick_gb_t20234_3_dc_no')->nullable();
            $table->integer('quick_others_no')->nullable();
            $table->string('remark_for_others', 255)->nullable();
            $table->string('data_path', 255)->nullable();
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evchargerlocations');
    }
};
