<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ruangan', function (Blueprint $table) {
            $table->id();
            $table->string('gedung', 50);
            $table->string('nomor_ruang', 20);
            $table->integer('kapasitas');
            $table->enum('proyektor', ['Tersedia', 'Tidak Ada']);
            $table->enum('pc', ['Tersedia', 'Tidak Ada']);
            $table->enum('status', ['Aktif', 'Nonaktif']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ruangan');
    }
};