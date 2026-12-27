@extends('layouts.app')@section('judul','Data Pegawai')@section('isi')
<div class="card"><div class="tw"><table><tr><th>Nama / NIP</th><th>Jabatan</th><th>Unit</th><th>Uraian tugas</th><th>Tugas tambahan</th></tr>
@foreach($pegawai as $p)<tr><td>{{ $p->nama }}<small>{{ $p->nip }} · {{ $p->status_asn }}</small></td><td>{{ $p->jabatan->nama }}</td><td>{{ $p->unit->nama }}</td>
<td>@forelse($p->jabatan->uraian as $u){{ $u->uraian }}<br>@empty<span class="mu">Belum diisi</span>@endforelse</td>
<td>@forelse($p->tugas as $t)• {{ \Illuminate\Support\Str::limit($t->judul,70) }}<br>@empty<span class="mu">-</span>@endforelse</td></tr>@endforeach</table></div></div>
@endsection
