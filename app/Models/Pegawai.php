<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai'; protected $guarded = [];
    public function unit() { return $this->belongsTo(Unit::class, 'unit_id'); }
    public function jabatan() { return $this->belongsTo(Jabatan::class); }
    public function atasan() { return $this->belongsTo(Pegawai::class, 'atasan_id'); }
    public function user() { return $this->hasOne(User::class); }
    public function tugas() { return $this->hasMany(Tugas::class); }

    /** Batas akses data pegawai: sekretaris = semua, kasubag = unitnya, staf = dirinya. */
    public function scopeDapatDilihat($q, User $u)
    {
        $p = $u->pegawai;
        return match ($u->peran) {
            'sekretaris' => $q,
            'kasubag' => $q->where('unit_id', $p->unit_id),
            default => $q->whereKey($p->id),
        };
    }
}
