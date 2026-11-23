<?php

namespace App\Services;

use App\Models\GameAiAnalysisAttempt;
use App\Models\GameSession;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class PremiumGameAnalysisService
{
    private const RESERVATION_SECONDS = 120;

    public function __construct(
        private AiCreditService $credits,
        private AiAnalysisService $provider,
    ) {}

    public function analyze(User $user, int $sessionId, int $expectedAttemptId): void
    {
        $reservation = $this->reserve($user, $sessionId, $expectedAttemptId);
        if ($reservation === null) {
            return;
        }

        [$attempt, $session] = $reservation;
        try {
            $report = $this->provider->generateGameFeedback($session);
            $this->settle($attempt, $report, 'provider_unavailable');
        } catch (Throwable $exception) {
            Log::error('Premium analysis interrupted.', ['attempt_id' => $attempt->id, 'type' => $exception::class]);
            $this->settle($attempt, null, 'interrupted');
        }
    }

    public function recoverExpired(): int
    {
        $recovered = 0;
        GameAiAnalysisAttempt::query()
            ->where('status', GameAiAnalysisAttempt::PROCESSING)
            ->where('expires_at', '<=', now())
            ->chunkById(100, function ($attempts) use (&$recovered) {
                foreach ($attempts as $attempt) {
                    if ($this->settle($attempt, null, 'expired', onlyExpired: true)) {
                        $recovered++;
                    }
                }
            });

        return $recovered;
    }

    /** @return array{GameAiAnalysisAttempt, GameSession}|null */
    private function reserve(User $user, int $sessionId, int $expectedAttemptId): ?array
    {
        return DB::transaction(function () use ($user, $sessionId, $expectedAttemptId) {
            $owner = User::query()->lockForUpdate()->findOrFail($user->id);
            $session = GameSession::query()->ownedBy($owner)->lockForUpdate()->findOrFail($sessionId);
            if ($session->hasAiReport()) {
                return null;
            }

            $previous = GameAiAnalysisAttempt::query()
                ->where('game_session_id', $session->id)->latest('id')->lockForUpdate()->first();
            if (($previous?->id ?? 0) !== $expectedAttemptId || $previous?->status === GameAiAnalysisAttempt::SUCCEEDED) {
                return null;
            }
            if ($previous?->status === GameAiAnalysisAttempt::PROCESSING) {
                if (! $previous->hasExpired()) {
                    return null;
                }
                $this->refund($previous, $owner, 'expired');
            }

            if (! $this->credits->hasEnoughCredits($owner)) {
                return null;
            }

            $started = now();
            $attempt = GameAiAnalysisAttempt::forceCreate([
                'game_session_id' => $session->id,
                'user_id' => $owner->id,
                'status' => GameAiAnalysisAttempt::PROCESSING,
                'credit_reference' => 'ai-session:'.$session->id.':'.strtolower((string) Str::ulid()),
                'credits_reserved' => AiCreditService::ANALYSIS_COST,
                'started_at' => $started,
                'expires_at' => $started->copy()->addSeconds(self::RESERVATION_SECONDS),
            ]);
            $this->credits->useCredits($owner, $attempt->credits_reserved, $attempt->credit_reference, 'Reservasi analisis hasil permainan.');

            return [$attempt, $session->load('game')];
        }, attempts: 3);
    }

    private function settle(GameAiAnalysisAttempt $reservation, ?string $report, string $failure, bool $onlyExpired = false): bool
    {
        return DB::transaction(function () use ($reservation, $report, $failure, $onlyExpired) {
            $owner = User::query()->lockForUpdate()->find($reservation->user_id);
            if ($owner === null) {
                return false;
            }

            $session = $reservation->game_session_id === null ? null : GameSession::query()
                ->ownedBy($owner)->lockForUpdate()->find($reservation->game_session_id);
            $attempt = GameAiAnalysisAttempt::query()->lockForUpdate()->find($reservation->id);
            if ($attempt?->status !== GameAiAnalysisAttempt::PROCESSING) {
                return false;
            }
            $expired = $attempt->hasExpired();
            if ($onlyExpired && ! $expired) {
                return false;
            }

            if ($report === null || $expired || $session === null || $session->hasAiReport()) {
                $reason = match (true) {
                    $expired => 'expired',
                    $session === null => 'session_unavailable',
                    $session->hasAiReport() => 'report_exists',
                    default => $failure,
                };
                $this->refund($attempt, $owner, $reason);

                return true;
            }

            $saved = $session->forceFill(['ai_message' => $report])->saveOrFail();
            if (! $saved || ! $attempt->forceFill([
                'status' => GameAiAnalysisAttempt::SUCCEEDED,
                'finished_at' => now(),
            ])->saveOrFail()) {
                throw new RuntimeException('AI report could not be finalized.');
            }

            return true;
        }, attempts: 3);
    }

    private function refund(GameAiAnalysisAttempt $attempt, User $owner, string $reason): void
    {
        $this->credits->addCredits(
            $owner,
            $attempt->credits_reserved,
            $attempt->credit_reference.':refund',
            'Pengembalian kredit analisis hasil permainan.',
        );
        if (! $attempt->forceFill([
            'status' => GameAiAnalysisAttempt::FAILED,
            'finished_at' => now(),
            'failure_code' => $reason,
        ])->saveOrFail()) {
            throw new RuntimeException('AI credit refund could not be finalized.');
        }
    }
}
