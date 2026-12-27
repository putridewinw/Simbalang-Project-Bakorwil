<?php
namespace App\Http\Controllers;
use App\Models\{Pegawai, RiwayatProgres, Unit};
use App\Models\Tugas;
use App\Services\RekapService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $r)
    {
        $u = $r->user();
        $tugas = Tugas::dapatDilihat($u)->with('pegawai.unit', 'unitKolaborasi')->get();
        $pegawai = Pegawai::dapatDilihat($u)->with('unit', 'jabatan')->orderBy('nama')->get();
        $hitung = fn($s) => $tugas->filter(fn($t) => $t->status_tampil === $s)->count();
        $stat = ['Total' => $tugas->count(), 'Selesai' => $hitung('Selesai'), 'Berjalan' => $hitung('Berjalan'),
                 'Belum' => $hitung('Belum'), 'Terlambat' => $hitung('Terlambat')];
        $beban = RekapService::beban($pegawai, $tugas);
        $perUnit = $u->peran !== 'sekretaris' ? collect() :
            Unit::withCount('pegawai')->where('kode', '!=', 'SEK')->get()->map(function ($un) use ($tugas, $beban) {
                $t = $tugas->filter(fn($x) => $x->pegawai->unit_id === $un->id);
                return ['unit' => $un, 'jumlah' => $un->pegawai_count, 'tugas' => $t->count(),
                        'selesai' => $t->where('progres', '>=', 100)->count(),
                        'rata' => round($beban->filter(fn($b) => $b['p']->unit_id === $un->id)->avg('skor'), 1)];
            });
        return view('dashboard.' . $u->peran, [
            'stat' => $stat, 'persen' => $stat['Total'] ? round($stat['Selesai'] / $stat['Total'] * 100) : 0,
            'prioritas' => $tugas->where('progres', '<', 100)->sortBy([['prioritas_urut', 'asc'], ['tenggat', 'asc']])->take(5),
            'beban' => $beban, 'perUnit' => $perUnit, 'tugas' => $tugas,
            'kolaborasi' => $tugas->filter(fn($t) => $t->unitKolaborasi->isNotEmpty()),
            'riwayat' => RiwayatProgres::whereIn('tugas_id', $tugas->pluck('id'))->with('tugas')->latest()->take(6)->get(),
        ]);
    }
}
