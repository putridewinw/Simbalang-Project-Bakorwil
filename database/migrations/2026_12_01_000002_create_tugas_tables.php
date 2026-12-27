<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('uraian_tugas', function (Blueprint $t) {
            $t->id(); $t->foreignId('jabatan_id')->constrained('jabatan')->cascadeOnDelete();
            $t->text('uraian'); $t->string('dasar_peraturan')->nullable(); $t->timestamps();
        });
        Schema::create('tugas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pegawai_id')->constrained('pegawai')->cascadeOnDelete();
            $t->foreignId('uraian_tugas_id')->nullable()->constrained('uraian_tugas')->nullOnDelete();
            $t->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $t->text('judul'); $t->text('keterangan')->nullable();
            $t->enum('jenis', ['utama', 'tambahan']);
            $t->enum('frekuensi', ['harian', 'sekali'])->default('sekali');
            $t->enum('prioritas', ['Tinggi', 'Sedang', 'Rendah'])->default('Sedang');
            $t->date('tanggal_target'); $t->date('tenggat');
            $t->unsignedTinyInteger('progres')->default(0);
            $t->timestamp('selesai_pada')->nullable();
            $t->timestamps();
            $t->index(['pegawai_id', 'tenggat']);
        });
        Schema::create('tugas_unit', function (Blueprint $t) {
            $t->foreignId('tugas_id')->constrained('tugas')->cascadeOnDelete();
            $t->foreignId('unit_id')->constrained('unit_kerja')->cascadeOnDelete();
            $t->primary(['tugas_id', 'unit_id']);
        });
        Schema::create('riwayat_progres', function (Blueprint $t) {
            $t->id(); $t->foreignId('tugas_id')->constrained('tugas')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users');
            $t->unsignedTinyInteger('progres'); $t->string('catatan')->nullable(); $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['riwayat_progres', 'tugas_unit', 'tugas', 'uraian_tugas'] as $x) Schema::dropIfExists($x);
    }
};
