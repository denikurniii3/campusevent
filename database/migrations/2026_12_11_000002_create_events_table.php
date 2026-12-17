<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori_event')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('judul', 180);
            $table->text('deskripsi');
            $table->string('lokasi', 150);
            $table->date('tanggal_mulai');
            $table->string('waktu_mulai', 20);
            $table->string('poster_url', 255)->nullable();
            $table->enum('status', ['draft', 'published', 'selesai'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
