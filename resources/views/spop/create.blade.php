@extends('layouts.app')
@section('content')
<form action="{{ route('spop.store') }}" method="POST" class="bg-white rounded shadow p-5 space-y-4 text-base">
    @csrf
    <h2 class="text-2xl font-bold mb-4">Formulir SPOP</h2>

    {{-- 1. JENIS TRANSAKSI --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2 text-lg">1. Jenis Transaksi</legend>
        @foreach(['1'=>'Perakaman Data','2'=>'Pemutahiran Data','3'=>'Penghapusan Data'] as $k=>$v)
            <div class="mt-2"><label class="text-base"><input type="radio" name="jenis_transaksi" value="{{ $k }}" {{ old('jenis_transaksi')==$k?'checked':'' }}> {{ $v }}</label></div>
        @endforeach
    </fieldset>

    {{-- 2. NOP --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2 text-lg">2. NOP</legend>
        @foreach(['nop_dr'=>'PR','nop_kab'=>'KAB','nop_kec'=>'KEC','nop_kel'=>'KEL/DE','nop_blok'=>'BLOK','nop_no'=>'NO.','nop_urut'=>'URUT','nop_kode'=>'KODE'] as $f=>$lbl)
            <div class="mt-3">
                <label class="text-sm font-semibold">{{ $lbl }}</label>
                @if($f === 'nop_dr')
                    <input name="nop_dr" value="14" readonly class="w-full border rounded px-3 py-2 text-lg mt-1 bg-gray-100 cursor-not-allowed" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}">
                @elseif($f === 'nop_kab')
                    <input name="nop_kab" value="08" readonly class="w-full border rounded px-3 py-2 text-lg mt-1 bg-gray-100 cursor-not-allowed" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}">
                @else
                    <input name="{{ $f }}" value="{{ old($f) }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}">
                @endif
            </div>
        @endforeach
    </fieldset>

    {{-- 3. NOP BERSAMA --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2 text-lg">3. NOP Bersama</legend>
        <input name="nop_bersama" value="{{ old('nop_bersama') }}" class="w-full border rounded px-3 py-2 text-lg mt-2" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}">
    </fieldset>

    {{-- A. INFORMASI TAMBAHAN --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2 text-lg">A. Informasi Tambahan</legend>
        <div class="mt-3"><label class="text-sm font-semibold">4. NOP Asal</label><input name="nop_asal" value="{{ old('nop_asal') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">5. NO SPPT Lama</label><input name="no_sppt_lama" value="{{ old('no_sppt_lama') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
    </fieldset>

    {{-- B. DATA LETAK --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2 text-lg">B. Data Letak Objek Pajak</legend>
        <div class="mt-3"><label class="text-sm font-semibold">6. Nama Jalan</label><input name="nama_jalan" value="{{ old('nama_jalan') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">7. Blok / Kav / Nomor</label><input name="blok_kav" value="{{ old('blok_kav') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">8. Kelurahan / Desa</label><input name="kelurahan_desa" value="{{ old('kelurahan_desa') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">9. RW</label><input name="rw" value="{{ old('rw') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">10. RT</label><input name="rt" value="{{ old('rt') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">11. Kecamatan</label><input name="kecamatan" value="{{ old('kecamatan') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
    </fieldset>

    {{-- C. SUBJEK PAJAK --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2 text-lg">C. Data Subjek Pajak</legend>
        <div class="mt-3">
            <label class="font-semibold text-base">12. Status</label><br>
            @foreach([1=>'Pemilik', 2=>'Penyewa', 3=>'Pengelola', 4=>'Pemakai', 5=>'Sengketa'] as $k=>$v)
                <label class="mr-3 inline-block text-base"><input type="radio" name="status_subjek" value="{{ $k }}" @checked(old('status_subjek')==$k)> {{ $v }}</label>
            @endforeach
        </div>
        <div class="mt-3">
            <label class="font-semibold text-base">13. Pekerjaan</label><br>
            @foreach([1=>'PNS', 2=>'ABRI', 3=>'Pensiunan', 4=>'Badan', 5=>'Lainnya'] as $k=>$v)
                <label class="mr-3 inline-block text-base"><input type="radio" name="pekerjaan_subjek" value="{{ $k }}" @checked(old('pekerjaan_subjek')==$k)> {{ $v }}</label>
            @endforeach
        </div>
        <div class="mt-3"><label class="text-sm font-semibold">14. Nama Subjek Pajak</label><input name="nama_subjek_pajak" value="{{ old('nama_subjek_pajak') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">15. NPWP</label><input name="npwp" value="{{ old('npwp') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">16. Nama Jalan</label><input name="nama_jalan_subjek" value="{{ old('nama_jalan_subjek') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">17. Blok / Kav / Nomor</label><input name="blok_kav_subjek" value="{{ old('blok_kav_subjek') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">18. Kelurahan / Desa</label><input name="kelurahan_subjek" value="{{ old('kelurahan_subjek') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">19. RW</label><input name="rw_subjek" value="{{ old('rw_subjek') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">20. RT</label><input name="rt_subjek" value="{{ old('rt_subjek') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">21. Kecamatan</label><input name="kecamatan_subjek" value="{{ old('kecamatan_subjek') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3">
            <label class="text-sm font-semibold">22. Kabupaten / Kota & Kode Pos</label>
            <input name="kabupaten_subjek" value="BENGKALIS" readonly class="w-full border rounded px-3 py-2 text-lg mt-1 bg-gray-100 cursor-not-allowed">
        </div>
        <div class="mt-3"><label class="text-sm font-semibold">23. Nomor KTP</label><input name="no_ktp" value="{{ old('no_ktp') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">Telepon / HP</label><input name="telepon_hp" value="{{ old('telepon_hp') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
    </fieldset>

    {{-- D. DATA TANAH --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2 text-lg">D. Data Tanah</legend>
        <div class="mt-3"><label class="text-sm font-semibold">24. Luas Tanah (M²)</label><input type="number" step="0.01" name="luas_tanah" value="{{ old('luas_tanah') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">24a. Zona Nilai Tanah</label><input name="zona_nilai_tanah" value="{{ old('zona_nilai_tanah') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3">
            <label class="font-semibold text-base">24b. Jenis Tanah</label><br>
            @foreach([1=>'Tanah + Bangunan', 2=>'Kavling Siap Bangun', 3=>'Tanah Kosong', 4=>'Fasilitas Umum'] as $k=>$v)
                <label class="mr-3 inline-block text-base"><input type="radio" name="jenis_tanah" value="{{ $k }}" @checked(old('jenis_tanah')==$k)> {{ $v }}</label>
            @endforeach
        </div>
    </fieldset>

    {{-- E. DATA BANGUNAN --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2 text-lg">E. Data Bangunan</legend>
        <div class="mt-3"><label class="text-sm font-semibold">25. Jumlah Bangunan</label><input type="number" name="jumlah_bangunan" value="{{ old('jumlah_bangunan') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
    </fieldset>

    {{-- F. PERNYATAAN --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2 text-lg">F. Pernyataan Subjek Pajak</legend>
        <div class="mt-3"><label class="text-sm font-semibold">27. Tanggal Pernyataan</label><input type="date" name="tanggal_pernyataan" value="{{ old('tanggal_pernyataan') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
    </fieldset>

    {{-- G. IDENTITAS PENDATA --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2 text-lg">G. Identitas Pendata</legend>
        <div class="mt-3"><label class="text-sm font-semibold">29. Tanggal Pendataan</label><input type="date" name="tgl_pendataan" value="{{ old('tgl_pendataan') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">31. Nama Jelas</label><input name="pendata_nama" value="{{ old('pendata_nama') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">32. NIP</label><input name="pendata_nip" value="{{ old('pendata_nip') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
    </fieldset>

    <hr class="my-4 border-2 border-gray-300">
    <h3 class="font-bold text-xl mb-2">LAMPIRAN</h3>

    {{-- LAMPIRAN A --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2 text-lg">A. Rincian Data Bangunan</legend>
        <div class="mt-3">
            <label class="text-sm font-semibold">5. Jenis Penggunaan Bangunan</label>
            <select name="jns_penggunaan_bangunan" class="w-full border rounded px-3 py-2 text-lg mt-1">
                <option value="">- pilih -</option>
                @foreach([1=>'Perumahan',2=>'Perkantoran Swasta',3=>'Pabrik',4=>'Toko/Apotik/Pasar/Ruko',5=>'Rumah Sakit/Klinik',6=>'Olah Raga/Rekreasi',7=>'Hotel/Wisma',8=>'Bengkel/Gudang/Pertanian',9=>'Gedung Pemerintah',10=>'Lain-lain',11=>'Bangunan Tidak Kena Pajak',12=>'Bangunan Parkir',13=>'Apartemen',14=>'Pompa Bensin',15=>'Tangki Minyak',16=>'Gedung Sekolah'] as $k=>$v)
                    <option value="{{ $k }}" @selected(old('jns_penggunaan_bangunan')==$k)>{{ $k }} - {{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="mt-3"><label class="text-sm font-semibold">6. Luas Bangunan</label><input type="number" step="0.01" name="luas_bangunan" value="{{ old('luas_bangunan') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">7. Jumlah Lantai</label><input type="number" name="jumlah_lantai" value="{{ old('jumlah_lantai') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">8. Tahun Dibangun</label><input name="thn_dibangun" value="{{ old('thn_dibangun') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">9. Tahun Renovasi</label><input name="thn_direnopasi" value="{{ old('thn_direnopasi') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">10. Daya Listrik (Watt)</label><input name="daya_listrik" value="{{ old('daya_listrik') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3">
            <label class="text-sm font-semibold">11. Kondisi pada Umumnya</label>
            <select name="kondisi_umumnya" class="w-full border rounded px-3 py-2 text-lg mt-1">
                <option value="">-</option>
                @foreach([1=>'Sangat Baik',2=>'Baik',3=>'Sedang',4=>'Jelek'] as $k=>$v)
                    <option value="{{ $k }}" @selected(old('kondisi_umumnya')==$k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="mt-3">
            <label class="text-sm font-semibold">14. Dinding</label>
            <select name="dinding" class="w-full border rounded px-3 py-2 text-lg mt-1"><option value="">-</option>@foreach([1=>'Kaca/Alum',2=>'Beton',3=>'Bata/Conblok',4=>'Kayu',5=>'Seng'] as $k=>$v)<option value="{{ $k }}" @selected(old('dinding')==$k)>{{ $v }}</option>@endforeach</select>
        </div>
        <div class="mt-3">
            <label class="text-sm font-semibold">15. Lantai</label>
            <select name="lantai" class="w-full border rounded px-3 py-2 text-lg mt-1"><option value="">-</option>@foreach([1=>'Marmer',2=>'Keramik',3=>'Terasso',4=>'Ubin PC',5=>'Semen'] as $k=>$v)<option value="{{ $k }}" @selected(old('lantai')==$k)>{{ $v }}</option>@endforeach</select>
        </div>
        <div class="mt-3">
            <label class="text-sm font-semibold">13. Atap</label>
            <select name="atap" class="w-full border rounded px-3 py-2 text-lg mt-1"><option value="">-</option>@foreach([1=>'Decrabon',2=>'Genteng Beton',3=>'Genteng Tanah',4=>'Asbes',5=>'Seng'] as $k=>$v)<option value="{{ $k }}" @selected(old('atap')==$k)>{{ $v }}</option>@endforeach</select>
        </div>
        <div class="mt-3">
            <label class="text-sm font-semibold">16. Langit-langit</label>
            <select name="langit_langit" class="w-full border rounded px-3 py-2 text-lg mt-1"><option value="">-</option>@foreach([1=>'Akustik/Jati',2=>'Triplek/Asbes',3=>'Tidak Ada'] as $k=>$v)<option value="{{ $k }}" @selected(old('langit_langit')==$k)>{{ $v }}</option>@endforeach</select>
        </div>
    </fieldset>

    {{-- LAMPIRAN B --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2 text-lg">B. Fasilitas</legend>
        <div class="mt-3"><label class="text-sm font-semibold">17. AC Split</label><input type="number" name="ac_split" value="{{ old('ac_split') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3"><label class="text-sm font-semibold">17. AC Window</label><input type="number" name="ac_window" value="{{ old('ac_window') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
        <div class="mt-3">
            <label class="text-sm font-semibold">18. AC Sentral</label>
            <select name="ac_sentral" class="w-full border rounded px-3 py-2 text-lg mt-1"><option value="">-</option><option value="Ada" @selected(old('ac_sentral')=='Ada')>Ada</option><option value="Tidak Ada" @selected(old('ac_sentral')=='Tidak Ada')>Tidak Ada</option></select>
        </div>
        <div class="mt-3">
            <label class="text-sm font-semibold">19. Luas Kolam Renang (M²)</label>
            <input type="number" step="0.01" name="luas_kolam_renang" value="{{ old('luas_kolam_renang') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}">
        </div>
        <div class="mt-3">
            <label class="text-sm font-semibold">20. Luas Perkerasan Halaman (M²)</label>
            <input type="number" step="0.01" name="luas_perkerasan_halaman" value="{{ old('luas_perkerasan_halaman') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}">
        </div>
    </fieldset>

    {{-- LAMPIRAN C --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2 text-lg">C. Data Tambahan</legend>
        <div class="mt-3"><label class="text-sm font-semibold">27. Kedalaman Sumur Artesis (M)</label><input type="number" step="0.01" name="kedalaman_sumur_artesis" value="{{ old('kedalaman_sumur_artesis') }}" class="w-full border rounded px-3 py-2 text-lg mt-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); focusNext(this);}"></div>
    </fieldset>

    {{-- LAMPIRAN D --}}
    <fieldset class="border p-3 rounded">
        <legend class="font-bold px-2 text-lg">D. Data Tambahan Bangunan Non-Standard</legend>
        <div class="mt-3">
            <label class="font-semibold text-base">45. Kelas Bangunan (Apartemen)</label><br>
            @foreach([1=>'Kelas 1', 2=>'Kelas 2', 3=>'Kelas 3', 4=>'Kelas 4'] as $k=>$v)
                <label class="mr-3 inline-block text-base"><input type="radio" name="kelas_apartemen" value="{{ $k }}" @checked(old('kelas_apartemen')==$k)> {{ $v }}</label>
            @endforeach
        </div>
    </fieldset>

    <div class="flex justify-end gap-2 pt-4">
        <a href="{{ route('spop.index') }}" class="px-6 py-2 border rounded text-base">Batal</a>
        <button class="bg-emerald-600 text-white px-8 py-2 rounded font-bold text-lg">Simpan Data</button>
    </div>
</form>

<script>
    function focusNext(current) {
        const elements = document.querySelectorAll('input:not([type=radio]):not([type=checkbox]):not([readonly]):not([type=file]), select');
        for (let i = 0; i < elements.length; i++) {
            if (elements[i] === current) {
                if (elements[i + 1]) elements[i + 1].focus();
                break;
            }
        }
    }
</script>
@endsection