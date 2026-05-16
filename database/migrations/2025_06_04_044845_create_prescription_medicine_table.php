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
        Schema::create('prescription_medicines', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('prescription_id');
            $table->unsignedBigInteger('medicine_id');

            $table->string('dosage');         // e.g., "1-0-1"
            $table->string('duration');       // e.g., "5 days"
            $table->string('instructions')->nullable(); // e.g., "After meals"

            $table->timestamps();

            // Foreign keys
            $table->foreign('prescription_id')->references('id')->on('prescriptions')->onDelete('cascade');
            $table->foreign('medicine_id')->references('id')->on('medicines')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescription_medicines');
    }
};
