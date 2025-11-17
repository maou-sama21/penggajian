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
    Schema::table('users', function (Blueprint $table) {
        $table->integer('salary_per_day')->default(100000)->after('role'); // nilai default 100rb
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('salary_per_day');
    });
}
};
