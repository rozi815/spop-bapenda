<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SPOP Bengkalis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-emerald-700 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <div>
                <h1 class="font-bold text-lg">BADAN PENDAPATAN DAERAH</h1>
                <p class="text-sm">Kabupaten Bengkalis - SPOP</p>
            </div>
            <a href="{{ route('spop.index') }}" class="text-sm bg-emerald-800 px-3 py-1 rounded">Daftar SPOP</a>
        </div>
    </nav>
    <main class="max-w-6xl mx-auto py-6 px-4">
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>