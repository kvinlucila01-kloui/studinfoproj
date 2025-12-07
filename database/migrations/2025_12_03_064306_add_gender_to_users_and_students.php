<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('gender')->nullable()->after('birthday');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->string('gender')->nullable()->after('birthday');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('gender');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('gender');
        });
    }
};

