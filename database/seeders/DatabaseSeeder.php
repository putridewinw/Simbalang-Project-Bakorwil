<?php
namespace Database\Seeders;

use App\Models\{Jabatan, Pegawai, Tugas, Unit, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $unit = [];
        foreach (['SEK' => 'Sekretariat', 'PPA' => 'Sub Bagian Penyusunan Program dan Anggaran',
                  'KEU' => 'Sub Bagian Keuangan', 'UMP' => 'Sub Bagian Umum dan Kepegawaian'] as $k => $n) {
            $unit[$k] = Unit::create(['kode' => $k, 'nama' => $n]);
        }
        $f = fopen(__DIR__ . '/data/pegawai.csv', 'r'); $h = fgetcsv($f); $pass = env('SEED_PASSWORD', 'simbalang123');
        $pakai = []; $sek = null; $kasubag = [];
        while (($r = fgetcsv($f)) !== false) {
            $d = array_combine($h, $r); $j = strtoupper($d['jabatan']);
            $peran = str_starts_with($j, 'SEKRETARIS') ? 'sekretaris' : (str_starts_with($j, 'KEPALA SUB BAGIAN') ? 'kasubag' : 'staf');
            $jab = Jabatan::firstOrCreate(['nama' => mb_convert_case(mb_strtolower($d['jabatan']), MB_CASE_TITLE)]);
            $p = Pegawai::create(['nip' => $d['nip'], 'nama' => $d['nama'], 'golongan' => $d['golongan'] ?: null,
                'status_asn' => $d['status_asn'], 'unit_id' => $unit[$d['unit']]->id, 'jabatan_id' => $jab->id]);
            $kata = array_values(array_filter(preg_split('/[\s,]+/', $d['nama']), fn($x) => !str_contains($x, '.')));
            $u = Str::slug($kata[0] ?? 'user'); $x = $u; $i = 1;
            while (isset($pakai[$x])) $x = $u . ++$i;
            $pakai[$x] = true;
            User::create(['pegawai_id' => $p->id, 'username' => $x, 'email' => $d['email'] ?: null, 'password' => $pass, 'peran' => $peran]);
            if ($peran === 'sekretaris') $sek = $p; elseif ($peran === 'kasubag') $kasubag[$d['unit']] = $p;
            foreach (['tambahan' => 'tugas_tambahan', 'utama' => 'target_harian'] as $jenis => $kol) {
                foreach (array_filter(explode('||', $d[$kol])) as $judul) {
                    Tugas::create(['pegawai_id' => $p->id, 'judul' => $judul, 'jenis' => $jenis,
                        'frekuensi' => $jenis === 'utama' ? 'harian' : 'sekali', 'prioritas' => 'Sedang',
                        'tanggal_target' => '2026-11-01', 'tenggat' => '2026-12-31']);
                }
            }
        }
        foreach (Pegawai::with('user')->get() as $p) {
            $peran = $p->user->peran;
            $p->update(['atasan_id' => $peran === 'sekretaris' ? null : ($peran === 'kasubag' ? $sek?->id : ($kasubag[$p->unit->kode] ?? $sek)?->id)]);
        }
    }
}
