@extends('layouts.app')@section('judul','Dashboard Kepala Sub Bagian')@section('isi')
@include('dashboard._hero')
<div class="grid g2">@include('dashboard._donut')@include('dashboard._prioritas')</div>
<div class="grid g2">@include('dashboard._beban')@include('dashboard._kolaborasi')</div>
@endsection
