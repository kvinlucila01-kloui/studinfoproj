<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('students', function (Blueprint $table) {

        
    

        // Academic
        $table->string('lrn')->nullable()->after('student_number');
        $table->string('year_level')->nullable()->after('course');
        $table->string('section')->nullable()->after('year_level');
    });
}

};
