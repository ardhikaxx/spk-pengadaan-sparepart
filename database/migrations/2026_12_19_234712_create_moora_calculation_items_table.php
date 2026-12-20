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
        Schema::create('moora_calculation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('moora_calculation_id')->constrained('moora_calculations')->cascadeOnDelete();
            $table->foreignId('sparepart_id')->nullable()->constrained('spareparts')->nullOnDelete();
            $table->string('alt_code', 15);
            $table->string('material_number', 50);
            $table->string('description', 255);
            $table->unsignedInteger('current_stock')->default(0);
            $table->unsignedInteger('rop')->default(0);
            $table->integer('rop_gap')->default(0);
            $table->unsignedInteger('lead_time_days')->default(1);
            $table->unsignedInteger('annual_usage')->default(0);
            $table->unsignedBigInteger('unit_price')->default(0);
            $table->unsignedTinyInteger('criticality')->default(3);
            $table->json('raw_values');
            $table->json('normalized_values');
            $table->json('weighted_values');
            $table->decimal('benefit_sum', 12, 8);
            $table->decimal('cost_sum', 12, 8);
            $table->decimal('yi_score', 12, 8);
            $table->unsignedInteger('rank');
            $table->string('priority', 20);
            $table->timestamps();

            $table->index(['moora_calculation_id', 'rank']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('moora_calculation_items');
    }
};
