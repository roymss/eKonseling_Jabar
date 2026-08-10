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
        Schema::create('konsul', function (Blueprint $table) {
            $table->integer('id_konsul', true);
            $table->integer('id_kategori_konsul');
            $table->string('username', 30);
            $table->string('judul', 100);
            $table->string('judul_seo', 100);
            $table->longText('isi_konsul');
            $table->string('hari', 20);
            $table->date('tanggal');
            $table->time('jam');
            $table->enum('status', ['Y', 'N'])->default('Y');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konsul');
    }
};
