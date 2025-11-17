<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
       Schema::create('sales_reports', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('sales_id'); // foreign key lebih aman
    $table->string('nama_toko');
    $table->string('keterangan')->nullable();
    $table->integer('pencapaian')->default(0);
    $table->date('tanggal');
    $table->timestamps();

    $table->foreign('sales_id')->references('id')->on('users')->onDelete('cascade');
});

    }

    public function down(): void
    {
        Schema::dropIfExists('sales_reports');
    }
};
