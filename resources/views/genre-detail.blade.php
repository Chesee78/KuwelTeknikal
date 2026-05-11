@extends('layouts.app')

@section('content')
  <div class="genre-detail-container">
    <h2 class="genre-title">{{ $genre->nama_genre }}</h2>

    <div class="scroll-x">
      <div class="genre-game-wrapper">
        @forelse ($genre->games as $game)
          <a href="{{ route('game-detail', $game->id_game) }}" class="genre-game-card">
            <img src="{{ asset('images/' . $game->gambar) }}" alt="{{ $game->judul_game }}">
            <div class="card-title">{{ $game->judul_game }}</div>
          </a>
        @empty
          <p class="beritahu">Tidak ada game pada genre ini</p>
        @endforelse
      </div>
    </div>
  </div>
@endsection