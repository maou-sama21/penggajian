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
    Schema::table('presensi', function (Blueprint $table) {
        // $table->text('qr_data')->after('tanggal');
        // $table->string('photo_path')->after('qr_data');
        // $table->decimal('latitude', 10, 7)->nullable()->after('photo_path');
        // $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        // $table->timestamp('waktu_presensi')->nullable()->after('longitude');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('presensi', function (Blueprint $table) {
            //
        });
    }
};
