<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('judul') – SIMBALANG</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/simbalang.css') }}">
<script src="https://cdn.jsdelivr.net/npm/feather-icons@4.29.2/dist/feather.min.js" defer></script></head>
@php
  $u = auth()->user(); $nama = \Illuminate\Support\Str::before($u->pegawai->nama, ',');
  $menu = [['dashboard','Dashboard','grid',['sekretaris','kasubag','staf']],['tugas.index','Monitoring Pekerjaan','list',['sekretaris','kasubag','staf']],
    ['pegawai.beban','Beban Kerja','sliders',['sekretaris','kasubag']],['tugas.prioritas','Prioritas','flag',['sekretaris','kasubag','staf']],
    ['rekap.index','Rekap Bulanan','bar-chart-2',['sekretaris','kasubag','staf']],['pegawai.index','Data Pegawai','users',['sekretaris','kasubag']]];
@endphp
<body class="app">
<aside class="side" id="side">
  <div class="brand"><img src="{{ asset('images/logo-simbalang.png') }}" alt="SIMBALANG"></div>
  @foreach($menu as [$rute,$label,$ikon,$boleh])
    @if(in_array($u->peran,$boleh))<a href="{{ route($rute) }}" class="{{ request()->routeIs($rute) ? 'on' : '' }}"><i data-feather="{{ $ikon }}"></i>{{ $label }}</a>@endif
  @endforeach
  <div class="gb"><img src="{{ asset('images/logo-bakorwil.png') }}" alt="Bakorwil"><img src="{{ asset('images/logo-gbn.png') }}" alt="GBN"></div>
</aside>
<div class="main">
  <div class="top">
    <div style="display:flex;gap:12px;align-items:center"><button class="burger" onclick="document.getElementById('side').classList.toggle('buka')">☰</button><h1>@yield('judul')</h1></div>
    <div class="user"><div class="av">{{ $nama[0] }}</div><div><b>{{ $nama }}</b><small>{{ $u->peran === 'kasubag' ? 'Kepala Sub Bagian' : ucfirst($u->peran) }} · {{ $u->pegawai->unit->nama }}</small></div>
      <form method="POST" action="{{ route('logout') }}">@csrf<button>Keluar</button></form></div>
  </div>
  @if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="err" style="margin-bottom:14px">{{ $errors->first() }}</div>@endif
  @yield('isi')
</div>
<script>document.addEventListener('DOMContentLoaded',()=>window.feather&&feather.replace());window.addEventListener('load',()=>window.feather&&feather.replace());</script>
</body></html>
