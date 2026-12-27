<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rekap_bulanan', function (Blueprint $t) {
            $t->id(); $t->foreignId('pegawai_id')->constrained('pegawai')->cascadeOnDelete();
            $t->unsignedTinyInteger('bulan'); $t->unsignedSmallInteger('tahun');
            $t->unsignedSmallInteger('total')->default(0); $t->unsignedSmallInteger('selesai')->default(0);
            $t->unsignedSmallInteger('terlambat')->default(0); $t->unsignedTinyInteger('persen')->default(0);
            $t->unsignedSmallInteger('skor_beban')->default(0); $t->timestamps();
            $t->unique(['pegawai_id', 'tahun', 'bulan']);
        });
    }
    public function down(): void { Schema::dropIfExists('rekap_bulanan'); }
};
