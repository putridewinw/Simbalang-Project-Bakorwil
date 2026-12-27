<?php
namespace App\Http\Controllers;
use App\Models\{Pegawai, Tugas};
use App\Services\RekapService;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index(Request $r)
    {
        $pegawai = Pegawai::dapatDilihat($r->user())->with(['unit', 'jabatan.uraian', 'tugas' => fn($q) => $q->where('jenis', 'tambahan')])
            ->orderBy('unit_id')->orderBy('nama')->get();
        return view('pegawai.index', compact('pegawai'));
    }

    public function beban(Request $r)
    {
        $u = $r->user();
        $pegawai = Pegawai::dapatDilihat($u)->with('unit', 'jabatan')->orderBy('unit_id')->orderBy('nama')->get();
        $beban = RekapService::beban($pegawai, Tugas::whereIn('pegawai_id', $pegawai->pluck('id'))->get());
        return view('pegawai.beban', compact('beban'));
    }
}
