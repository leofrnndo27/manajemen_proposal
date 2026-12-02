<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengusuls', function (Blueprint $table) {
            $table->string('nik', 16)->primary(); // NIK sebagai Primary Key
            $table->string('nama');
            $table->string('kontak'); // Bisa email atau nomor telepon
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengusuls');
    }
};