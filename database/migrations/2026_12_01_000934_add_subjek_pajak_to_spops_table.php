<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('spops', function (Blueprint $table) {
            // C. DATA SUBJEK PAJAK
            $table->string('status_subjek', 1)->nullable(); // 12
            $table->string('pekerjaan_subjek', 1)->nullable(); // 13
            // nama_subjek_pajak sudah ada
            $table->string('npwp', 20)->nullable(); // 15
            $table->string('nama_jalan_subjek')->nullable(); // 16
            $table->string('blok_kav_subjek')->nullable(); // 17
            $table->string('kelurahan_subjek')->nullable(); // 18
            $table->string('rw_subjek', 5)->nullable(); // 19
            $table->string('rt_subjek', 5)->nullable(); // 20
            $table->string('kecamatan_subjek')->nullable(); // 21
            $table->string('kabupaten_subjek')->nullable(); // 22
            $table->string('no_ktp', 20)->nullable(); // 23
            $table->string('telepon_hp', 20)->nullable(); // Telepon/HP
        });
    }
    public function down(): void {
        Schema::table('spops', function (Blueprint $table) {
            $table->dropColumn([
                'status_subjek', 'pekerjaan_subjek', 'npwp', 'nama_jalan_subjek', 'blok_kav_subjek', 
                'kelurahan_subjek', 'rw_subjek', 'rt_subjek', 'kecamatan_subjek', 'kabupaten_subjek', 
                'no_ktp', 'telepon_hp'
            ]);
        });
    }
};