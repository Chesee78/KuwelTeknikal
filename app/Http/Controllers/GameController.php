<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function store(Request $request)
    {
        Game::create([
            'judul_game' => $request->judul_game,
            'deskripsi' => $request->deskripsi,
            'gambar' => $request->gambar,
            'id_genre' => $request->id_genre,
            'tanggal' => now()
        ]);

        return redirect('/game');
    }

    public function game()
    {
        $games = Game::all();
        return view('game', compact('games'));
    }

    public function detail($id)
    {
        $game = Game::findOrFail($id);
        return view('game-detail', compact('game'));
    }

    public function show($id)
    {
        $game = Game::with('genre')->findOrFail($id);
        return view('game-detail', compact('game'));
    }


}