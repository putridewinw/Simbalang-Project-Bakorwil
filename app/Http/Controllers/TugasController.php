<?php
namespace App\Http\Controllers;
use App\Models\{Pegawai, Tugas, Unit};
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index(Request $r) { return $this->daftar($r, 'Monitoring Pekerjaan', false); }
    public function prioritas(Request $r) { return $this->daftar($r, 'Prioritas Pekerjaan', true); }

    private function daftar(Request $r, string $judul, bool $urut)
    {
        $u = $r->user();
        $q = Tugas::dapatDilihat($u)->with('pegawai.unit', 'unitKolaborasi');
        if ($s = $r->q) $q->where(fn($w) => $w->where('judul', 'like', "%$s%")->orWhereHas('pegawai', fn($x) => $x->where('nama', 'like', "%$s%")));
        if ($urut) $q->where('progres', '<', 100);
        $tugas = $q->get();
        if ($f = $r->status) $tugas = $tugas->filter(fn($t) => $t->status_tampil === $f);
        $tugas = $urut ? $tugas->sortBy([['prioritas_urut', 'asc'], ['tenggat', 'asc']]) : $tugas->sortBy('tenggat');
        return view('tugas.index', [
            'tugas' => $tugas->values(), 'judul' => $judul, 'urut' => $urut, 'units' => Unit::orderBy('nama')->get(),
            'pegawaiForm' => $u->peran === 'staf' ? collect() : Pegawai::dapatDilihat($u)->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $r)
    {
        $u = $r->user();
        $d = $r->validate([
            'pegawai_id' => 'required|exists:pegawai,id', 'judul' => 'required|string|max:255', 'keterangan' => 'nullable|string|max:1000',
            'jenis' => 'required|in:utama,tambahan', 'prioritas' => 'required|in:Tinggi,Sedang,Rendah',
            'tenggat' => 'required|date|after_or_equal:today', 'unit_kolaborasi' => 'nullable|array', 'unit_kolaborasi.*' => 'exists:unit_kerja,id',
        ]);
        abort_unless(Pegawai::dapatDilihat($u)->whereKey($d['pegawai_id'])->exists(), 403);
        $t = Tugas::create(collect($d)->except('unit_kolaborasi')->all() + ['dibuat_oleh' => $u->id, 'tanggal_target' => today()]);
        $t->unitKolaborasi()->sync($d['unit_kolaborasi'] ?? []);
        return back()->with('ok', 'Pekerjaan berhasil ditambahkan.');
    }

    public function progres(Request $r, Tugas $tugas)
    {
        $u = $r->user();
        abort_unless(Tugas::dapatDilihat($u)->whereKey($tugas->id)->exists() && $tugas->bolehDiubah($u), 403);
        $d = $r->validate(['progres' => 'required|integer|between:0,100', 'catatan' => 'nullable|string|max:255']);
        $tugas->update(['progres' => $d['progres'], 'selesai_pada' => $d['progres'] == 100 ? now() : null]);
        $tugas->riwayat()->create(['user_id' => $u->id, 'progres' => $d['progres'], 'catatan' => $d['catatan'] ?? null]);
        return back()->with('ok', 'Progres diperbarui.');
    }
}
