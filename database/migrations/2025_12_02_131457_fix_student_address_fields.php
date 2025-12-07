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
        $table->string('house_no')->nullable();
        $table->string('street')->nullable();
        $table->string('barangay')->nullable();
        $table->string('province')->nullable();
        $table->string('zip')->nullable();

        // remove incorrect column
        $table->dropColumn('address');
    });
}

public function down()
{
    Schema::table('students', function (Blueprint $table) {
        $table->dropColumn([
            'house_no', 'street', 'barangay',
            'province', 'zip'
        ]);
        $table->string('address')->nullable();
    });
}

};
