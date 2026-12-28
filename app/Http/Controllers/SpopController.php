<?php

namespace App\Http\Controllers;

use App\Models\Spop;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SpopController extends Controller
{
    public function index()
    {
        $spops = Spop::latest()->paginate(15);
        return view('spop.index', compact('spops'));
    }

    public function create() { return view('spop.create'); }

    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('foto_ktp')) {
            $file = $request->file('foto_ktp');
            $namaFile = 'ktp_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/ktp'), $namaFile);
            $data['foto_ktp'] = $namaFile;
        }

        Spop::create($data);
        return redirect()->route('spop.index')->with('success', 'SPOP berhasil disimpan.');
    }

    public function show(Spop $spop) { return view('spop.show', compact('spop')); }

    public function edit(Spop $spop) { return view('spop.edit', compact('spop')); }

    public function update(Request $request, Spop $spop)
    {
        $data = $request->all();

        if ($request->hasFile('foto_ktp')) {
            $file = $request->file('foto_ktp');
            $namaFile = 'ktp_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/ktp'), $namaFile);
            $data['foto_ktp'] = $namaFile;
        }

        $spop->update($data);
        return redirect()->route('spop.index')->with('success', 'SPOP berhasil diperbarui.');
    }

    public function destroy(Spop $spop)
    {
        $spop->delete();
        return redirect()->route('spop.index')->with('success', 'SPOP berhasil dihapus.');
    }

    public function pdf(Spop $spop)
    {
        $pdf = Pdf::loadView('spop.pdf', compact('spop'))->setPaper('a4', 'portrait');
        return $pdf->stream('SPOP-'.$spop->nop_full.'.pdf');
    }

    public function download(Spop $spop)
    {
        $pdf = Pdf::loadView('spop.pdf', compact('spop'))->setPaper('a4', 'portrait');
        return $pdf->download('SPOP-'.$spop->nop_full.'.pdf');
    }

    public function shareWa(Spop $spop)
    {
        $pdfUrl = route('spop.pdf', $spop);
        $pesan = "Berikut adalah data SPOP dengan NOP: " . $spop->nop_full . "\nSilakan buka link berikut untuk melihat PDF-nya:\n" . $pdfUrl;
        $waUrl = "https://wa.me/?text=" . urlencode($pesan);
        return redirect($waUrl);
    }

    // ============ OCR KTP DENGAN GEMINI VISION ============
    public function ocrKtp(Request $request)
    {
        $request->validate([
            'ktp_file' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ]);

        $file = $request->file('ktp_file');
        $mime = $file->getMimeType();
        $base64 = base64_encode(file_get_contents($file->getRealPath()));
        $apiKey = env('GEMINI_API_KEY');

        $prompt = "Baca gambar KTP Indonesia ini dengan teliti. Kembalikan HANYA JSON valid tanpa markdown, format:
{\"nik\":\"\",\"nama\":\"\",\"alamat\":\"\",\"rt\":\"\",\"rw\":\"\",\"kelurahan\":\"\",\"kecamatan\":\"\",\"kabupaten\":\"\"}
Aturan: salin persis huruf/angka sesuai KTP (UPPERCASE). Untuk alamat ambil nama jalan/dusun saja tanpa RT/RW. RT dan RW pisahkan angkanya saja (misal 001 dan 003). Jika tidak terbaca, string kosong.";

        $payload = [
            'contents' => [[
                'parts' => [
                    ['text' => $prompt],
                    ['inline_data' => [
                        'mime_type' => $mime,
                        'data' => $base64,
                    ]],
                ],
            ]],
        ];

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . $apiKey;

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 60,
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $json = json_decode($response, true);

        if ($httpCode !== 200) {
            return response()->json([
                'success' => false,
                'message' => $json['error']['message'] ?? 'Gagal menghubungi Gemini API',
                'raw' => $response,
            ], 422);
        }

        $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
        $text = preg_replace('/```json|```/', '', $text);
        $data = json_decode(trim($text), true);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Format balasan AI tidak valid',
                'raw' => $text,
            ], 422);
        }

        return response()->json(['success' => true, 'data' => $data]);
    }
}