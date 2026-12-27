<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('unit_kerja', function (Blueprint $t) {
            $t->id(); $t->string('kode', 5)->unique(); $t->string('nama'); $t->timestamps();
        });
        Schema::create('jabatan', function (Blueprint $t) {
            $t->id(); $t->string('nama')->unique(); $t->string('kelas_jabatan', 10)->nullable(); $t->timestamps();
        });
        Schema::create('pegawai', function (Blueprint $t) {
            $t->id(); $t->string('nip', 25)->unique(); $t->string('nama');
            $t->string('golongan', 40)->nullable(); $t->enum('status_asn', ['PNS', 'PPPK']);
            $t->foreignId('unit_id')->constrained('unit_kerja');
            $t->foreignId('jabatan_id')->constrained('jabatan');
            $t->foreignId('atasan_id')->nullable()->constrained('pegawai')->nullOnDelete();
            $t->timestamps();
        });
        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->foreignId('pegawai_id')->unique()->constrained('pegawai')->cascadeOnDelete();
            $t->string('username')->unique(); $t->string('email')->nullable()->unique();
            $t->string('password'); $t->enum('peran', ['sekretaris', 'kasubag', 'staf']);
            $t->rememberToken(); $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['users', 'pegawai', 'jabatan', 'unit_kerja'] as $x) Schema::dropIfExists($x);
    }
};
