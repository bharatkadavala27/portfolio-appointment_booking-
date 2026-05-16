<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('medicine_suggestions', function (Blueprint $table) {
            $table->id();
            $table->string('medicine_name')->nullable();
            $table->string('dosage')->nullable();
            $table->string('duration')->nullable();
            $table->string('instruction')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('medicine_suggestions');
    }
};
