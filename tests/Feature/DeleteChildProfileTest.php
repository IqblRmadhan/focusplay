<?php

namespace Tests\Feature;

use App\Models\Anak;
use App\Models\Game;
use App\Models\GameSession;
use App\Models\GameSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DeleteChildProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_can_delete_their_child_and_related_game_data(): void
    {
        $user = $this->createUser();
        $anak = Anak::create([
            'user_id' => $user->id,
            'nama' => 'Aira',
            'usia' => 7,
        ]);
        $game = Game::create([
            'nama_game' => 'Kartu Ingatan',
            'slug' => 'pasang-kartu',
        ]);

        GameSession::create([
            'anak_id' => $anak->id,
            'game_id' => $game->id,
            'durasi' => 60,
            'skor' => 100,
            'akurasi' => 90,
            'fase' => 2,
        ]);
        GameSetting::create([
            'anak_id' => $anak->id,
            'batas_waktu' => 60,
        ]);

        $response = $this
            ->actingAs($user)
            ->delete(route('anak.destroy', $anak->id));

        $response
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('anaks', ['id' => $anak->id]);
        $this->assertDatabaseMissing('game_sessions', ['anak_id' => $anak->id]);
        $this->assertDatabaseMissing('game_settings', ['anak_id' => $anak->id]);
    }

    public function test_parent_cannot_delete_another_parents_child(): void
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();
        $otherChild = Anak::create([
            'user_id' => $otherUser->id,
            'nama' => 'Bima',
            'usia' => 8,
        ]);

        $response = $this
            ->actingAs($user)
            ->delete(route('anak.destroy', $otherChild->id));

        $response->assertNotFound();
        $this->assertDatabaseHas('anaks', ['id' => $otherChild->id]);
    }

    private function createUser(): User
    {
        return User::create([
            'name' => 'Orang Tua',
            'email' => Str::uuid() . '@example.com',
            'password' => 'password',
            'role' => 'parent',
        ]);
    }
}
