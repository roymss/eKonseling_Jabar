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
        Schema::create('komentar_konsul', function (Blueprint $table) {
            $table->integer('id_komentar', true);
            $table->integer('id_konsul');
            $table->string('nama_komentar', 100);
            $table->string('url', 100);
            $table->text('isi_komentar');
            $table->date('tgl');
            $table->time('jam_komentar');
            $table->enum('aktif', ['Y', 'N'])->default('Y');
            $table->string('email', 100);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komentar_konsul');
    }
};
