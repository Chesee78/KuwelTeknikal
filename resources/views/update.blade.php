@extends('layouts.app')

@section('content')
<div class="container">
  <h2 class="page-title">Update Terbaru</h2>

  <div class="scroll-x">
    @for($i=1;$i<=6;$i++)
    <div class="update-card">
      <img src="https://via.placeholder.com/300x150">
      <div class="card-body">
        <div class="title">Patch v1.{{ $i }}</div>
        <div class="subtitle">Maintenance</div>
      </div>
    </div>
    @endfor
  </div>
</div>
@endsection