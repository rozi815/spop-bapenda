<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spops', function (Blueprint $table) {
            $table->decimal('luas_kolam_renang', 12, 2)->nullable();
            $table->decimal('luas_perkerasan_halaman', 12, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('spops', function (Blueprint $table) {
            $table->dropColumn(['luas_kolam_renang', 'luas_perkerasan_halaman']);
        });
    }
};