@extends('layouts.app')

@section('content')
<div class="container">
  <h2 class="page-title">List Game</h2>
  <h3 class="trending-title">Trending</h3>

  @php
    $gameImages = [
      'kcd2-img.png',
      'eldenring.jpg',
      'ex33.jpg',
      'ds3.jpg',
      're4r.jpg',
      'theforest.jpg',
      'p5r.jpg',
      'unc3.jpg',
      'rdr2.jpg',
      'cp2077.jpg'
    ];

    $games = [
      ['id'=>1,'title'=>'Kingdom Come','genre'=>'RPG','img'=>$gameImages[0]],
      ['id'=>2,'title'=>'Eldenring','genre'=>'Souls Like','img'=>$gameImages[1]],
      ['id'=>3,'title'=>'Clair Obscur: Expedition 33','genre'=>'Turn Base','img'=>$gameImages[2]],
      ['id'=>4,'title'=>'Dark Souls 3','genre'=>'Souls Like','img'=>$gameImages[3]],
      ['id'=>5,'title'=>'Resident Evil 4 Remake','genre'=>'Action','img'=>$gameImages[4]],
      ['id'=>6,'title'=>'The Forest','genre'=>'Horror','img'=>$gameImages[5]],
      ['id'=>7,'title'=>'Persona 5 Royal','genre'=>'Turn Base','img'=>$gameImages[6]],
      ['id'=>8,'title'=>'Uncharted 3','genre'=>'Action','img'=>$gameImages[7]],
      ['id'=>9,'title'=>'Red Dead Redemption 2','genre'=>'RPG','img'=>$gameImages[8]],
      ['id'=>10,'title'=>'Cyberpunk 2077','genre'=>'RPG','img'=>$gameImages[9]],
    ];
  @endphp

  <div class="scroll-y">
    @foreach($games as $game)
      <a href="/game/{{ $game['id'] }}" class="card-link">
        <div class="game-card">
          <img src="{{ asset('images/'.$game['img']) }}" alt="{{ $game['title'] }}">
          <div class="card-body">
            <div class="title">{{ $game['title'] }}</div>
            <div class="subtitle">{{ $game['genre'] }}</div>
          </div>
        </div>
      </a>
    @endforeach
  </div>
</div>
@endsection