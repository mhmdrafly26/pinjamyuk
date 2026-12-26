<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained('rentals')->onDelete('cascade');
            $table->dateTime('return_date');
            $table->enum('final_condition', ['baik', 'perlu_perawatan', 'rusak']);
            $table->text('final_condition_notes')->nullable();
            $table->boolean('is_late')->default(false);
            $table->integer('late_days')->default(0);
            $table->decimal('daily_fine_rate', 10, 2)->default(0);
            $table->decimal('total_fine', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('returns');
    }
};