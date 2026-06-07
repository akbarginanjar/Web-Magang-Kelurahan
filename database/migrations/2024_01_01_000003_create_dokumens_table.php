<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftar_id')->constrained('pendaftars')->cascadeOnDelete();
            $table->enum('jenis', ['cv', 'pengantar', 'ktp', 'transkrip']);
            $table->string('nama_file');
            $table->string('path');
            $table->unsignedBigInteger('ukuran'); // bytes
            $table->enum('status', ['ditinjau', 'terverifikasi', 'ditolak'])->default('ditinjau');
            $table->timestamps();
            $table->unique(['pendaftar_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumens');
    }
};
