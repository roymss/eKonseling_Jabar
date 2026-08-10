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
        Schema::create('pasangiklan', function (Blueprint $table) {
            $table->integer('id_pasangiklan', true);
            $table->string('judul', 100);
            $table->string('username', 50);
            $table->string('url', 100);
            $table->string('gambar', 100);
            $table->date('tgl_posting');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasangiklan');
    }
};
