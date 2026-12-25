<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengelolaan_event', function (Blueprint $table) {
            $table->id();
            $table->string('judul_event', 100);
            $table->string('deskripsi', 180);
            $table->string('kategori', 50);
            $table->text('silabus');
            $table->integer('durasi_sesi');
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->time('waktu_mulai')->nullable();
            $table->string('tempat', 100)->nullable();
            $table->string('alamat', 200)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengelolaan_event');
    }
};