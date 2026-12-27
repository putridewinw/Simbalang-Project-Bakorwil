@extends('layouts.app')@section('judul','Rekap Bulanan')@section('isi')
<form class="filter card noprint" method="GET">
  <div><label>Bulan</label><select name="bulan">@for($m=1;$m<=12;$m++)<option value="{{ $m }}" {{ $m==$bulan?'selected':'' }}>{{ \Carbon\Carbon::create(null,$m,1)->translatedFormat('F') }}</option>@endfor</select></div>
  <div><label>Tahun</label><input type="number" name="tahun" value="{{ $tahun }}" min="2020" max="2100"></div>
  @if($units->isNotEmpty())<div><label>Unit</label><select name="unit_id"><option value="">Semua unit</option>@foreach($units as $un)<option value="{{ $un->id }}" {{ request('unit_id')==$un->id?'selected':'' }}>{{ $un->nama }}</option>@endforeach</select></div>@endif
  @if(auth()->user()->peran!=='staf')<div><label>Cari pegawai</label><input name="q" value="{{ request('q') }}"></div>@endif
  <button class="btn">Terapkan</button>
  <a class="btn o" href="{{ request()->fullUrlWithQuery(['unduh'=>'csv']) }}">Unduh CSV</a>
  <button type="button" class="btn o" onclick="window.print()">Cetak</button>
</form>
<div class="grid g4">
  <x-stat label="Total Pekerjaan" :value="$total['total']" icon="target"/>
  <x-stat label="Selesai" :value="$total['selesai']" color="#24A77A" icon="check-circle"/>
  <x-stat label="Terlambat" :value="$total['terlambat']" color="#E94B4B" icon="alert-triangle"/>
  <x-stat label="Penyelesaian" :value="($total['total']?round($total['selesai']/$total['total']*100):0).'%'" color="#1675D1" icon="trending-up"/>
</div>
<div class="card" style="margin-bottom:16px"><h3>Tren Penyelesaian 6 Bulan</h3><div class="cols">@foreach($tren as $t)<div><b>{{ $t['persen'] }}%</b><i style="height:{{ $t['persen'] }}%"></i>{{ $t['label'] }}</div>@endforeach</div></div>
<div class="card"><h3>Rekap {{ \Carbon\Carbon::create($tahun,$bulan,1)->translatedFormat('F Y') }}</h3><div class="tw"><table>
<tr><th>Pegawai</th><th>Unit</th><th>Total</th><th>Selesai</th><th>Terlambat</th><th>Penyelesaian</th><th>Skor beban</th></tr>
@forelse($rows as $x)<tr><td>{{ $x->pegawai->nama }}</td><td>{{ $x->pegawai->unit->nama }}</td><td>{{ $x->total }}</td><td>{{ $x->selesai }}</td><td>{{ $x->terlambat }}</td>
<td style="min-width:140px;display:flex;gap:8px;align-items:center"><div class="bar"><i style="width:{{ $x->persen }}%;background:var(--gr)"></i></div>{{ $x->persen }}%</td><td>{{ $x->skor_beban }}</td></tr>
@empty<tr><td colspan="7" class="mu">Tidak ada data.</td></tr>@endforelse</table></div></div>
@endsection
