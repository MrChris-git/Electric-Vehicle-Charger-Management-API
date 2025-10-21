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
        Schema::table('evchargerlocations', function (Blueprint $table) {
            $table->string('map_type')->nullable()->after('address_sc');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evchargerlocations', function (Blueprint $table) {
            $table->dropColumn('map_type');
        });
    }
};
