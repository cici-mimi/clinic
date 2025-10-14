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
        Schema::create('vaccines', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Vaccine name
            $table->string('manufacturer')->nullable();
            $table->string('disease_targeted')->nullable();
            $table->integer('dose_count')->nullable(); // Number of doses
            $table->integer('interval_days')->nullable(); // Days between doses
            $table->string('age_group')->nullable(); // e.g. "12+", "Infants"
            $table->string('route')->nullable(); // e.g. "IM", "Oral"
            $table->string('form')->nullable(); // e.g. "Liquid"
            $table->string('storage_temp')->nullable(); // e.g. "2–8°C"
            $table->date('expiry_date')->nullable();
            $table->string('batch_number')->nullable();
            $table->decimal('price', 8, 2)->default(0.00); // ₱ price
            $table->integer('stock_quantity')->nullable();
            $table->text('description')->nullable();
            $table->text('side_effects')->nullable();
            $table->text('notes')->nullable();
            $table->string('image')->nullable(); // Path to uploaded image
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vaccines');
    }
};
