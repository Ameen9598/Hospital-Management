<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->date('appointment_date');
            $table->string('slot_time', 30);
            $table->unsignedInteger('token_number');
            $table->enum('status', ['Waiting', 'In Consultation', 'Completed', 'Cancelled'])->default('Waiting');
            $table->enum('visit_type', ['New', 'Follow-up'])->default('New');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['appointment_date', 'token_number']);
            $table->index(['doctor_id', 'appointment_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
