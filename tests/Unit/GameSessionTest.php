<?php

namespace Tests\Unit;

use App\Models\GameSession;
use PHPUnit\Framework\TestCase;

class GameSessionTest extends TestCase
{
    public function test_ai_message_removes_markdown_bold_markers(): void
    {
        $session = new GameSession([
            'ai_message' => '**Apresiasi:** Permainan selesai dengan **baik**.',
        ]);

        $this->assertSame(
            'Apresiasi: Permainan selesai dengan baik.',
            $session->ai_message
        );
    }
}
