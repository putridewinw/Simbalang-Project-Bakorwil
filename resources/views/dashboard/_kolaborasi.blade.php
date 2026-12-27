<div class="card"><h3>Kolaborasi Antar Unit</h3>
@forelse($kolaborasi as $t)<div class="row"><span>{{ \Illuminate\Support\Str::limit($t->judul,60) }}<small>{{ $t->pegawai->unit->nama }} ⇄ {{ $t->unitKolaborasi->pluck('nama')->join(', ') }}</small></span><b>{{ $t->progres }}%</b></div>
@empty<p class="mu">Belum ada pekerjaan kolaborasi.</p>@endforelse</div>
