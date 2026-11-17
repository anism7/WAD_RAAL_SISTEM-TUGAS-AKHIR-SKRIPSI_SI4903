<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel topik_riset (fitur Topik Riset) belum punya migration di base.
     * Migration ini melengkapinya. Kalau tabelnya sudah ada (dibuat manual
     * lewat phpMyAdmin / import SQL), langkah ini dilewati.
     */
    public function up(): void
    {
        if (Schema::hasTable('topik_riset')) {
            return;
        }

        Schema::create('topik_riset', function (Blueprint $table) {
            $table->id();
            $table->string('namaTopik');
            $table->string('rumpunIlmu');
            $table->text('kataKunci');
            $table->text('deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('topik_riset');
    }
};
