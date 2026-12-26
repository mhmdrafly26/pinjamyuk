<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code')->unique();
            $table->string('name');
            $table->foreignId('category_id')->constrained('categories');
            $table->foreignId('sub_category_id')->constrained('sub_categories');
            $table->string('brand');
            $table->string('model');
            $table->string('serial_number')->unique();
            $table->string('imei')->nullable();
            $table->enum('condition', ['baik', 'perlu_perawatan', 'rusak'])->default('baik');
            $table->enum('status', ['tersedia', 'dipinjam', 'maintenance', 'rusak'])->default('tersedia');
            $table->text('accessories_included')->nullable();
            $table->text('specification')->nullable();
            $table->string('photo')->nullable();
            $table->text('condition_notes')->nullable();
            $table->decimal('item_value', 12, 2);
            $table->enum('value_tier', ['tinggi', 'menengah', 'rendah']);
            $table->decimal('daily_fine_rate', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};