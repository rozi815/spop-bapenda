<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Spop extends Model
{
    use HasFactory;

    protected $table = 'spops';

    protected $fillable = [
        'jenis_transaksi',
        'nop_dr','nop_kab','nop_kec','nop_kel','nop_blok','nop_no','nop_urut','nop_kode',
        'nop_bersama',
        'nop_asal','no_sppt_lama',
        'nama_jalan','blok_kav','kelurahan_desa','rw','rt','kecamatan',
        'luas_tanah','zona_nilai_tanah','jenis_tanah',
        'jumlah_bangunan',
        'nama_subjek_pajak','tanggal_pernyataan',
        'status_subjek','pekerjaan_subjek','npwp','nama_jalan_subjek','blok_kav_subjek',
        'kelurahan_subjek','rw_subjek','rt_subjek','kecamatan_subjek','kabupaten_subjek',
        'no_ktp','foto_ktp','telepon_hp',
        'jns_penggunaan_bangunan','luas_bangunan','jumlah_lantai','thn_dibangun','thn_direnopasi','daya_listrik',
        'kondisi_umumnya',
        'dinding','lantai','atap','langit_langit',
        'ac_split','ac_window','ac_sentral',
        'luas_kolam_renang','luas_perkerasan_halaman',
        'kedalaman_sumur_artesis',
        'kelas_apartemen',
        'tgl_kunjung_kembali','tgl_pendataan','pendata_nama','pendata_nip',
        'tgl_penelitian','peneliti_nama','peneliti_nip',
    ];

    public function getNopFullAttribute()
    {
        return "{$this->nop_dr}.{$this->nop_kab}.{$this->nop_kec}.{$this->nop_kel}.{$this->nop_blok}.{$this->nop_no}.{$this->nop_urut}-{$this->nop_kode}";
    }
}