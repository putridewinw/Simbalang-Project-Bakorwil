@extends('layouts.app')@section('judul',$judul)@section('isi')
<form class="filter card" method="GET">
  <div><label>Cari pekerjaan / pegawai</label><input name="q" value="{{ request('q') }}"></div>
  @unless($urut)<div><label>Status</label><select name="status"><option value="">Semua</option>@foreach(['Belum','Berjalan','Selesai','Terlambat'] as $s)<option {{ request('status')===$s?'selected':'' }}>{{ $s }}</option>@endforeach</select></div>@endunless
  <button class="btn">Terapkan</button>
</form>
@if($pegawaiForm->isNotEmpty() && !$urut)
<details class="card" style="margin-bottom:16px"><summary>+ Tambah pekerjaan / tugas tambahan</summary>
<form method="POST" action="{{ route('tugas.store') }}" class="fm">@csrf
  <div class="w"><label>Judul pekerjaan</label><input name="judul" required maxlength="255"></div>
  <div><label>Pegawai</label><select name="pegawai_id" required>@foreach($pegawaiForm as $p)<option value="{{ $p->id }}">{{ $p->nama }}</option>@endforeach</select></div>
  <div><label>Jenis</label><select name="jenis"><option value="utama">Utama</option><option value="tambahan">Tambahan</option></select></div>
  <div><label>Prioritas</label><select name="prioritas"><option>Tinggi</option><option selected>Sedang</option><option>Rendah</option></select></div>
  <div><label>Tenggat</label><input type="date" name="tenggat" min="{{ today()->toDateString() }}" required></div>
  <div class="w"><label>Unit kolaborasi (opsional, tekan Ctrl untuk memilih lebih dari satu)</label><select name="unit_kolaborasi[]" multiple>@foreach($units as $un)<option value="{{ $un->id }}">{{ $un->nama }}</option>@endforeach</select></div>
  <div class="w"><button class="btn">Simpan</button></div></form></details>
@endif
<div class="card"><div class="tw"><table>
<tr><th>Pegawai</th><th>Unit</th><th>Pekerjaan</th><th>Jenis</th><th>Prioritas</th><th>Tenggat</th><th>Progres</th><th>Status</th></tr>
@forelse($tugas as $t)<tr>
  <td>{{ \Illuminate\Support\Str::before($t->pegawai->nama,',') }}</td><td>{{ $t->pegawai->unit->nama }}</td>
  <td>{{ $t->judul }}@if($t->unitKolaborasi->isNotEmpty())<small>Kolaborasi: {{ $t->unitKolaborasi->pluck('nama')->join(', ') }}</small>@endif</td>
  <td>{{ ucfirst($t->jenis) }}</td><td><span class="pill {{ $t->prioritas }}">{{ $t->prioritas }}</span></td><td>{{ $t->tenggat->translatedFormat('d M Y') }}</td>
  <td style="min-width:150px"><div class="bar"><i style="width:{{ $t->progres }}%"></i></div>
    @if($t->bolehDiubah(auth()->user()))<form method="POST" action="{{ route('tugas.progres',$t) }}" class="inl" style="margin-top:6px">@csrf @method('PATCH')<input type="number" name="progres" min="0" max="100" value="{{ $t->progres }}"><button class="btn o">Simpan</button></form>@else<small>{{ $t->progres }}%</small>@endif</td>
  <td><span class="pill {{ $t->status_tampil }}">{{ $t->status_tampil }}</span></td></tr>
@empty<tr><td colspan="8" class="mu">Tidak ada data.</td></tr>@endforelse</table></div></div>
@endsection
