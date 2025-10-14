<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('soap_notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('logbook_id')->nullable();
            $table->text('subjective')->nullable();
            $table->text('objective')->nullable();
            $table->text('assessment')->nullable();
            $table->text('plan')->nullable();
            $table->timestamps();

            $table->foreign('logbook_id')->references('id')->on('logbooks')->onDelete('cascade');
        });

    }

    public function down()
    {
        Schema::dropIfExists('soap_notes');
    }
};
