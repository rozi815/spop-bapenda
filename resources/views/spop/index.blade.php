@extends('layouts.app')
@section('content')
<div class="bg-white rounded shadow p-5">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Daftar SPOP</h2>
        <!-- Tombol Tambah -->
        <a href="{{ route('spop.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded">
            + Tambah SPOP
        </a>
    </div>
    
    <table class="w-full text-sm border">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="p-2 text-left">NOP</th>
                <th class="p-2 text-left">Nama Subjek</th>
                <th class="p-2 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($spops as $s)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-2 font-mono">{{ $s->nop_full }}</td>
                <td class="p-2">{{ $s->nama_subjek_pajak ?? '-' }}</td>
                <td class="p-2 space-x-3">
                    <!-- Tombol Edit -->
                    <a href="{{ route('spop.edit', $s) }}" class="text-blue-600 hover:underline">Edit</a>
                    
                    <!-- Tombol PDF -->
                    <a href="{{ route('spop.pdf', $s) }}" target="_blank" class="text-purple-600 hover:underline">PDF</a>
                    
                    <!-- Tombol Share WA (BARU) -->
                    <a href="{{ route('spop.share_wa', $s) }}" target="_blank" class="text-green-500 hover:underline">WA</a>
                    
                    <!-- Tombol Hapus -->
                    <form action="{{ route('spop.destroy', $s) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="p-3 text-center text-gray-500">Belum ada data SPOP.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <!-- Pagination (Jika datanya banyak) -->
    <div class="mt-4">
        {{ $spops->links() }}
    </div>
</div>
@endsection