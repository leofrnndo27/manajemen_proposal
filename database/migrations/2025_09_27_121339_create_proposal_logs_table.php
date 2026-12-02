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
        Schema::create('proposal_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_id')->constrained('proposals')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('admins')->onDelete('set null'); // Menggunakan tabel 'admins'
            $table->string('action'); // Contoh: 'Diajukan', 'Diverifikasi Lengkap', 'Revisi Diunggah'
            $table->text('notes')->nullable(); // Menyimpan catatan verifikator/pimpinan
            $table->timestamps();
        });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposal_logs');
    }
};
