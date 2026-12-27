<?php
namespace App\Services;
use App\Models\{Pegawai, RekapBulanan, Tugas};
use Carbon\Carbon;

class RekapService
{
    /** Hitung dan simpan rekap satu pegawai untuk satu bulan (berdasarkan tenggat tugas). */
    public static function hitung(Pegawai $p, int $bulan, int $tahun): RekapBulanan
    {
        $awal = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $t = Tugas::where('pegawai_id', $p->id)->whereBetween('tenggat', [$awal, $awal->copy()->endOfMonth()])->get();
        $terlambat = $t->filter(fn($x) => $x->progres >= 100
            ? $x->selesai_pada && $x->selesai_pada->gt($x->tenggat->copy()->endOfDay())
            : $x->tenggat->lt(today()))->count();
        $selesai = $t->where('progres', '>=', 100)->count();
        $skor = Tugas::where('pegawai_id', $p->id)->where('progres', '<', 100)->get()->sum(fn($x) => $x->bobot);
        return RekapBulanan::updateOrCreate(
            ['pegawai_id' => $p->id, 'bulan' => $bulan, 'tahun' => $tahun],
            ['total' => $t->count(), 'selesai' => $selesai, 'terlambat' => $terlambat,
             'persen' => $t->count() ? (int) round($selesai / $t->count() * 100) : 0, 'skor_beban' => $skor]);
    }

    public static function beban($pegawai, $tugas)
    {
        return $pegawai->map(function ($p) use ($tugas) {
            $semua = $tugas->where('pegawai_id', $p->id); $aktif = $semua->where('progres', '<', 100);
            $s = $aktif->sum(fn($t) => $t->bobot);
            return ['p' => $p, 'utama' => $semua->where('jenis', 'utama')->count(), 'tambahan' => $semua->where('jenis', 'tambahan')->count(),
                    'aktif' => $aktif->count(), 'skor' => $s, 'level' => $s >= 8 ? 'Berat' : ($s >= 5 ? 'Sedang' : 'Ringan')];
        });
    }
}
