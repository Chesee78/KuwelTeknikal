@extends('layouts.app')

@section('content')
<div class="container">
  <h2 class="page-title">Genre Game</h2>

  @php
    $genreImages = ['unc3.jpg', 'kcd2-img.png', 'p5r.jpg', 'eldenring.jpg', 'theforest.jpg'];
    $genres = [
      ['id'=>1,'name'=>'Action','desc'=>'Fast Paced','img'=>$genreImages[0]],
      ['id'=>2,'name'=>'RPG','desc'=>'Role Playing','img'=>$genreImages[1]],
      ['id'=>3,'name'=>'Turn Base','desc'=>'Strategy','img'=>$genreImages[2]],
      ['id'=>4,'name'=>'Souls Like','desc'=>'Hardcore','img'=>$genreImages[3]],
      ['id'=>5,'name'=>'Horror','desc'=>'Scary','img'=>$genreImages[4]],
    ];
  @endphp

  <div class="scroll-x">
    @foreach($genres as $genre)
      <a href="/genre/{{ $genre['id'] }}" class="card-link">
        <div class="genre-card">
          <img src="{{ asset('images/'.$genre['img']) }}" alt="{{ $genre['name'] }}">
          <div class="card-body">
            <div class="title">{{ $genre['name'] }}</div>
            <div class="subtitle">{{ $genre['desc'] }}</div>
          </div>
        </div>
      </a>
    @endforeach
  </div>
</div>
@endsection