<?php
// File: database/migrations/..._create_penilaian_proposal_table.php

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
        Schema::create('penilaian_proposal', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke Proposal
            $table->foreignId('proposal_id')
                  ->constrained('proposals') // Asumsi tabel proposal Anda 'proposals'
                  ->onDelete('cascade');
            
            // Relasi ke Master Indikator
            $table->foreignId('master_indikator_id')
                  ->constrained('master_indikators') // Tabel dari Langkah 2
                  ->onDelete('cascade');
                  
            $table->tinyInteger('nilai')->default(0); // Nilai 0-100
            
            // Relasi ke Admin (Pimpinan) yang menilai
            $table->foreignId('penilai_id')
                  ->nullable()
                  ->constrained('admins') // Asumsi tabel admin Anda 'admins'
                  ->onDelete('set null');

            $table->timestamps();

            // Pastikan Pimpinan tidak bisa menilai 1 indikator 2x untuk proposal yg sama
            $table->unique(['proposal_id', 'master_indikator_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_proposal');
    }
};