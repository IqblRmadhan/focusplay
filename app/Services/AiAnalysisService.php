<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiAnalysisService
{
    public function generateGameFeedback($anak, $game, $sesi): string
    {
        $apiKey = env('AI_API_KEY');
        $baseUrl = rtrim(env('AI_BASE_URL', 'https://api.freemodel.dev'), '/');
        $model = env('AI_MODEL', 'gpt-5.5');

        Log::info('=== MULAI FREEMODEL AI ANALYSIS ===');
        Log::info('Freemodel API key terbaca: ' . ($apiKey ? 'YA' : 'TIDAK'));

        if (!$apiKey) {
            Log::warning('Freemodel API key kosong. Menggunakan fallback message.');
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
Gunakan teks biasa tanpa format Markdown, tanda bintang, judul, atau bullet.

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
            Log::info('Mengirim request ke Freemodel...');

            $response = Http::withToken($apiKey)
                ->timeout(30)
                ->post($baseUrl . '/v1/responses', [
                    'model' => $model,
                    'input' => $prompt,
                    'max_output_tokens' => 250,
                ]);

            Log::info('Freemodel status: ' . $response->status());
            Log::info('Freemodel body: ' . $response->body());

            if (!$response->successful()) {
                Log::warning('Freemodel gagal. Menggunakan fallback message.');
                return $this->fallbackMessage($anak, $game, $sesi);
            }

            $aiText = $response->json('output.0.content.0.text');

            if (!$aiText) {
                Log::warning('Response Freemodel berhasil, tapi teks AI kosong. Menggunakan fallback message.');
                return $this->fallbackMessage($anak, $game, $sesi);
            }

            $aiText = $this->sanitizeResponse($aiText);

            Log::info('Freemodel berhasil membuat catatan.');
            Log::info('Freemodel message: ' . $aiText);
            Log::info('=== SELESAI FREEMODEL AI ANALYSIS ===');

            return $aiText;
        } catch (\Exception $e) {
            Log::error('Freemodel exception: ' . $e->getMessage());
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

    private function sanitizeResponse(string $text): string
    {
        return trim(str_replace('**', '', $text));
    }
}
