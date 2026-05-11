<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameUpdate;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $games = Game::orderBy('tanggal', 'desc')->take(3)->get();
        $updates = GameUpdate::orderBy('tanggal_update', 'desc')->take(3)->get();

        return view('home', compact('games', 'updates'));
    }
}