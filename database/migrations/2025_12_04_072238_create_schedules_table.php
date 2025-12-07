<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->string('college');
            $table->string('course');
            $table->string('year_level');
            $table->string('section');
            $table->timestamps();
            
            // Add unique constraint
            $table->unique(['college', 'course', 'year_level', 'section'], 'schedules_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};