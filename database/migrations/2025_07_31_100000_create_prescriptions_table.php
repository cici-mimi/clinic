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
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('patient_name'); // This is the name of the patient to whom the prescription is given.
            $table->date('birthdate');
            $table->string('medication'); //This is the medication you want to prescribe.
            $table->string('strength'); //This is the dosage of the medication.
            $table->text('route'); // Route can be oral, intravenous, etc. This field can hold detailed instructions.
            $table->string('amount');
            $table->string('frequency')->nullable(); // how often you want the patient to take the medication.
            $table->string('why'); // This field can hold the reason for the prescription.
            $table->date('start_date'); // The date when the prescription starts.
            $table->date('end_date'); // The date when the prescription ends.
            $table->enum('status', ['active', 'completed', 'cancelled'])->default('active'); // Status can be active, completed, or cancelled.
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade'); // Assuming you want to link the prescription to a user.
            $table->foreignId('booking_id')->nullable()->constrained()->onDelete('cascade'); // Assuming you want to link the prescription to a patient.
            
            $table->timestamps(); //This will automatically manage created_at and updated_at timestamps.
        
            
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }



    
};



