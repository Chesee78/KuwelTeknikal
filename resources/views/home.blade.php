@extends('layouts.app')

@section('content')
<div class="container">

  @php
    $newsImages = ['kcd2-img.png', 'kcd2.jpg', 'Kuwel.png'];
    $gameImages = ['cp2077.jpg', 'kcd2.jpg', 'p5r.jpg', 'ex33.jpg'];
  @endphp

  <div class="section">
    <h2 class="page-title">Berita Terbaru</h2>
    <div class="scroll-x">
      @for($i=0;$i<3;$i++)
      <div class="home-card">
        <img src="{{ asset('images/Kuwel.png') }}">
        <div class="home-card-body">
          <div class="title">Berita {{ $i+1 }}</div>
          <div class="subtitle">Info Game</div>
        </div>
      </div>
      @endfor
    </div>
  </div>

  <div class="section">
    <h2 class="page-title">Game Populer</h2>
    <div class="scroll-x">
      @for($i=0;$i<4;$i++)
      <div class="game-card">
        <img src="{{ asset('images/'.$gameImages[$i]) }}">
        <div class="card-body">
          <div class="title">Game {{ $i+1 }}</div>
          <div class="subtitle">Adventure</div>
        </div>
      </div>
      @endfor
    </div>
  </div>

</div>
@endsection