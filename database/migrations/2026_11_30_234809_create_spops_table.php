<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('spops', function (Blueprint $table) {
            $table->id();

            // 1 s/d 3
            $table->string('jenis_transaksi')->nullable();
            $table->string('nop_dr', 2)->nullable();
            $table->string('nop_kab', 2)->nullable();
            $table->string('nop_kec', 3)->nullable();
            $table->string('nop_kel', 3)->nullable();
            $table->string('nop_blok', 3)->nullable();
            $table->string('nop_no', 4)->nullable();
            $table->string('nop_urut', 1)->nullable();
            $table->string('nop_kode', 1)->nullable();
            $table->string('nop_bersama')->nullable();

            // A. Informasi Tambahan
            $table->string('nop_asal', 18)->nullable();
            $table->string('no_sppt_lama', 18)->nullable();

            // B. Letak Objek Pajak
            $table->string('nama_jalan')->nullable();
            $table->string('blok_kav')->nullable();
            $table->string('kelurahan_desa')->nullable();
            $table->string('rw', 5)->nullable();
            $table->string('rt', 5)->nullable();
            $table->string('kecamatan')->nullable();

            // D. Data Tanah
            $table->decimal('luas_tanah', 12, 2)->nullable();
            $table->string('zona_nilai_tanah', 10)->nullable();
            $table->string('jenis_tanah', 1)->nullable();

            // E. Data Bangunan
            $table->integer('jumlah_bangunan')->nullable();

            // F. Pernyataan Subjek Pajak
            $table->string('nama_subjek_pajak')->nullable();
            $table->date('tanggal_pernyataan')->nullable();

            // Lampiran A. Rincian Data Bangunan
            $table->string('jns_penggunaan_bangunan', 2)->nullable();
            $table->decimal('luas_bangunan', 12, 2)->nullable();
            $table->integer('jumlah_lantai')->nullable();
            $table->year('thn_dibangun')->nullable();
            $table->year('thn_direnopasi')->nullable();
            $table->string('daya_listrik', 20)->nullable();
            $table->string('dinding', 1)->nullable();
            $table->string('lantai', 1)->nullable();
            $table->string('atap', 1)->nullable();
            $table->string('langit_langit', 1)->nullable();

            // Lampiran B. Fasilitas (Hanya AC)
            $table->integer('ac_split')->nullable();
            $table->integer('ac_window')->nullable();
            $table->string('ac_sentral', 20)->nullable();

            // Lampiran C. Data Tambahan (Hanya Kedalaman Sumur)
            $table->decimal('kedalaman_sumur_artesis', 10, 2)->nullable();

            // Lampiran D. Bangunan Non-Standard (Hanya Kelas Apartemen)
            $table->string('kelas_apartemen', 1)->nullable();

            // Lampiran F. Identitas Pendata / Pejabat
            $table->date('tgl_kunjung_kembali')->nullable();
            $table->date('tgl_pendataan')->nullable();
            $table->string('pendata_nama')->nullable();
            $table->string('pendata_nip')->nullable();
            $table->date('tgl_penelitian')->nullable();
            $table->string('peneliti_nama')->nullable();
            $table->string('peneliti_nip')->nullable();

            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('spops');
    }
};