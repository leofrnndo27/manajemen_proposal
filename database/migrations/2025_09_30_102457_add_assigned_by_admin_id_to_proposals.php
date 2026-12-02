<?php
// database/migrations/xxxx_xx_xx_add_assigned_by_admin_id_to_proposals.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            // Kolom ini merujuk ke tabel 'admins' dan boleh NULL (jika proposal belum ditugaskan)
            $table->foreignId('assigned_by_admin_id')
                  ->nullable()
                  ->constrained('admins')
                  ->onDelete('set null')
                  ->after('subdit'); 
        });
    }

    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropForeign(['assigned_by_admin_id']);
            $table->dropColumn('assigned_by_admin_id');
        });
    }
};