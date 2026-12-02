<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->string('nik_pengusul', 16);
            $table->string('judul');
            $table->string('file_proposal'); // Akan menyimpan path ke file
            $table->string('nomor_tiket')->unique();
            $table->date('tanggal_pengajuan');
            $table->enum('subdit', [
                'Tinggi', 'Menengah', 'Dasar', 'Pemberdayaan', 
                'Kelembagaan', 'Penyuluhan'
            ])->nullable(); // Diisi oleh Admin Pusat
            
            $table->enum('status_verifikasi', ['Menunggu', 'Lengkap', 'Tidak Lengkap'])
                  ->default('Menunggu');
                  
            $table->text('catatan_verifikasi')->nullable();
            
            $table->enum('status_seleksi', ['Menunggu', 'Lolos', 'Tidak Lolos'])
                  ->default('Menunggu');

            $table->text('catatan_seleksi')->nullable();
            $table->timestamps();

            // Foreign Key constraint
            $table->foreign('nik_pengusul')->references('nik')->on('pengusuls')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};