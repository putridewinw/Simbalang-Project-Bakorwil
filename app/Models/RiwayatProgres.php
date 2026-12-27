<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class RiwayatProgres extends Model
{
    protected $table = 'riwayat_progres'; protected $guarded = [];
    public function tugas() { return $this->belongsTo(Tugas::class); }
    public function user() { return $this->belongsTo(User::class); }
}
