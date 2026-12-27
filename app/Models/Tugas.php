<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas'; protected $guarded = [];
    protected $casts = ['tanggal_target' => 'date', 'tenggat' => 'date', 'selesai_pada' => 'datetime'];
    public function pegawai() { return $this->belongsTo(Pegawai::class); }
    public function unitKolaborasi() { return $this->belongsToMany(Unit::class, 'tugas_unit', 'tugas_id', 'unit_id'); }
    public function riwayat() { return $this->hasMany(RiwayatProgres::class, 'tugas_id'); }

    public function getStatusTampilAttribute(): string
    {
        if ($this->progres >= 100) return 'Selesai';
        if ($this->tenggat->lt(today())) return 'Terlambat';
        return $this->progres > 0 ? 'Berjalan' : 'Belum';
    }
    public function getBobotAttribute(): int { return ['Tinggi' => 3, 'Sedang' => 2, 'Rendah' => 1][$this->prioritas] ?? 1; }
    public function getPrioritasUrutAttribute(): int { return ['Tinggi' => 0, 'Sedang' => 1, 'Rendah' => 2][$this->prioritas] ?? 1; }

    public function scopeDapatDilihat($q, User $u)
    {
        $p = $u->pegawai;
        if ($u->peran === 'sekretaris') return $q;
        if ($u->peran === 'kasubag') {
            return $q->where(fn($w) => $w->whereHas('pegawai', fn($x) => $x->where('unit_id', $p->unit_id))
                ->orWhereHas('unitKolaborasi', fn($x) => $x->where('unit_kerja.id', $p->unit_id)));
        }
        return $q->where('pegawai_id', $p->id);
    }
    public function bolehDiubah(User $u): bool
    {
        return match ($u->peran) {
            'sekretaris' => true,
            'kasubag' => $this->pegawai->unit_id === $u->pegawai->unit_id,
            default => $this->pegawai_id === $u->pegawai_id,
        };
    }
}
