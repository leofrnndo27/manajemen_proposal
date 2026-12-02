<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('proposals', function (Blueprint $table) {
            $table->string('kontak')->nullable();
            $table->integer('ukuran_pura')->nullable();
            $table->bigInteger('biaya')->nullable();
        });
    }
    public function down() {
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropColumn(['kontak', 'ukuran_pura', 'biaya']);
        });
    }
};
