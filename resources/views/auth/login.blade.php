<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk – SIMBALANG</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/simbalang.css') }}"></head>
<body class="login">
<div class="kiri"><h2>Bersama Mengawal Kinerja, Untuk Jawa Timur Lebih Maju</h2><img src="{{ asset('images/karakter.png') }}" alt="Karakter SIMBALANG"></div>
<form class="kanan" method="POST" action="{{ route('login.proses') }}" novalidate>
  @csrf
  <img class="lo" src="{{ asset('images/logo-simbalang.png') }}" alt="SIMBALANG">
  <h1>Selamat Datang di SIMBALANG</h1>
  <p class="mu" style="margin:0 0 8px">Sistem Informasi Monitoring Kinerja Pegawai Sekretariat Bakorwil III Malang</p>
  @if($errors->any())<div class="err">{{ $errors->first() }}</div>@endif
  <label for="login">Username atau email</label>
  <input id="login" name="login" value="{{ old('login') }}" autocomplete="username" autofocus required>
  <label for="password">Kata sandi</label>
  <div class="pw"><input id="password" type="password" name="password" autocomplete="current-password" required><button type="button" id="tglPw">Tampilkan</button></div>
  <div class="opsi"><label><input type="checkbox" name="ingat" value="1"> Ingat saya</label><a href="#" id="lupa">Lupa kata sandi?</a></div>
  <p id="lupaInfo" class="mu" hidden>Reset kata sandi dilakukan oleh Sekretaris/admin sistem. Silakan hubungi mereka.</p>
  <button class="btn" type="submit">Masuk →</button>
  <div class="logos"><img src="{{ asset('images/logo-bakorwil.png') }}" alt="Bakorwil III Malang"><img src="{{ asset('images/logo-gbn.png') }}" alt="Gerbang Baru Nusantara"></div>
</form>
<script src="{{ asset('js/login.js') }}"></script></body></html>
