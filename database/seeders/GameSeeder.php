<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'nama_game' => 'Tap si Merah',
                'slug' => 'tap-si-merah',
                'deskripsi' => 'Klik lingkaran merah untuk melatih fokus dan kecepatan respons.',
            ],
            [
                'nama_game' => 'Antar ke Rumah',
                'slug' => 'antar-ke-rumah',
                'deskripsi' => 'Seret objek ke tempat yang sesuai untuk melatih koordinasi visual.',
            ],
            [
                'nama_game' => 'Pasang Kartu',
                'slug' => 'pasang-kartu',
                'deskripsi' => 'Cocokkan kartu yang sama untuk melatih memori dan konsentrasi.',
            ],
            [
                'nama_game' => 'Urutkan Angka',
                'slug' => 'urutkan-angka',
                'deskripsi' => 'Susun angka secara berurutan untuk melatih logika sederhana.',
            ],
            [
                'nama_game' => 'Tangkap Warna',
                'slug' => 'tangkap-warna',
                'deskripsi' => 'Pilih warna sesuai instruksi untuk melatih perhatian visual.',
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