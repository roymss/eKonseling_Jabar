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
        Schema::create('halamanstatis', function (Blueprint $table) {
            $table->integer('id_halaman', true);
            $table->integer('id_kategori_halaman');
            $table->string('judul', 100);
            $table->string('judul_seo', 100);
            $table->text('isi_halaman');
            $table->date('tgl_posting');
            $table->string('gambar', 100);
            $table->string('username', 50);
            $table->integer('dibaca')->default(1);
            $table->time('jam');
            $table->string('hari', 20);
            $table->integer('urutan_halaman');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('halamanstatis');
    }
};
