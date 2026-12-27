<div class="card"><h3>Beban Kerja Pegawai</h3>
@foreach($beban as $b)<div class="row"><span style="width:38%">{{ \Illuminate\Support\Str::before($b['p']->nama,',') }}</span><div class="bar"><i style="width:{{ min($b['skor']*5,100) }}%"></i></div><span class="pill {{ $b['level'] }}">{{ $b['level'] }}</span></div>@endforeach</div>
