<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class bookingsTable extends Migration
{
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('available_slot_id')->constrained('available_slots')->onDelete('cascade');
            // $table->foreignId('prescription_id')->nullable()->constrained()->onDelete('cascade');

            $table->string('status')->default('pending');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('sex', 20)->nullable();
            $table->date('birthday')->nullable();
            $table->integer('age')->nullable();
            $table->string('contact_number', 50)->nullable();
            $table->text('address')->nullable();
            $table->float('height')->nullable();
            $table->float('weight')->nullable();
            $table->text('findings')->nullable();

            $table->dateTime('scheduled_at')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};
