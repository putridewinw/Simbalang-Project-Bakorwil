@extends('layouts.app')@section('judul','Beban Kerja Pegawai')@section('isi')
<div class="card"><div class="tw"><table><tr><th>Pegawai</th><th>Jabatan</th><th>Unit</th><th>Tugas utama</th><th>Tugas tambahan</th><th>Aktif</th><th>Beban</th></tr>
@foreach($beban as $b)<tr><td>{{ \Illuminate\Support\Str::before($b['p']->nama,',') }}</td><td>{{ $b['p']->jabatan->nama }}</td><td>{{ $b['p']->unit->nama }}</td><td>{{ $b['utama'] }}</td><td>{{ $b['tambahan'] }}</td><td>{{ $b['aktif'] }}</td>
<td style="min-width:160px;display:flex;gap:8px;align-items:center"><div class="bar"><i style="width:{{ min($b['skor']*5,100) }}%"></i></div><span class="pill {{ $b['level'] }}">{{ $b['level'] }}</span></td></tr>@endforeach</table></div></div>
@endsection
