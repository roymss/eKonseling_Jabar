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
        Schema::create('users', function (Blueprint $table) {
            $table->string('username', 50)->primary();
            $table->string('password');
            $table->string('nama_lengkap', 100);
            $table->string('email', 100);
            $table->string('no_telp', 20);
            $table->string('jenis_kelamin')->nullable()->default('Laki-laki');
            $table->text('alamat_lengkap')->nullable();
            $table->string('tempat_lahir');
            $table->string('tanggal_lahir');
            $table->string('status_kawin');
            $table->string('agama');
            $table->string('perangkat_daerah');
            $table->string('foto', 100);
            $table->string('level', 20)->default('user');
            $table->enum('blokir', ['Y', 'N'])->default('N');
            $table->string('id_session');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
