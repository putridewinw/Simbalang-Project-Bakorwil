<?php
namespace App\Http\Controllers;
use App\Models\{Pegawai, Tugas, Unit};
use App\Services\RekapService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index(Request $r)
    {
        $u = $r->user();
        $bulan = (int) $r->input('bulan', now()->month); $tahun = (int) $r->input('tahun', now()->year);
        abort_unless($bulan >= 1 && $bulan <= 12 && $tahun >= 2020 && $tahun <= 2100, 404);
        // Pembatasan akses dilakukan di query backend melalui scope dapatDilihat.
        $pg = Pegawai::dapatDilihat($u)->with('unit');
        if ($u->peran === 'sekretaris' && $r->filled('unit_id')) $pg->where('unit_id', $r->unit_id);
        if ($r->filled('q')) $pg->where('nama', 'like', '%' . $r->q . '%');
        $rows = $pg->orderBy('unit_id')->orderBy('nama')->get()
            ->map(fn($p) => RekapService::hitung($p, $bulan, $tahun)->setRelation('pegawai', $p));

        if ($r->input('unduh') === 'csv') {
            return response()->streamDownload(function () use ($rows) {
                $o = fopen('php://output', 'w');
                fputcsv($o, ['Pegawai', 'Unit', 'Total', 'Selesai', 'Terlambat', 'Persen', 'Skor Beban']);
                foreach ($rows as $x) fputcsv($o, [$x->pegawai->nama, $x->pegawai->unit->nama, $x->total, $x->selesai, $x->terlambat, $x->persen . '%', $x->skor_beban]);
                fclose($o);
            }, "rekap-$tahun-$bulan.csv");
        }
        $ids = Pegawai::dapatDilihat($u)->pluck('id');
        $tren = collect(range(5, 0))->map(function ($i) use ($ids, $bulan, $tahun) {
            $d = Carbon::create($tahun, $bulan, 1)->subMonths($i);
            $t = Tugas::whereIn('pegawai_id', $ids)->whereBetween('tenggat', [$d->copy()->startOfMonth(), $d->copy()->endOfMonth()])->get();
            return ['label' => $d->translatedFormat('M Y'), 'persen' => $t->count() ? round($t->where('progres', '>=', 100)->count() / $t->count() * 100) : 0];
        });
        return view('rekap.index', ['rows' => $rows, 'tren' => $tren, 'bulan' => $bulan, 'tahun' => $tahun,
            'units' => $u->peran === 'sekretaris' ? Unit::where('kode', '!=', 'SEK')->get() : collect(),
            'total' => ['total' => $rows->sum('total'), 'selesai' => $rows->sum('selesai'), 'terlambat' => $rows->sum('terlambat')]]);
    }
}
