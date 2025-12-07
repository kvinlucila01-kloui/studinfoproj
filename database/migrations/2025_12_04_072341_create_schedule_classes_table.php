<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedule_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained('schedules')->onDelete('cascade');
            $table->string('subject');
            $table->string('instructor');
            $table->string('day');
            $table->string('room')->nullable();
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();
            
            // Add index for better performance
            $table->index(['schedule_id', 'day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_classes');
    }
};