<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 10px 15px 10px 15px; } 
        body { font-family: Arial, sans-serif; font-size: 11px; color: #000; line-height: 1.1; }
        
        /* Header dengan Logo */
        .header { position: relative; display: flex; align-items: center; justify-content: center; min-height: 60px; border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 8px; }
        .header img { position: absolute; left: 0; top: 0; width: 50px; height: auto; }
        .header-text { text-align: center; flex: 1; }
        .header-text h1 { font-size: 14px; margin: 0; } 
        .header-text h2 { font-size: 12px; margin: 2px 0; } 
        .header-text h3 { font-size: 11px; margin: 2px 0; text-decoration: underline; }
        
        /* Kotak & Section */
        .kotak { border: 1px solid #000; padding: 3px 5px; margin-bottom: 3px; } 
        .section-title { font-weight: bold; text-transform: uppercase; background: #e0e0e0; padding: 2px 4px; border: 1px solid #000; margin: 5px 0 2px 0; font-size: 10px; }
        
        /* Tabel Utama */
        table.form { width: 100%; border-collapse: collapse; margin-bottom: 2px; }
        table.form td, table.form th { border: 1px solid #000; padding: 2px 4px; font-size: 11px; vertical-align: middle; } 
        table.form th { background: #f0f0f0; text-align: left; font-weight: normal; width: 30%; } 
        
        /* Garis Panjang / Kotak Isian */
        .garis-isian { border-bottom: 1px solid #000; display: inline-block; width: 100%; min-height: 16px; }
        
        /* Checkbox (Ganti Centang Jadi "X" agar tidak muncul "?") */
        .checkbox { display: inline-block; width: 10px; height: 10px; border: 1px solid #000; margin-right: 3px; vertical-align: middle; position: relative; font-family: Arial, sans-serif; }
        .checkbox.checked::before { content: "X"; display: block; text-align: center; font-size: 9px; line-height: 10px; font-weight: bold; }
        
        /* Lainnya */
        .small { font-size: 9px; line-height: 1.1; } 
        .page-break { page-break-after: always; }
        .text-center { text-align: center; }
        
        .w-20 { width: 20%; }
        .w-25 { width: 25%; }
        .w-30 { width: 30%; }
        .w-40 { width: 40%; }
        .w-50 { width: 50%; }
        .w-65 { width: 65%; }
        .w-70 { width: 70%; }
    </style>
</head>
<body>

{{-- HEADER --}}
<div class="header">
    <img src="{{ public_path('images/logo-bengkalis.png') }}" alt="Logo Bengkalis">
    <div class="header-text">
        <h1>BADAN PENDAPATAN DAERAH</h1>
        <h2>KABUPATEN BENGKALIS</h2>
        <h3>SURAT PEMBERITAHUAN OBJEK PAJAK</h3>
    </div>
</div>

{{-- 1. JENIS TRANSAKSI --}}
<div class="kotak">
    <b>1. JENIS TRANSAKSI</b><br>
    <span class="checkbox {{ $spop->jenis_transaksi==1?'checked':'' }}"></span> 1. Perakaman Data &nbsp;&nbsp;
    <span class="checkbox {{ $spop->jenis_transaksi==2?'checked':'' }}"></span> 2. Pemutahiran Data &nbsp;&nbsp;
    <span class="checkbox {{ $spop->jenis_transaksi==3?'checked':'' }}"></span> 3. Penghapusan Data
</div>

{{-- 2. NOP --}}
<div class="kotak" style="margin-bottom: 3px;">
    <b style="font-size: 11px;">2. NOP</b>
    <table class="form" style="margin-top: 5px;">
        <tr>
            <th style="width: 5%; text-align: center;">PR</th>
            <th style="width: 5%; text-align: center;">KAB</th>
            <th style="width: 8%; text-align: center;">KEC</th>
            <th style="width: 10%; text-align: center;">KEL/DE</th>
            <th style="width: 10%; text-align: center;">BLOK</th>
            <th style="width: 15%; text-align: center;">NO.</th>
            <th style="width: 5%; text-align: center;">URUT</th>
            <th style="width: 5%; text-align: center;">KODE</th>
        </tr>
        <tr style="text-align: center;">
            <td>{{ $spop->nop_dr ?? '' }}</td>
            <td>{{ $spop->nop_kab ?? '' }}</td>
            <td>{{ $spop->nop_kec ?? '' }}</td>
            <td>{{ $spop->nop_kel ?? '' }}</td>
            <td>{{ $spop->nop_blok ?? '' }}</td>
            <td>{{ $spop->nop_no ?? '' }}</td>
            <td>{{ $spop->nop_urut ?? '' }}</td>
            <td>{{ $spop->nop_kode ?? '' }}</td>
        </tr>
    </table>
</div>

{{-- 3. NOP BERSAMA --}}
<div class="kotak" style="margin-bottom: 3px;">
    <b>3. NOP BERSAMA</b><br>
    <div class="garis-isian">{{ $spop->nop_bersama ?? '' }}</div>
</div>

{{-- A. INFORMASI TAMBAHAN --}}
<div class="section-title">A. INFORMASI TAMBAHAN UNTUK DATA BARU</div>
<div class="kotak">
    <table style="width: 100%; border: none;">
        <tr>
            <td style="border: none; width: 50%; vertical-align: top;">
                <b>4. NOP ASAL</b>
                <div class="garis-isian">{{ $spop->nop_asal ?? '' }}</div>
            </td>
            <td style="border: none; width: 50%; vertical-align: top;">
                <b>5. NO SPPT LAMA</b>
                <div class="garis-isian">{{ $spop->no_sppt_lama ?? '' }}</div>
            </td>
        </tr>
    </table>
</div>

{{-- B. DATA LETAK --}}
<div class="section-title">B. DATA LETAK OBJEK PAJAK</div>
<table class="form">
    <tr><th>6. NAMA JALAN</th><td><div class="garis-isian">{{ $spop->nama_jalan ?? '' }}</div></td></tr>
    <tr><th>7. RT / RW</th><td><div class="garis-isian">{{ $spop->rt ?? '' }} / {{ $spop->rw ?? '' }}</div></td></tr>
    <tr><th>8. BLOK / KAV / NOMOR</th><td><div class="garis-isian">{{ $spop->blok_kav ?? '' }}</div></td></tr>
    <tr><th>9. KELURAHAN / DESA</th><td><div class="garis-isian">{{ $spop->kelurahan_desa ?? '' }}</div></td></tr>
    <tr><th>10. KECAMATAN</th><td><div class="garis-isian">{{ $spop->kecamatan ?? '' }}</div></td></tr>
    <tr><th>11. KABUPATEN / KODE POS</th><td><div class="garis-isian">{{ $spop->kabupaten_subjek ?? '' }}</div></td></tr>
</table>

{{-- C. SUBJEK PAJAK --}}
<div class="section-title">C. DATA SUBJEK PAJAK</div>
<table class="form">
    <tr>
        <th>12. STATUS</th>
        <td colspan="3">
            @foreach([1=>'Pemilik', 2=>'Penyewa', 3=>'Pengelola', 4=>'Pemakai', 5=>'Sengketa'] as $k=>$v)
                <span class="checkbox {{ $spop->status_subjek == $k ? 'checked' : '' }}"></span> {{ $v }} &nbsp;
            @endforeach
        </td>
    </tr>
    <tr>
        <th>13. PEKERJAAN</th>
        <td colspan="3">
            @foreach([1=>'PNS', 2=>'ABRI', 3=>'Pensiunan', 4=>'Badan', 5=>'Lainnya'] as $k=>$v)
                <span class="checkbox {{ $spop->pekerjaan_subjek == $k ? 'checked' : '' }}"></span> {{ $v }} &nbsp;
            @endforeach
        </td>
    </tr>
    <tr>
        <th>14. NAMA SUBJEK PAJAK</th>
        <td class="w-40"><div class="garis-isian">{{ $spop->nama_subjek_pajak ?? '' }}</div></td>
        <th class="w-20">15. NPWP</th>
        <td class="w-20"><div class="garis-isian">{{ $spop->npwp ?? '' }}</div></td>
    </tr>
    <tr><th>16. NAMA JALAN</th><td colspan="3"><div class="garis-isian">{{ $spop->nama_jalan_subjek ?? '' }}</div></td></tr>
    <tr><th>17. BLOK / KAV / NOMOR</th><td colspan="3"><div class="garis-isian">{{ $spop->blok_kav_subjek ?? '' }}</div></td></tr>
    <tr>
        <th>18. KELURAHAN / DESA</th>
        <td class="w-40"><div class="garis-isian">{{ $spop->kelurahan_subjek ?? '' }}</div></td>
        <th class="w-20">19. RW / 20. RT</th>
        <td class="w-20"><div class="garis-isian">{{ $spop->rw_subjek ?? '' }} / {{ $spop->rt_subjek ?? '' }}</div></td>
    </tr>
    <tr><th>21. KECAMATAN</th><td colspan="3"><div class="garis-isian">{{ $spop->kecamatan_subjek ?? '' }}</div></td></tr>
    <tr><th>22. KABUPATEN / KODE POS</th><td colspan="3"><div class="garis-isian">{{ $spop->kabupaten_subjek ?? '' }}</div></td></tr>
    <tr>
        <th>23. NOMOR KTP</th>
        <td><div class="garis-isian">{{ $spop->no_ktp ?? '' }}</div></td>
        <th>TELEPON / HP</th>
        <td><div class="garis-isian">{{ $spop->telepon_hp ?? '' }}</div></td>
    </tr>
</table>

{{-- D. DATA TANAH --}}
<div class="section-title">D. DATA TANAH</div>
<div class="kotak">
    <table class="form">
        <tr>
            <th>24. LUAS TANAH (M²)</th>
            <td><div class="garis-isian">{{ $spop->luas_tanah ?? '' }}</div></td>
            <th>24a. ZONA NILAI TANAH</th>
            <td><div class="garis-isian">{{ $spop->zona_nilai_tanah ?? '' }}</div></td>
        </tr>
    </table>
    <div style="margin-top: 3px;">
        <b>24b. JENIS TANAH:</b> &nbsp;
        @foreach([1=>'Tanah + Bangunan', 2=>'Kavling Siap Bangun', 3=>'Tanah Kosong', 4=>'Fasilitas Umum'] as $k=>$v)
            <span class="checkbox {{ $spop->jenis_tanah==$k?'checked':'' }}"></span> {{ $k }}. {{ $v }} &nbsp;&nbsp;
        @endforeach
    </div>
</div>

{{-- F. PERNYATAAN --}}
<div class="section-title">F. PERNYATAAN SUBJEK PAJAK</div>
<div class="kotak">
    <div class="small" style="margin-bottom: 3px;">
        Saya menyatakan bahwa informasi yang telah saya berikan dalam formulir ini termasuk lampirannya adalah benar, jelas dan lengkap menurut keadaan yang sebenarnya, sesuai dengan Pasal 83 ayat (2) Undang-undang No. 28 Tahun 2009.
    </div>
    <table style="width: 100%; border: none;">
        <tr>
            <td class="w-40" style="border: none; vertical-align: top;">
                <b>26. NAMA SUBJEK PAJAK</b><br><br>
                <u>{{ $spop->nama_subjek_pajak ?? '' }}</u>
            </td>
            <td class="w-30" style="border: none; vertical-align: top;">
                <b>27. TANGGAL</b><br><br>
                {{ $spop->tanggal_pernyataan ? \Carbon\Carbon::parse($spop->tanggal_pernyataan)->format('d/m/Y') : '' }}
            </td>
            <td class="w-30" style="border: none; text-align: center; vertical-align: top;">
                <b>28. TANDA TANGAN</b><br><br><br>
                (..............................)
            </td>
        </tr>
    </table>
</div>

{{-- G. IDENTITAS PENDATA --}}
<div class="section-title">G. IDENTITAS PENDATA</div>
<table class="form">
    <tr><th colspan="3" class="text-center">PETUGAS PENDATA</th></tr>
    <tr>
        <td class="w-33">
            <b>29. TANGGAL</b> : <br><br>
            {{ $spop->tgl_pendataan ? \Carbon\Carbon::parse($spop->tgl_pendataan)->format('d/m/Y') : '' }}
        </td>
        <td class="w-33">
            <b>31. NAMA JELAS</b> : <br><br>
            {{ $spop->pendata_nama ?? '' }}
        </td>
        <td class="w-34">
            <b>32. NIP</b> : <br><br>
            {{ $spop->pendata_nip ?? '' }}
        </td>
    </tr>
    <tr><td colspan="3" style="height: 30px;"><b>30. TANDA TANGAN</b></td></tr>
</table>

<div class="page-break"></div>

{{-- HALAMAN 2 LAMPIRAN --}}
<div style="margin-top: 140px; border-bottom: 1px solid #000; padding-bottom: 3px; text-align: center;">
    <h3 style="margin: 0;">LAMPIRAN SURAT PEMBERITAHUAN OBJEK PAJAK</h3>
</div>

<div class="section-title" style="margin-bottom: 8px;">A. RINCIAN DATA BANGUNAN</div>

<div style="border: 1px solid #000; padding: 5px; margin-bottom: 3px;">
    <b>5. JENIS PENGGUNAAN BANGUNAN</b><br>
    <div style="margin-top: 3px;">
        @foreach([1=>'Perumahan',2=>'Perkantoran',3=>'Pabrik',4=>'Toko/Ruko',5=>'RS/Klinik',6=>'Olahraga',7=>'Hotel',8=>'Bengkel/Gudang',9=>'Gedung Pem.',10=>'Lain-lain',11=>'Tdk Kena Pajak',12=>'Parkir',13=>'Apartemen',14=>'Pompa Bensin',15=>'Tangki Minyak',16=>'Sekolah'] as $k=>$v)
            <div style="margin-bottom: 0px;">
                <span class="checkbox {{ $spop->jns_penggunaan_bangunan==$k?'checked':'' }}"></span> {{ $k }}. {{ $v }}
            </div>
        @endforeach
    </div>
</div>

<table class="form">
    <tr>
        <th>6. LUAS BANGUNAN</th>
        <td><div class="garis-isian">{{ $spop->luas_bangunan ?? '' }}</div></td>
        <th>7. JML LANTAI</th>
        <td><div class="garis-isian">{{ $spop->jumlah_lantai ?? '' }}</div></td>
    </tr>
    <tr>
        <th>8. THN DIBANGUN</th>
        <td><div class="garis-isian">{{ $spop->thn_dibangun ?? '' }}</div></td>
        <th>9. THN RENOVASI</th>
        <td><div class="garis-isian">{{ $spop->thn_direnopasi ?? '' }}</div></td>
    </tr>
    <tr>
        <th>10. DAYA LISTRIK</th>
        <td colspan="3"><div class="garis-isian">{{ $spop->daya_listrik ?? '' }}</div></td>
    </tr>
    <tr>
        <th>11. KONDISI PADA UMUMNYA</th>
        <td colspan="3">
            <span class="checkbox {{ $spop->kondisi_umumnya == 1 ? 'checked' : '' }}"></span> Sangat Baik &nbsp;
            <span class="checkbox {{ $spop->kondisi_umumnya == 2 ? 'checked' : '' }}"></span> Baik &nbsp;
            <span class="checkbox {{ $spop->kondisi_umumnya == 3 ? 'checked' : '' }}"></span> Sedang &nbsp;
            <span class="checkbox {{ $spop->kondisi_umumnya == 4 ? 'checked' : '' }}"></span> Jelek
        </td>
    </tr>
</table>

<table class="form">
    <tr><th class="w-25 text-center">14. DINDING</th><th class="w-25 text-center">15. LANTAI</th><th class="w-25 text-center">13. ATAP</th><th class="w-25 text-center">16. LANGIT-LANGIT</th></tr>
    <tr>
        <td style="padding: 2px; font-size: 9px;">@foreach([1=>'Kaca/Alum',2=>'Beton',3=>'Bata',4=>'Kayu',5=>'Seng'] as $k=>$v)<div><span class="checkbox {{ $spop->dinding==$k?'checked':'' }}"></span> {{ $v }}</div>@endforeach</td>
        <td style="padding: 2px; font-size: 9px;">@foreach([1=>'Marmer',2=>'Keramik',3=>'Terasso',4=>'Ubin',5=>'Semen'] as $k=>$v)<div><span class="checkbox {{ $spop->lantai==$k?'checked':'' }}"></span> {{ $v }}</div>@endforeach</td>
        <td style="padding: 2px; font-size: 9px;">@foreach([1=>'Decrabon',2=>'Genteng Beton',3=>'Genteng Tanah',4=>'Asbes',5=>'Seng'] as $k=>$v)<div><span class="checkbox {{ $spop->atap==$k?'checked':'' }}"></span> {{ $v }}</div>@endforeach</td>
        <td style="padding: 2px; font-size: 9px;">@foreach([1=>'Akustik/Jati',2=>'Triplek',3=>'Tidak Ada'] as $k=>$v)<div><span class="checkbox {{ $spop->langit_langit==$k?'checked':'' }}"></span> {{ $v }}</div>@endforeach</td>
    </tr>
</table>

{{-- B. FASILITAS --}}
<div class="section-title">B. FASILITAS</div>
<table class="form">
    <tr>
        <th class="w-20 text-center">17. JUMLAH AC</th>
        <th class="w-20 text-center">18. AC SENTRAL</th>
        <th class="w-30 text-center">19. LUAS KOLAM RENANG (M²)</th>
        <th class="w-30 text-center">20. LUAS PERKERASAN HALAMAN (M²)</th>
    </tr>
    <tr>
        <td style="padding: 2px;">
            Split: <div class="garis-isian">{{ $spop->ac_split ?? '' }}</div>
            Window: <div class="garis-isian">{{ $spop->ac_window ?? '' }}</div>
        </td>
        <td style="padding: 2px;">
            <span class="checkbox {{ $spop->ac_sentral == 'Ada' ? 'checked' : '' }}"></span> Ada<br>
            <span class="checkbox {{ $spop->ac_sentral == 'Tidak Ada' ? 'checked' : '' }}"></span> Tidak Ada
        </td>
        <td style="padding: 2px; vertical-align: middle;">
            <div class="garis-isian">{{ $spop->luas_kolam_renang ?? '' }}</div>
        </td>
        <td style="padding: 2px; vertical-align: middle;">
            <div class="garis-isian">{{ $spop->luas_perkerasan_halaman ?? '' }}</div>
        </td>
    </tr>
</table>

<div class="section-title">C. DATA TAMBAHAN</div>
<table class="form">
    <tr>
        <th>27. KEDALAMAN SUMUR ARTESIS</th>
        <td><div class="garis-isian">{{ $spop->kedalaman_sumur_artesis ?? '' }}</div></td>
    </tr>
</table>

<div class="section-title">D. DATA TAMBAHAN UNTUK BANGUNAN NON-STANDARD</div>
<table class="form">
    <tr>
        <td style="padding: 3px;">
            <span class="checkbox {{ $spop->jns_penggunaan_bangunan == 13 ? 'checked' : '' }}"></span> APARTEMEN (JPB=13) <br>
            <div style="margin-top: 2px;"><b>45. KELAS BANGUNAN:</b> &nbsp;
                @foreach([1=>'Kelas 1', 2=>'Kelas 2', 3=>'Kelas 3', 4=>'Kelas 4'] as $k=>$v)
                    <span class="checkbox {{ $spop->kelas_apartemen == $k ? 'checked' : '' }}"></span> {{ $v }} &nbsp;&nbsp;
                @endforeach
            </div>
        </td>
    </tr>
</table>

</body>
</html>