<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = 'unit_kerja'; protected $guarded = [];
    public function pegawai() { return $this->hasMany(Pegawai::class, 'unit_id'); }
}
