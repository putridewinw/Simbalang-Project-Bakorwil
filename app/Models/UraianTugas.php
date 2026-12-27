<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class UraianTugas extends Model
{
    protected $table = 'uraian_tugas'; protected $guarded = [];
    public function jabatan() { return $this->belongsTo(Jabatan::class); }
}
