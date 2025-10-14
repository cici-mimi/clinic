<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('soap_notes', function (Blueprint $table) {
            $table->index('patient_id'); // 👈 add index
        });
    }

    public function down(): void
    {
        Schema::table('soap_notes', function (Blueprint $table) {
            $table->dropIndex(['patient_id']); // rollback
        });
    }
};

