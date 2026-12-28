@extends('layouts.app')
@section('content')
<div class="bg-white rounded shadow p-6">
    <h2 class="text-xl font-bold mb-4">Detail SPOP</h2>
    <div class="mb-2"><b>NOP:</b> {{ $spop->nop_full }}</div>
    <div class="mb-2"><b>Nama Subjek Pajak:</b> {{ $spop->nama_subjek_pajak }}</div>
    <div class="mb-4"><b>Jumlah Bangunan:</b> {{ $spop->jumlah_bangunan }}</div>
    <div class="flex gap-2">
        <a href="{{ route('spop.edit', $spop) }}" class="px-4 py-2 bg-blue-600 text-white rounded">Edit</a>
        <a href="{{ route('spop.pdf', $spop) }}" target="_blank" class="px-4 py-2 bg-purple-600 text-white rounded">Cetak PDF</a>
    </div>
</div>
@endsection