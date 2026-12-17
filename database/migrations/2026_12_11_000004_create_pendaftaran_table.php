<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('event_id')->constrained('events')->restrictOnDelete();
            $table->foreignId('tiket_id')->constrained('tiket')->restrictOnDelete();
            $table->string('kode_tiket', 30)->unique();
            $table->string('nama_peserta', 120);
            $table->string('email_peserta', 120);
            $table->string('nim_peserta', 30);
            $table->string('no_hp', 20);
            $table->enum('status_pendaftaran', ['pending', 'confirmed', 'checked_in', 'cancelled'])->default('pending');
            $table->dateTime('tanggal_daftar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
