@extends('layouts.app')@section('judul','Dashboard Sekretaris')@section('isi')
@include('dashboard._hero')
<div class="grid g2">@include('dashboard._donut')@include('dashboard._prioritas')</div>
<div class="grid g2">
  <div class="card"><h3>Perbandingan Beban Antar Unit</h3><div class="tw">
  <table><tr><th>Unit</th><th>Pegawai</th><th>Tugas</th><th>Selesai</th><th>Rata-rata beban</th></tr>
  @foreach($perUnit as $x)<tr><td>{{ $x['unit']->nama }}</td><td>{{ $x['jumlah'] }}</td><td>{{ $x['tugas'] }}</td><td>{{ $x['selesai'] }}</td><td>{{ $x['rata'] }}</td></tr>@endforeach</table></div></div>
  @include('dashboard._kolaborasi')
</div>
@include('dashboard._beban')
@endsection
