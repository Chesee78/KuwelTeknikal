<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seed games
        \App\Models\Game::create([
            'id_game' => 1,
            'judul_game' => 'Kingdom Come: Deliverance II',
            'deskripsi_game' => 'Ini adalah deskripsi detail game sesuai dengan desain Figma. Bagian ini tidak ikut scroll, hanya fokus ke informasi game.',
            'tanggal' => '2024-01-01',
            'gambar' => 'kcd2.jpg',
            'id_genre' => 1,
            'id_user' => 1
        ]);

        \App\Models\Game::create([
            'id_game' => 2,
            'judul_game' => 'Game Title 2',
            'deskripsi_game' => 'Description for game 2.',
            'tanggal' => '2024-02-01',
            'gambar' => 'game2.jpg',
            'id_genre' => 2,
            'id_user' => 1
        ]);

        \App\Models\Game::create([
            'id_game' => 3,
            'judul_game' => 'Game Title 3',
            'deskripsi_game' => 'Description for game 3.',
            'tanggal' => '2024-03-01',
            'gambar' => 'game3.jpg',
            'id_genre' => 1,
            'id_user' => 1
        ]);

        \App\Models\Game::create([
            'id_game' => 4,
            'judul_game' => 'Game Title 4',
            'deskripsi_game' => 'Description for game 4.',
            'tanggal' => '2024-04-01',
            'gambar' => 'game4.jpg',
            'id_genre' => 2,
            'id_user' => 1
        ]);

        \App\Models\Game::create([
            'id_game' => 5,
            'judul_game' => 'Game Title 5',
            'deskripsi_game' => 'Description for game 5.',
            'tanggal' => '2024-05-01',
            'gambar' => 'game5.jpg',
            'id_genre' => 1,
            'id_user' => 1
        ]);

        \App\Models\Game::create([
            'id_game' => 6,
            'judul_game' => 'Game Title 6',
            'deskripsi_game' => 'Description for game 6.',
            'tanggal' => '2024-06-01',
            'gambar' => 'game6.jpg',
            'id_genre' => 2,
            'id_user' => 1
        ]);

        \App\Models\Game::create([
            'id_game' => 7,
            'judul_game' => 'Game Title 7',
            'deskripsi_game' => 'Description for game 7.',
            'tanggal' => '2024-07-01',
            'gambar' => 'game7.jpg',
            'id_genre' => 1,
            'id_user' => 1
        ]);

        \App\Models\Game::create([
            'id_game' => 8,
            'judul_game' => 'Game Title 8',
            'deskripsi_game' => 'Description for game 8.',
            'tanggal' => '2024-08-01',
            'gambar' => 'game8.jpg',
            'id_genre' => 2,
            'id_user' => 1
        ]);

        \App\Models\Game::create([
            'id_game' => 9,
            'judul_game' => 'Game Title 9',
            'deskripsi_game' => 'Description for game 9.',
            'tanggal' => '2024-09-01',
            'gambar' => 'game9.jpg',
            'id_genre' => 1,
            'id_user' => 1
        ]);

        \App\Models\Game::create([
            'id_game' => 10,
            'judul_game' => 'Game Title 10',
            'deskripsi_game' => 'Description for game 10.',
            'tanggal' => '2024-10-01',
            'gambar' => 'game10.jpg',
            'id_genre' => 2,
            'id_user' => 1
        ]);
    }
}
