<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class RekapBulanan extends Model
{
    protected $table = 'rekap_bulanan'; protected $guarded = [];
    public function pegawai() { return $this->belongsTo(Pegawai::class); }
}
