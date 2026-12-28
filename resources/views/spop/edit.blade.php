@extends('layouts.app')
@section('content')
<form action="{{ route('spop.update', $spop->id) }}" method="POST" class="bg-white rounded shadow p-5 space-y-4 text-sm">
    @csrf
    @method('PUT')
    
    <h2 class="text-xl font-bold mb-4">Edit Formulir SPOP</h2>

    {{-- 1 s/d 3 --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <fieldset class="border p-3 rounded">
            <legend class="font-bold px-2">1. Jenis Transaksi</legend>
            @foreach(['1'=>'Perakaman Data','2'=>'Pemutahiran Data','3'=>'Penghapusan Data'] as $k=>$v)
                <label class="mr-4"><input type="radio" name="jenis_transaksi" value="{{ $k }}" {{ old('jenis_transaksi', $spop->jenis_transaksi)==$k?'checked':'' }}> {{ $v }}</label>
            @endforeach
        </fieldset>
        <fieldset class="border p-3 rounded">
            <legend class="font-bold px-2">3. NOP Bersama</legend>
            <input name="nop_bersama" value="{{ old('nop_bersama', $spop->nop_bersama) }}" class="w-full border rounded px-2 py-1 mt-2">
        </fieldset>
    </div>

    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2">2. NOP</legend>
        <div class="grid grid-cols-8 gap-2 mt-2">
            @foreach(['nop_dr'=>'DR','nop_kab'=>'KAB','nop_kec'=>'KEC','nop_kel'=>'KEL/DE','nop_blok'=>'BLOK','nop_no'=>'NO.','nop_urut'=>'URUT','nop_kode'=>'KODE'] as $f=>$lbl)
                <div><label class="text-xs">{{ $lbl }}</label><input name="{{ $f }}" value="{{ old($f, $spop->$f) }}" class="w-full border rounded px-2 py-1"></div>
            @endforeach
        </div>
    </fieldset>

    {{-- A & B --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2">A. Informasi Tambahan</legend>
        <div class="grid grid-cols-2 gap-3 mt-2">
            <div><label>4. NOP Asal</label><input name="nop_asal" value="{{ old('nop_asal', $spop->nop_asal) }}" class="w-full border rounded px-2 py-1"></div>
            <div><label>5. NO SPPT Lama</label><input name="no_sppt_lama" value="{{ old('no_sppt_lama', $spop->no_sppt_lama) }}" class="w-full border rounded px-2 py-1"></div>
        </div>
    </fieldset>

    {{-- B. DATA LETAK (REVISI URUTAN 6 - 11) --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2">B. Data Letak Objek Pajak</legend>
        <div class="grid grid-cols-2 gap-3 mt-2">
            <div class="col-span-2">
                <label>6. Nama Jalan</label>
                <input name="nama_jalan" value="{{ old('nama_jalan', $spop->nama_jalan) }}" class="w-full border rounded px-2 py-1">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div><label>7. RT</label><input name="rt" value="{{ old('rt', $spop->rt) }}" class="w-full border rounded px-2 py-1"></div>
                <div><label>7. RW</label><input name="rw" value="{{ old('rw', $spop->rw) }}" class="w-full border rounded px-2 py-1"></div>
            </div>
            <div>
                <label>8. Blok / Kav / Nomor</label>
                <input name="blok_kav" value="{{ old('blok_kav', $spop->blok_kav) }}" class="w-full border rounded px-2 py-1">
            </div>
            <div>
                <label>9. Kelurahan / Desa</label>
                <input name="kelurahan_desa" value="{{ old('kelurahan_desa', $spop->kelurahan_desa) }}" class="w-full border rounded px-2 py-1">
            </div>
            <div>
                <label>10. Kecamatan</label>
                <input name="kecamatan" value="{{ old('kecamatan', $spop->kecamatan) }}" class="w-full border rounded px-2 py-1">
            </div>
            <div class="col-span-2">
                <label>11. Kabupaten / Kota & Kode Pos</label>
                <input name="kabupaten_subjek" value="{{ old('kabupaten_subjek', $spop->kabupaten_subjek) }}" class="w-full border rounded px-2 py-1">
            </div>
        </div>
    </fieldset>

    {{-- C. SUBJEK PAJAK LENGKAP --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2">C. Data Subjek Pajak</legend>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
            <div class="space-y-2">
                <div class="mb-2">
                    <label class="font-semibold block mb-1">12. Status</label>
                    @foreach([1=>'Pemilik', 2=>'Penyewa', 3=>'Pengelola', 4=>'Pemakai', 5=>'Sengketa'] as $k=>$v)
                        <label class="mr-3 inline-block"><input type="radio" name="status_subjek" value="{{ $k }}" @checked(old('status_subjek', $spop->status_subjek)==$k)> {{ $v }}</label>
                    @endforeach
                </div>
                <div class="mb-2">
                    <label class="font-semibold block mb-1">13. Pekerjaan</label>
                    @foreach([1=>'PNS', 2=>'ABRI', 3=>'Pensiunan', 4=>'Badan', 5=>'Lainnya'] as $k=>$v)
                        <label class="mr-3 inline-block"><input type="radio" name="pekerjaan_subjek" value="{{ $k }}" @checked(old('pekerjaan_subjek', $spop->pekerjaan_subjek)==$k)> {{ $v }}</label>
                    @endforeach
                </div>
                <div><label>14. Nama Subjek Pajak</label><input name="nama_subjek_pajak" value="{{ old('nama_subjek_pajak', $spop->nama_subjek_pajak) }}" class="w-full border rounded px-2 py-1"></div>
                <div><label>16. Nama Jalan</label><input name="nama_jalan_subjek" value="{{ old('nama_jalan_subjek', $spop->nama_jalan_subjek) }}" class="w-full border rounded px-2 py-1"></div>
                <div><label>18. Kelurahan/Desa</label><input name="kelurahan_subjek" value="{{ old('kelurahan_subjek', $spop->kelurahan_subjek) }}" class="w-full border rounded px-2 py-1"></div>
                <div><label>21. Kecamatan</label><input name="kecamatan_subjek" value="{{ old('kecamatan_subjek', $spop->kecamatan_subjek) }}" class="w-full border rounded px-2 py-1"></div>
                <div><label>22. Kabupaten/Kota & Kode Pos</label><input name="kabupaten_subjek" value="{{ old('kabupaten_subjek', $spop->kabupaten_subjek) }}" class="w-full border rounded px-2 py-1"></div>
                <div><label>23. Nomor KTP</label><input name="no_ktp" value="{{ old('no_ktp', $spop->no_ktp) }}" class="w-full border rounded px-2 py-1"></div>
            </div>
            <div class="space-y-2">
                <div><label>15. NPWP</label><input name="npwp" value="{{ old('npwp', $spop->npwp) }}" class="w-full border rounded px-2 py-1"></div>
                <div><label>17. Blok / Kav / Nomor</label><input name="blok_kav_subjek" value="{{ old('blok_kav_subjek', $spop->blok_kav_subjek) }}" class="w-full border rounded px-2 py-1"></div>
                <div class="grid grid-cols-2 gap-2">
                    <div><label>19. RW</label><input name="rw_subjek" value="{{ old('rw_subjek', $spop->rw_subjek) }}" class="w-full border rounded px-2 py-1"></div>
                    <div><label>20. RT</label><input name="rt_subjek" value="{{ old('rt_subjek', $spop->rt_subjek) }}" class="w-full border rounded px-2 py-1"></div>
                </div>
                <div><label>Telepon / HP</label><input name="telepon_hp" value="{{ old('telepon_hp', $spop->telepon_hp) }}" class="w-full border rounded px-2 py-1"></div>
            </div>
        </div>
    </fieldset>

    {{-- D. Data Tanah --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2">D. Data Tanah</legend>
        <div class="grid grid-cols-2 gap-3 mt-2 mb-2">
            <div><label>24. Luas Tanah (M²)</label><input type="number" step="0.01" name="luas_tanah" value="{{ old('luas_tanah', $spop->luas_tanah) }}" class="w-full border rounded px-2 py-1"></div>
            <div><label>24a. Zona Nilai Tanah</label><input name="zona_nilai_tanah" value="{{ old('zona_nilai_tanah', $spop->zona_nilai_tanah) }}" class="w-full border rounded px-2 py-1"></div>
        </div>
        <label class="font-bold block mt-2 mb-1">24b. Jenis Tanah</label>
        @foreach([1=>'Tanah + Bangunan', 2=>'Kavling Siap Bangun', 3=>'Tanah Kosong', 4=>'Fasilitas Umum'] as $k=>$v)
            <label class="mr-4"><input type="radio" name="jenis_tanah" value="{{ $k }}" @checked(old('jenis_tanah', $spop->jenis_tanah)==$k)> {{ $v }}</label>
        @endforeach
    </fieldset>

    {{-- F. Pernyataan (E. Data Bangunan sudah dihapus) --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2">F. Pernyataan</legend>
        <div class="mt-2 space-y-2">
            <div><label>27. Tanggal</label><input type="date" name="tanggal_pernyataan" value="{{ old('tanggal_pernyataan', $spop->tanggal_pernyataan) }}" class="w-full border rounded px-2 py-1"></div>
        </div>
    </fieldset>

    {{-- G. Identitas Pendata --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2">G. Identitas Pendata</legend>
        <div class="border p-2 rounded bg-gray-50 mt-2">
            <h4 class="font-bold text-center border-b pb-1 mb-2">PETUGAS PENDATA</h4>
            <div class="grid grid-cols-3 gap-2">
                <div><label>29. Tgl Pendataan</label><input type="date" name="tgl_pendataan" value="{{ old('tgl_pendataan', $spop->tgl_pendataan) }}" class="w-full border rounded px-2 py-1"></div>
                <div><label>31. Nama Jelas</label><input name="pendata_nama" value="{{ old('pendata_nama', $spop->pendata_nama) }}" class="w-full border rounded px-2 py-1"></div>
                <div><label>32. NIP</label><input name="pendata_nip" value="{{ old('pendata_nip', $spop->pendata_nip) }}" class="w-full border rounded px-2 py-1"></div>
            </div>
        </div>
    </fieldset>

    <hr class="my-4 border-2 border-gray-300">
    <h3 class="font-bold text-lg mb-2">LAMPIRAN</h3>

    {{-- Lampiran A --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2">A. Rincian Data Bangunan</legend>
        <div class="mb-2 mt-2">
            <label>5. Jenis Penggunaan Bangunan</label>
            <select name="jns_penggunaan_bangunan" class="w-full md:w-1/2 border rounded px-2 py-1 mt-1">
                <option value="">- pilih -</option>
                @foreach([1=>'Perumahan',2=>'Perkantoran Swasta',3=>'Pabrik',4=>'Toko/Apotik/Pasar/Ruko',5=>'Rumah Sakit/Klinik',6=>'Olah Raga/Rekreasi',7=>'Hotel/Wisma',8=>'Bengkel/Gudang/Pertanian',9=>'Gedung Pemerintah',10=>'Lain-lain',11=>'Bangunan Tidak Kena Pajak',12=>'Bangunan Parkir',13=>'Apartemen',14=>'Pompa Bensin',15=>'Tangki Minyak',16=>'Gedung Sekolah'] as $k=>$v)
                    <option value="{{ $k }}" @selected(old('jns_penggunaan_bangunan', $spop->jns_penggunaan_bangunan)==$k)>{{ $k }} - {{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-4 gap-3 mb-2">
            <div><label>6. Luas Bangunan</label><input type="number" step="0.01" name="luas_bangunan" value="{{ old('luas_bangunan', $spop->luas_bangunan) }}" class="w-full border rounded px-2 py-1"></div>
            <div><label>7. Jml Lantai</label><input type="number" name="jumlah_lantai" value="{{ old('jumlah_lantai', $spop->jumlah_lantai) }}" class="w-full border rounded px-2 py-1"></div>
            <div><label>8. Tahun Dibangun</label><input name="thn_dibangun" value="{{ old('thn_dibangun', $spop->thn_dibangun) }}" class="w-full border rounded px-2 py-1"></div>
            <div><label>9. Tahun Renovasi</label><input name="thn_direnopasi" value="{{ old('thn_direnopasi', $spop->thn_direnopasi) }}" class="w-full border rounded px-2 py-1"></div>
        </div>
        <div class="mb-3"><label>10. Daya Listrik (Watt)</label><input name="daya_listrik" value="{{ old('daya_listrik', $spop->daya_listrik) }}" class="w-full md:w-1/2 border rounded px-2 py-1"></div>
        <div class="grid grid-cols-4 gap-3">
            <div><label>14. Dinding</label><select name="dinding" class="w-full border rounded px-2 py-1"><option value="">-</option>@foreach([1=>'Kaca/Alum',2=>'Beton',3=>'Bata/Conblok',4=>'Kayu',5=>'Seng'] as $k=>$v)<option value="{{ $k }}" @selected(old('dinding', $spop->dinding)==$k)>{{ $v }}</option>@endforeach</select></div>
            <div><label>15. Lantai</label><select name="lantai" class="w-full border rounded px-2 py-1"><option value="">-</option>@foreach([1=>'Marmer',2=>'Keramik',3=>'Terasso',4=>'Ubin PC',5=>'Semen'] as $k=>$v)<option value="{{ $k }}" @selected(old('lantai', $spop->lantai)==$k)>{{ $v }}</option>@endforeach</select></div>
            <div><label>13. Atap</label><select name="atap" class="w-full border rounded px-2 py-1"><option value="">-</option>@foreach([1=>'Decrabon',2=>'Genteng Beton',3=>'Genteng Tanah',4=>'Asbes',5=>'Seng'] as $k=>$v)<option value="{{ $k }}" @selected(old('atap', $spop->atap)==$k)>{{ $v }}</option>@endforeach</select></div>
            <div><label>16. Langit-langit</label><select name="langit_langit" class="w-full border rounded px-2 py-1"><option value="">-</option>@foreach([1=>'Akustik/Jati',2=>'Triplek/Asbes',3=>'Tidak Ada'] as $k=>$v)<option value="{{ $k }}" @selected(old('langit_langit', $spop->langit_langit)==$k)>{{ $v }}</option>@endforeach</select></div>
        </div>
    </fieldset>

    {{-- Lampiran B & C --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <fieldset class="border p-3 rounded">
            <legend class="font-bold px-2">B. Fasilitas</legend>
            <div class="grid grid-cols-3 gap-2 mt-2">
                <div><label>17. AC Split</label><input type="number" name="ac_split" value="{{ old('ac_split', $spop->ac_split) }}" class="w-full border rounded px-2 py-1"></div>
                <div><label>17. AC Window</label><input type="number" name="ac_window" value="{{ old('ac_window', $spop->ac_window) }}" class="w-full border rounded px-2 py-1"></div>
                <div><label>18. AC Sentral</label><select name="ac_sentral" class="w-full border rounded px-2 py-1"><option value="">-</option><option value="Ada" @selected(old('ac_sentral', $spop->ac_sentral)=='Ada')>Ada</option><option value="Tidak Ada" @selected(old('ac_sentral', $spop->ac_sentral)=='Tidak Ada')>Tidak Ada</option></select></div>
            </div>
        </fieldset>

        <fieldset class="border p-3 rounded">
            <legend class="font-bold px-2">C. Data Tambahan</legend>
            <div class="mt-2"><label>27. Kedalaman Sumur Artesis (M)</label><input type="number" step="0.01" name="kedalaman_sumur_artesis" value="{{ old('kedalaman_sumur_artesis', $spop->kedalaman_sumur_artesis) }}" class="w-full border rounded px-2 py-1"></div>
        </fieldset>
    </div>

    {{-- Lampiran D --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2">D. Data Tambahan Bangunan Non-Standard</legend>
        <label class="font-bold block mt-2 mb-1">45. Kelas Bangunan (Apartemen)</label>
        @foreach([1=>'Kelas 1', 2=>'Kelas 2', 3=>'Kelas 3', 4=>'Kelas 4'] as $k=>$v)
            <label class="mr-4"><input type="radio" name="kelas_apartemen" value="{{ $k }}" @checked(old('kelas_apartemen', $spop->kelas_apartemen)==$k)> {{ $v }}</label>
        @endforeach
    </fieldset>

    <div class="flex justify-end gap-2 pt-4">
        <a href="{{ route('spop.index') }}" class="px-4 py-2 border rounded">Batal</a>
        <button class="bg-emerald-600 text-white px-6 py-2 rounded font-bold">Update Data</button>
    </div>
</form>
@endsection