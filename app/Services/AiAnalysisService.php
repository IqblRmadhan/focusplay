<?php

namespace App\Services;

use App\Models\GameSession;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiAnalysisService
{
    public function generateGameFeedback(GameSession $session): ?string
    {
        $apiKey = config('ai.api_key');
        if (! $apiKey) {
            Log::warning('AI analysis unavailable: API key is not configured.');

            return null;
        }

        $prompt = <<<PROMPT
Kamu adalah asisten pendamping FocusPlay. Tulis catatan untuk orang tua berdasarkan data permainan ini.
Jangan memberikan diagnosis ADHD, kesimpulan medis, atau saran medis. Jangan menyimpulkan kondisi anak dari hasil permainan.

Berikan apresiasi, ringkasan performa, saran pendampingan sederhana, dan pertimbangan tentang waktu bermain berikutnya.
Gunakan bahasa Indonesia yang ramah, maksimal dua paragraf, dengan teks biasa tanpa Markdown.

Permainan: {$session->game->nama_game}
Durasi (detik): {$session->durasi}
Skor: {$session->skor}
Akurasi (persen): {$session->akurasi}
Fase akhir: {$session->fase}
Waktu respons (detik): {$session->response_time}
PROMPT;

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->withoutRedirecting()
                ->connectTimeout(5)
                ->timeout(30)
                ->post(rtrim(config('ai.base_url'), '/').'/v1/chat/completions', [
                    'model' => config('ai.model'),
                    'messages' => [['role' => 'user', 'content' => $prompt]],
                    'max_tokens' => 400,
                ]);
        } catch (ConnectionException) {
            Log::warning('AI analysis provider connection failed or timed out.');

            return null;
        }

        if (! $response->successful()) {
            Log::warning('AI analysis provider rejected the request.', ['status' => $response->status()]);

            return null;
        }

        $content = $response->json('choices.0.message.content');
        $finish = $response->json('choices.0.finish_reason');
        $report = is_string($content) ? trim(str_replace('**', '', $content)) : '';
        if ($report === '' || strlen($report) > 10_000 || ($finish !== null && $finish !== 'stop')) {
            Log::warning('AI analysis provider returned an empty or incomplete report.');

            return null;
        }

        return $report;
    }
}
