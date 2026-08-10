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
        Schema::create('menu', function (Blueprint $table) {
            $table->integer('id_menu', true);
            $table->integer('id_parent')->default(0);
            $table->string('nama_menu', 30);
            $table->string('link', 100);
            $table->enum('aktif', ['Ya', 'Tidak'])->default('Ya');
            $table->enum('position', ['Top', 'Bottom'])->nullable()->default('Bottom');
            $table->integer('urutan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};
