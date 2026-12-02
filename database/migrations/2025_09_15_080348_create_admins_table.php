<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('kontak')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('foto')->nullable();
            $table->enum('role', ['Pusat', 'Provinsi', 'Verifikator', 'Pimpinan']);
            $table->enum('subdit', [
                'Tinggi', 'Menengah', 'Dasar', 'Pemberdayaan', 
                'Kelembagaan', 'Penyuluhan'
            ])->nullable();
            $table->string('provinsi')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};