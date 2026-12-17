<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->cascadeOnDelete();
            $table->string('metode_pembayaran', 50);
            $table->unsignedInteger('jumlah_bayar')->default(0);
            $table->string('bukti_bayar', 255)->nullable();
            $table->enum('status_bayar', ['menunggu', 'terverifikasi', 'ditolak'])->default('menunggu');
            $table->dateTime('tanggal_bayar');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
