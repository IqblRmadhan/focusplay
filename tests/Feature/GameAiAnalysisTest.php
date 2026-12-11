<?php

namespace Tests\Feature;

use App\Models\Anak;
use App\Models\Game;
use App\Models\GameAiAnalysisAttempt;
use App\Models\GameSession;
use App\Models\GameSetting;
use App\Models\User;
use App\Services\AiCreditService;
use App\Services\PremiumGameAnalysisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class GameAiAnalysisTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['ai.api_key' => 'isolated-test-token', 'ai.base_url' => 'https://openrouter.example/api']);
        Http::preventStrayRequests();
    }

    public function test_all_games_can_save_free_statistics_without_calling_ai_or_charging_credit(): void
    {
        $user = $this->parentWithCredits(5);
        $child = $this->child($user);
        $this->actingAs($user);

        foreach (['antar-si-domba', 'pasang-kartu', 'urutkan-angka'] as $slug) {
            $game = Game::create(['nama_game' => 'Permainan '.$slug, 'slug' => $slug]);
            $this->get(route('game.show', ['slug' => $slug, 'anak_id' => $child->id]))->assertOk();
            $this->get(route('game.play', ['slug' => $slug, 'anak_id' => $child->id]))->assertOk();
            $response = $this->post(route('game.simpan'), [
                'anak_id' => $child->id, 'game_id' => $game->id, 'skor' => 30,
                'durasi' => 15, 'akurasi' => 90, 'fase' => 2, 'response_time' => 1.5,
                'ai_message' => 'Ignored browser message',
            ]);

            $session = $game->gameSessions()->sole();
            $response->assertRedirect(route('game.hasil', $session->id));
            $this->assertDatabaseHas('game_sessions', [
                'id' => $session->id, 'skor' => 30, 'durasi' => 15, 'akurasi' => 90,
                'fase' => 2, 'response_time' => 1.5, 'ai_message' => null,
            ]);
            $this->assertStringContainsString('Fase naik', $session->adaptive_note);
            $this->get(route('game.hasil', $session->id))->assertOk()
                ->assertSee('Analisis Hasil dengan AI')->assertSee($session->adaptive_note);
        }

        $this->assertSame(1, (int) GameSetting::where('anak_id', $child->id)->value('fase_terkini'));
        $this->assertSame(5, $this->balance($user));
        $this->assertDatabaseCount('game_ai_analysis_attempts', 0);
        Http::assertNothingSent();
    }

    public function test_zero_balance_shows_premium_and_a_post_cannot_start_analysis(): void
    {
        $user = $this->parentWithCredits();
        $session = $this->gameSession($user);
        $this->actingAs($user)->get(route('game.hasil', $session->id))->assertOk()
            ->assertSee('Saldo kredit AI Anda habis. Beli paket kredit untuk melanjutkan analisis.')
            ->assertSee('Beli Kredit AI')
            ->assertDontSee('name="attempt_version"', false);

        $this->requestAnalysis($session);
        $this->assertDatabaseCount('game_ai_analysis_attempts', 0);
        $this->assertDatabaseCount('ai_credit_transactions', 0);
        Http::assertNothingSent();
    }

    public function test_a_successful_report_costs_one_credit_and_can_be_read_again_for_free(): void
    {
        $user = $this->parentWithCredits(5);
        $session = $this->gameSession($user);
        Http::fake(fn () => $this->report('Saran latihan berikutnya.'));
        $this->actingAs($user);
        $this->post(route('game.analysis.store', $session->id), [
            'attempt_version' => 0, 'credits' => 0, 'user_id' => 999,
        ])->assertStatus(303);
        $this->requestAnalysis($session);

        $this->assertSame(4, $this->balance($user));
        $this->assertSame('Saran latihan berikutnya.', $session->fresh()->ai_message);
        $attempt = $session->latestAiAttempt()->sole();
        $this->assertSame('succeeded', $attempt->status);
        $this->assertDatabaseHas('ai_credit_transactions', [
            'reference' => $attempt->credit_reference, 'type' => 'debit', 'amount' => 1,
        ]);
        $this->get(route('game.hasil', $session->id))->assertOk()
            ->assertSee('Saran latihan berikutnya.')->assertSeeText('4 kredit')
            ->assertDontSee('name="attempt_version"', false);
        $this->get(route('dashboard', ['anak_id' => $session->anak_id]))->assertOk()
            ->assertSeeText('Laporan tersedia')->assertSeeText('Saran latihan berikutnya.');
        Http::assertSentCount(1);
        Http::assertSent(function (Request $request) {
            $prompt = $request['messages'][0]['content'];

            return str_contains($prompt, 'Jangan memberikan diagnosis ADHD')
                && str_contains($prompt, 'Skor: 30')
                && ! str_contains($prompt, 'Nama Anak Privat');
        });
    }

    public function test_overlapping_request_is_rejected_while_provider_is_processing(): void
    {
        $user = $this->parentWithCredits(5);
        $session = $this->gameSession($user);
        $this->actingAs($user);
        $baseTransactionLevel = DB::transactionLevel();
        Http::fake(function () use ($session, $user, $baseTransactionLevel) {
            $this->assertSame($baseTransactionLevel, DB::transactionLevel());
            $attempt = $session->latestAiAttempt()->sole();
            $this->assertSame('processing', $attempt->status);
            $this->assertSame(4, $this->balance($user));
            app(PremiumGameAnalysisService::class)->analyze($user, $session->id, 0);
            app(PremiumGameAnalysisService::class)->analyze($user, $session->id, $attempt->id);
            $result = $this->app['view']->make('game.hasil', [
                'sesi' => $session->fresh(['anak', 'game', 'latestAiAttempt']),
                'aiCreditBalance' => 4,
            ])->render();
            $this->assertStringContainsString('Analisis sedang diproses', $result);
            $this->assertStringNotContainsString('name="attempt_version"', $result);

            return $this->report('Satu laporan tersimpan.');
        });

        $this->requestAnalysis($session);
        $this->assertSame(4, $this->balance($user));
        $this->assertDatabaseCount('game_ai_analysis_attempts', 1);
        Http::assertSentCount(1);
    }

    public function test_failed_provider_refunds_and_a_fresh_retry_can_succeed(): void
    {
        $user = $this->parentWithCredits(1);
        $session = $this->gameSession($user);
        $this->actingAs($user);
        Http::fake(['openrouter.example/*' => Http::sequence()
            ->push(['error' => 'Provider failure'], 503)
            ->pushResponse($this->report('Laporan dari percobaan baru.'))]);

        $this->requestAnalysis($session);
        $failed = $session->latestAiAttempt()->sole();
        $this->assertSame('failed', $failed->status);
        $this->assertNull($session->fresh()->ai_message);
        $this->assertSame(1, $this->balance($user));
        $this->assertDatabaseHas('ai_credit_transactions', ['reference' => $failed->credit_reference.':refund', 'amount' => 1]);
        $this->get(route('game.hasil', $session->id))->assertOk()->assertSeeText('Kredit sudah dikembalikan');
        $this->requestAnalysis($session);
        Http::assertSentCount(1);
        $this->requestAnalysis($session, $failed->id);
        $this->assertSame('Laporan dari percobaan baru.', $session->fresh()->ai_message);
        $this->assertSame(0, $this->balance($user));
        Http::assertSentCount(2);
    }

    public function test_network_timeout_refunds_and_incomplete_output_does_not_become_a_report(): void
    {
        $user = $this->parentWithCredits(1);
        $session = $this->gameSession($user);
        $this->actingAs($user);
        Http::fake(['openrouter.example/*' => Http::failedConnection('Simulated timeout')]);
        $this->requestAnalysis($session);
        $attempt = $session->latestAiAttempt()->firstOrFail();
        $this->assertSame('failed', $attempt->status);
        $this->assertSame(1, $this->balance($user));
        $this->assertNull($session->fresh()->ai_message);

        Http::fake(fn () => $this->report('Laporan belum selesai.', 'length'));
        $this->requestAnalysis($session, $attempt->id);
        $this->assertSame(1, $this->balance($user));
        $this->assertNull($session->fresh()->ai_message);
        $this->assertDatabaseCount('game_ai_analysis_attempts', 2);
    }

    public function test_expired_reservation_is_refunded_once_and_late_response_is_discarded(): void
    {
        $user = $this->parentWithCredits(1);
        $session = $this->gameSession($user);
        $this->actingAs($user);
        $late = true;
        Http::fake(function () use ($user, $session, &$late) {
            if (! $late) {
                return $this->report('Laporan baru.');
            }
            $late = false;
            $attempt = $session->latestAiAttempt()->sole();
            $this->travel(3)->minutes();
            $this->artisan('focusplay:recover-ai-analysis')->expectsOutput('Reservasi analisis yang dipulihkan: 1.')->assertSuccessful();
            $this->artisan('focusplay:recover-ai-analysis')->expectsOutput('Reservasi analisis yang dipulihkan: 0.')->assertSuccessful();
            $this->assertSame(1, $this->balance($user));
            app(PremiumGameAnalysisService::class)->analyze($user, $session->id, $attempt->id);

            return $this->report('Jawaban terlambat.');
        });

        $this->requestAnalysis($session);
        $this->assertSame('Laporan baru.', $session->fresh()->ai_message);
        $this->assertSame(0, $this->balance($user));
        $this->assertDatabaseHas('game_ai_analysis_attempts', ['status' => 'failed', 'failure_code' => 'expired']);
        $this->assertDatabaseCount('ai_credit_transactions', 4);
        Http::assertSentCount(2);
    }

    public function test_deleted_session_during_processing_does_not_strand_a_credit(): void
    {
        $user = $this->parentWithCredits(1);
        $session = $this->gameSession($user);
        $this->actingAs($user);
        Http::fake(function () use ($session) {
            $session->anak->delete();

            return $this->report('Tidak boleh disimpan.');
        });
        $this->requestAnalysis($session);
        $this->assertSame(1, $this->balance($user));
        $this->assertDatabaseHas('game_ai_analysis_attempts', [
            'game_session_id' => null, 'status' => 'failed', 'failure_code' => 'session_unavailable',
        ]);
    }

    public function test_failure_to_persist_a_report_refunds_even_if_the_provider_succeeded(): void
    {
        $user = $this->parentWithCredits(1);
        $session = $this->gameSession($user);
        $this->actingAs($user);
        GameSession::updating(fn (GameSession $candidate) => $candidate->isDirty('ai_message') ? false : null);
        Http::fake(fn () => $this->report('Laporan yang gagal tersimpan.'));

        $this->requestAnalysis($session);
        $this->assertNull($session->fresh()->ai_message);
        $this->assertSame(1, $this->balance($user));
        $this->assertDatabaseHas('game_ai_analysis_attempts', ['status' => 'failed', 'failure_code' => 'interrupted']);
        Http::assertSentCount(1);
    }

    public function test_another_users_session_cannot_be_viewed_or_analyzed(): void
    {
        $session = $this->gameSession($this->parentWithCredits(1));
        $other = $this->parentWithCredits(1);
        $this->get(route('game.hasil', $session->id))->assertRedirect(route('login'));
        $this->post(route('game.analysis.store', $session->id), ['attempt_version' => 0])->assertRedirect(route('login'));
        $this->actingAs($other)->get(route('game.hasil', $session->id))->assertNotFound();
        $this->post(route('game.analysis.store', $session->id), ['attempt_version' => 0])->assertNotFound();
        $this->assertSame(1, $this->balance($other));
        $this->assertDatabaseCount('game_ai_analysis_attempts', 0);
        Http::assertNothingSent();
    }

    public function test_historical_report_remains_visible_without_a_wallet_or_charge(): void
    {
        $user = $this->parentWithCredits();
        $session = $this->gameSession($user);
        $session->update(['ai_message' => '**Catatan lama** tetap tampil.']);
        $this->actingAs($user)->get(route('game.hasil', $session->id))->assertOk()
            ->assertSee('Catatan lama tetap tampil.')->assertDontSee('Beli Kredit AI');
        $this->requestAnalysis($session);
        $this->assertDatabaseCount('game_ai_analysis_attempts', 0);
        $this->assertDatabaseCount('ai_credit_transactions', 0);
        Http::assertNothingSent();
    }

    private function requestAnalysis(GameSession $session, int $version = 0): void
    {
        $this->post(route('game.analysis.store', $session->id), ['attempt_version' => $version])
            ->assertStatus(303)->assertRedirect(route('game.hasil', $session->id).'#analisis-ai');
    }

    private function parentWithCredits(int $amount = 0): User
    {
        $user = User::create(['name' => 'Orang tua', 'email' => Str::uuid().'@example.test', 'password' => 'unused']);
        if ($amount > 0) {
            app(AiCreditService::class)->addCredits($user, $amount, 'test-opening:'.$user->id, 'Testing balance.');
        }

        return $user;
    }

    private function child(User $user): Anak
    {
        return Anak::create(['user_id' => $user->id, 'nama' => 'Nama Anak Privat', 'usia' => 7]);
    }

    private function gameSession(User $user): GameSession
    {
        $child = $this->child($user);
        $game = Game::firstOrCreate(['slug' => 'pasang-kartu'], ['nama_game' => 'Kartu Ingatan']);

        return GameSession::create([
            'anak_id' => $child->id, 'game_id' => $game->id, 'durasi' => 15,
            'skor' => 30, 'akurasi' => 90, 'fase' => 2, 'response_time' => 1.5,
        ]);
    }

    private function balance(User $user): int
    {
        return app(AiCreditService::class)->balance($user);
    }

    private function report(string $content, string $finish = 'stop')
    {
        return Http::response(['choices' => [['message' => ['content' => $content], 'finish_reason' => $finish]]]);
    }
}
