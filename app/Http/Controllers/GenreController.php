<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function genre()
    {
        $genres = Genre::all();
        return view('genre', compact('genres'));
    }

    public function detail($id)
    {
        $genre = Genre::findOrFail($id);
        return view('genre-detail', compact('genre'));
    }
}
