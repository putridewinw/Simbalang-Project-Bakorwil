@extends('layouts.app')@section('judul','Dashboard Staf')@section('isi')
@php $p = auth()->user()->pegawai; @endphp
@include('dashboard._hero')
<div class="grid g2">
  <div class="card"><h3>Identitas Pegawai</h3>
    <div class="row"><span>Nama</span><b>{{ $p->nama }}</b></div><div class="row"><span>NIP</span><b>{{ $p->nip }}</b></div>
    <div class="row"><span>Jabatan</span><b>{{ $p->jabatan->nama }}</b></div><div class="row"><span>Unit Kerja</span><b>{{ $p->unit->nama }}</b></div></div>
  @include('dashboard._donut')
</div>
<div class="grid g2">
  @foreach(['utama'=>'Target Kerja Harian / Tugas Utama','tambahan'=>'Tugas Tambahan'] as $j=>$jd)
  <div class="card"><h3>{{ $jd }}</h3>
    @forelse($tugas->where('jenis',$j) as $t)<div class="row"><span>{{ \Illuminate\Support\Str::limit($t->judul,80) }}<small>Tenggat {{ $t->tenggat->translatedFormat('d M Y') }}</small></span><span class="pill {{ $t->status_tampil }}">{{ $t->status_tampil }}</span></div>
    @empty<p class="mu">Belum ada.</p>@endforelse</div>
  @endforeach
</div>
<div class="grid g2">@include('dashboard._prioritas')
  <div class="card"><h3>Riwayat Pekerjaan</h3>
    @forelse($riwayat as $h)<div class="row"><span>{{ \Illuminate\Support\Str::limit($h->tugas->judul,60) }}<small>{{ $h->created_at->translatedFormat('d M Y H:i') }} {{ $h->catatan }}</small></span><b>{{ $h->progres }}%</b></div>
    @empty<p class="mu">Belum ada riwayat progres.</p>@endforelse</div></div>
@endsection
