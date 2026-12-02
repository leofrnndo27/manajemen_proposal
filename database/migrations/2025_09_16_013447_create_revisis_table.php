<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revisis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_id')->constrained('proposals')->onDelete('cascade');
            $table->string('file_revisi');
            $table->date('tanggal');
            $table->text('catatan')->nullable(); // Catatan dari pengusul saat revisi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revisis');
    }
};