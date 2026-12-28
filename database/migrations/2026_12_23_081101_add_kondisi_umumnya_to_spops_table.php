<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spops', function (Blueprint $table) {
            $table->string('kondisi_umumnya', 10)->nullable()->after('daya_listrik');
        });
    }

    public function down(): void
    {
        Schema::table('spops', function (Blueprint $table) {
            $table->dropColumn('kondisi_umumnya');
        });
    }
};