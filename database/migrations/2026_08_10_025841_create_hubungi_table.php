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
        Schema::create('hubungi', function (Blueprint $table) {
            $table->integer('id_hubungi', true);
            $table->string('nama', 50);
            $table->string('email', 100);
            $table->string('subjek', 100);
            $table->text('pesan');
            $table->date('tanggal');
            $table->time('jam');
            $table->enum('dibaca', ['Y', 'N'])->default('N');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hubungi');
    }
};
