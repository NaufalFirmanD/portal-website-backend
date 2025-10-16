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
        Schema::table('tb_berita', function (Blueprint $table) {
            // Tambahkan kolom ini, bisa berupa boolean atau integer
            $table->boolean('is_berita_terbaik')->default(false)->after('status_berita');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_berita', function (Blueprint $table) {
            //
        });
    }
};
