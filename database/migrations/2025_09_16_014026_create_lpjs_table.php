<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lpjs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_id')->constrained('proposals')->onDelete('cascade');
            $table->string('file_lpj');
            $table->dateTime('tanggal'); // <-- UBAH DARI date() KE dateTime()
            $table->enum('status', ['Menunggu', 'Lengkap', 'Perlu Revisi'])->default('Menunggu');
            $table->text('catatan')->nullable(); // Catatan dari admin terkait LPJ
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lpjs');
    }
};