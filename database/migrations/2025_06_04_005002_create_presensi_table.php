<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('presensi', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->date('tanggal');
        $table->text('qr_data'); // ⬅️ Tambah ini
        $table->string('photo_path'); // ⬅️ Tambah ini
        $table->decimal('latitude', 10, 7)->nullable(); // ⬅️ Tambah ini
        $table->decimal('longitude', 10, 7)->nullable(); // ⬅️ Tambah ini
        $table->timestamp('waktu_presensi')->nullable(); // ⬅️ Tambah ini
        $table->boolean('valid')->default(false);
        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::dropIfExists('presensi');
    }
};
