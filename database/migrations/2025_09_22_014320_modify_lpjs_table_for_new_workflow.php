<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `lpjs` CHANGE `status` `status_verifikasi` ENUM('Menunggu', 'Lengkap', 'Perlu Revisi') NOT NULL DEFAULT 'Menunggu'");

        Schema::table('lpjs', function (Blueprint $table) {
            $table->enum('status_seleksi', ['Menunggu', 'Lolos', 'Tidak Lolos'])
                ->default('Menunggu')
                ->after('catatan');
        });
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `lpjs` CHANGE `status_verifikasi` `status` ENUM('Menunggu', 'Lengkap', 'Perlu Revisi') NOT NULL DEFAULT 'Menunggu'");

        Schema::table('lpjs', function (Blueprint $table) {
            $table->dropColumn('status_seleksi');
        });
    }
};