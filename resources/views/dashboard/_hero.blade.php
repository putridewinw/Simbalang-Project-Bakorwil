<div class="hero"><div>
  <span class="tag">{{ auth()->user()->peran === 'kasubag' ? 'Kepala Sub Bagian' : ucfirst(auth()->user()->peran) }} · {{ auth()->user()->pegawai->unit->nama }}</span>
  <h2>Halo, {{ \Illuminate\Support\Str::before(auth()->user()->pegawai->nama, ',') }}</h2>
  <p>Pantau target kerja harian, beban kerja, dan prioritas penyelesaian tugas secara real time.</p></div>
  <img src="{{ asset('images/karakter.png') }}" alt=""></div>
<div class="grid g5">
  <x-stat label="Total Target" :value="$stat['Total']" icon="target"/>
  <x-stat label="Selesai" :value="$stat['Selesai']" color="#24A77A" icon="check-circle"/>
  <x-stat label="Berjalan" :value="$stat['Berjalan']" color="#1675D1" icon="activity"/>
  <x-stat label="Belum Dikerjakan" :value="$stat['Belum']" color="#64748B" icon="clock"/>
  <x-stat label="Terlambat" :value="$stat['Terlambat']" color="#E94B4B" icon="alert-triangle"/>
</div>
