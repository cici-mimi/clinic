<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add 'photo' column to the 'doctors' table
        Schema::table('doctors', function (Blueprint $table) {
            // $table->string('photo')->nullable(); // Laravel adds it at the end
        });
    }

    public function down(): void
    {
        // Remove 'photo' column if rolling back
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn('photo');
        });
    }
};
