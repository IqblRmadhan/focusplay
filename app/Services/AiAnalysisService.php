<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiAnalysisService
{
    public function generateGameFeedback($anak, $game, $sesi): string
    {
        $apiKey = env('GEMINI_API_KEY');

        Log::info('=== MULAI GEMINI AI ANALYSIS ===');
        Log::info('Gemini API key terbaca: ' . ($apiKey ? 'YA' : 'TIDAK'));

        if (!$apiKey) {
            Log::warning('Gemini API key kosong. Menggunakan fallback message.');
            return $this->fallbackMessage($anak, $game, $sesi);
        }

        $prompt = "
Kamu adalah asisten pendamping aplikasi FocusPlay.

Tugas:
Buat catatan sederhana berdasarkan hasil permainan anak.
Jangan memberikan diagnosis ADHD.
Jangan menyebut anak pasti ADHD atau tidak ADHD.

Berikan:
1. Apresiasi untuk anak
2. Analisis singkat performa berdasarkan data game
3. Saran sederhana untuk orang tua
4. Saran apakah waktu bermain sebaiknya dinaikkan, diturunkan, atau dipertahankan

Gunakan bahasa Indonesia yang ramah, singkat, dan mudah dipahami.
Maksimal 2 paragraf.

Data:
Nama anak: {$anak->nama}
Nama game: {$game->nama_game}
Durasi bermain: {$sesi->durasi} detik
Skor: {$sesi->skor}
Akurasi: {$sesi->akurasi}%
Fase akhir: {$sesi->fase}
Response time: {$sesi->response_time} detik
";

        try {
            Log::info('Mengirim request ke Gemini...');

            $response = Http::timeout(30)
               ->post(
    'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $apiKey,
                    [
                        'contents' => [
                            [
                                'parts' => [
                                    [
                                        'text' => $prompt
                                    ]
                                ]
                            ]
                        ],
                        'generationConfig' => [
                            'temperature' => 0.7,
                            'maxOutputTokens' => 250,
                        ],
                    ]
                );

            Log::info('Gemini status: ' . $response->status());
            Log::info('Gemini body: ' . $response->body());

            if (!$response->successful()) {
                Log::warning('Gemini gagal. Menggunakan fallback message.');
                return $this->fallbackMessage($anak, $game, $sesi);
            }

            $aiText = $response->json('candidates.0.content.parts.0.text');

            if (!$aiText) {
                Log::warning('Response Gemini berhasil, tapi teks AI kosong. Menggunakan fallback message.');
                return $this->fallbackMessage($anak, $game, $sesi);
            }

            Log::info('Gemini berhasil membuat catatan.');
            Log::info('Gemini message: ' . $aiText);
            Log::info('=== SELESAI GEMINI AI ANALYSIS ===');

            return $aiText;

        } catch (\Exception $e) {
            Log::error('Gemini exception: ' . $e->getMessage());
            Log::warning('Terjadi exception. Menggunakan fallback message.');

            return $this->fallbackMessage($anak, $game, $sesi);
        }
    }

    private function fallbackMessage($anak, $game, $sesi): string
    {
        Log::info('Fallback message dijalankan.');

        if ($sesi->akurasi >= 80) {
            $saranWaktu = 'Waktu bermain dapat dipertahankan atau dinaikkan sedikit pada sesi berikutnya.';
        } elseif ($sesi->akurasi >= 60) {
            $saranWaktu = 'Waktu bermain sebaiknya dipertahankan dulu agar anak tetap nyaman.';
        } else {
            $saranWaktu = 'Waktu bermain sebaiknya diturunkan sedikit agar anak tidak cepat lelah.';
        }

        return "Hebat, {$anak->nama} sudah menyelesaikan permainan {$game->nama_game}. "
            . "Akurasi permainan adalah {$sesi->akurasi}%, dengan fase akhir {$sesi->fase}. "
            . "Pendamping dapat memberikan apresiasi dan menemani anak berlatih secara bertahap. "
            . $saranWaktu;
    }
}