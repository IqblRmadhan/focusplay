<?php

namespace App\Console\Commands;

use App\Services\PremiumGameAnalysisService;
use Illuminate\Console\Command;

class RecoverGameAiAnalysis extends Command
{
    protected $signature = 'focusplay:recover-ai-analysis';

    protected $description = 'Kembalikan kredit untuk analisis permainan yang melewati batas waktu';

    public function handle(PremiumGameAnalysisService $analysis): int
    {
        $recovered = $analysis->recoverExpired();
        $this->info("Reservasi analisis yang dipulihkan: {$recovered}.");

        return self::SUCCESS;
    }
}
