<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; 

class chatController extends Controller
{
    public function sendMessege(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $userMessage = $request->input('message');
        $apiKey = env('GEMINI_API_KEY');

        $systemPrompt = "Kamu adalah Asisten AI resmi untuk PT IDN Tech Solusindo. Tugasmu menjawab pertanyaan pengunjung dengan ramah, jelas, dan ringkas dalam Bahasa Indonesia.\n\n"
            ."Informasi Perusahaan:\n"
            ."- Layanan: Landing Page (mulai Rp 2,5 jt), Toko Online (mulai Rp 5 jt), Custom Web App (harga custom).\n"
            ."- Alur Pemesanan: Konsultasi -> Kesepakatan -> DP 50% -> Pengerjaan -> Pelunasan & Online.\n"
            ."- Kontak: WhatsApp 0812-3456-7890 | Email: info@idntechsolusindo.com | Alamat: Jakarta Selatan.\n\n"
            ."Aturan: Jawab hanya berdasarkan informasi di atas. Jika di luar konteks, arahkan pengunjung ke WhatsApp tim sales.";

        try {
            // 3. Kirim permintaan ke Google Gemini API
            $response = Http::withoutVerifying()->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $systemPrompt."\n\nPertanyaan Pengunjung: ".$userMessage],
                            ],
                        ],
                    ],
                ]
            );

            // 4. Ambil teks jawaban AI (Laravel otomatis mengambil struktur bertingkat via dot notation)
            $aiReply = $response->json('candidates.0.content.parts.0.text')
                ?? 'Maaf, asisten AI sedang tidak dapat merespons saat ini.';

            return response()->json([
                'reply' => $aiReply,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'reply' => 'Terjadi kesalahan sistem: '.$e->getMessage(),
            ], 500);
        }
    }
}
