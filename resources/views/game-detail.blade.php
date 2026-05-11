@extends('layouts.app')

@section('content')
<div class="game-detail-container">
  <div class="game-sidebar">
    <h2 class="game-title">{{ $game->judul_game }}</h2>
    <p class="game-description">
      {{ $game->deskripsi_game }}
    </p>
    @if($game->updates)
      <h3 class="updates-title">Updates:</h3>
      <ul class="updates-list">
        @foreach($game->updates as $update)
          <li class="update-item">{{ $update->judul_update }} - {{ $update->tanggal_update }}</li>
        @endforeach
      </ul>
    @endif
  </div>
  <div class="game-content">
    <img src="/images/{{ $game->gambar }}" alt="{{ $game->judul_game }}" class="game-image">
  </div>

</div>
@endsection
