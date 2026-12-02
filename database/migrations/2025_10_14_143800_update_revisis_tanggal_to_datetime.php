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
        Schema::table('revisis', function (Blueprint $table) {
            // Mengubah tipe kolom 'tanggal' dari DATE menjadi DATETIME
            $table->dateTime('tanggal')->change(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('revisis', function (Blueprint $table) {
            // Mengembalikan ke DATE jika terjadi rollback
            $table->date('tanggal')->change(); 
        });
    }
};
