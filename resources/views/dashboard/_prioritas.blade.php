<div class="card"><h3>Prioritas Utama</h3>
@forelse($prioritas as $t)<div class="row"><span>{{ \Illuminate\Support\Str::limit($t->judul,70) }}<small>{{ \Illuminate\Support\Str::before($t->pegawai->nama,',') }} · {{ $t->tenggat->translatedFormat('d M Y') }}</small></span><span class="pill {{ $t->prioritas }}">{{ $t->prioritas }}</span></div>
@empty<p class="mu">Belum ada pekerjaan aktif.</p>@endforelse</div>
