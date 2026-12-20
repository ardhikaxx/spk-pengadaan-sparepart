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
        Schema::create('spareparts', function (Blueprint $table) {
            $table->id();
            $table->string('material_number', 50)->unique();
            $table->string('description', 255);
            $table->unsignedInteger('current_stock')->default(0);
            $table->unsignedInteger('rop')->default(0);
            $table->unsignedInteger('lead_time_days')->default(1);
            $table->unsignedInteger('annual_usage')->default(0);
            $table->unsignedBigInteger('unit_price')->default(0);
            $table->unsignedTinyInteger('criticality')->default(3);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spareparts');
    }
};
