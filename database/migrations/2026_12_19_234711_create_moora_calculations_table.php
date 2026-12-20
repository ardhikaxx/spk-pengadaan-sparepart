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
        Schema::create('moora_calculations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('calculated_by_label', 100);
            $table->timestamp('calculated_at')->index();
            $table->unsignedInteger('spareparts_count')->default(0);
            $table->string('top_sparepart_name', 255)->nullable();
            $table->string('top_sparepart_code', 50)->nullable();
            $table->decimal('top_yi_score', 12, 8)->nullable();
            $table->json('criteria_snapshot');
            $table->json('sum_squares');
            $table->json('denominators');
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('moora_calculations');
    }
};
