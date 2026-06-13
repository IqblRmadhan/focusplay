<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        Game::where('slug', 'antar-ke-rumah')->update([
            'nama_game' => 'Antar si Domba',
            'slug' => 'antar-si-domba',
            'deskripsi' => 'Seret domba ke rumah dengan warna yang sesuai untuk melatih koordinasi visual.',
        ]);

        $games = [
            [
                'nama_game' => 'Antar si Domba',
                'slug' => 'antar-si-domba',
                'deskripsi' => 'Seret domba ke rumah dengan warna yang sesuai untuk melatih koordinasi visual.',
            ],
            [
                'nama_game' => 'Kartu Ingatan',
                'slug' => 'pasang-kartu',
                'deskripsi' => 'Cocokkan kartu yang sama untuk melatih memori dan konsentrasi.',
            ],
            [
                'nama_game' => 'Urutkan Angka',
                'slug' => 'urutkan-angka',
                'deskripsi' => 'Susun angka secara berurutan untuk melatih logika sederhana.',
            ],
        ];

        foreach ($games as $game) {
            Game::updateOrCreate(
                ['slug' => $game['slug']],
                $game
            );
        }
    }
}
