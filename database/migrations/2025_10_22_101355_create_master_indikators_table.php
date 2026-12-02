<?php
// File: database/migrations/..._create_master_indikators_table.php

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
        Schema::create('master_indikators', function (Blueprint $table) {
            $table->id();
            $table->string('nama_indikator');
            $table->tinyInteger('bobot')->default(0); // Bobot dalam %
            $table->string('jenis_bantuan'); // Ini akan dicocokkan dengan $proposal->kategori
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_indikators');
    }
};