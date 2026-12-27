# ERD dan Struktur Database SIMBALANG

Sesuai migration di `database/migrations`. Seluruh tabel dinormalisasi: status "terlambat" dan beban kerja **tidak disimpan di tabel tugas** karena dihitung dari `progres`, `tenggat`, dan `prioritas`, sehingga tidak ada data ganda.

```mermaid
erDiagram
  UNIT_KERJA ||--o{ PEGAWAI : memiliki
  JABATAN ||--o{ PEGAWAI : dijabat
  JABATAN ||--o{ URAIAN_TUGAS : memiliki
  PEGAWAI ||--o| USERS : punya_akun
  PEGAWAI |o--o{ PEGAWAI : atasan_dari
  PEGAWAI ||--o{ TUGAS : penanggung_jawab
  URAIAN_TUGAS |o--o{ TUGAS : acuan
  USERS |o--o{ TUGAS : membuat
  TUGAS ||--o{ RIWAYAT_PROGRES : dicatat
  USERS ||--o{ RIWAYAT_PROGRES : mencatat
  TUGAS ||--o{ TUGAS_UNIT : kolaborasi
  UNIT_KERJA ||--o{ TUGAS_UNIT : terlibat
  PEGAWAI ||--o{ REKAP_BULANAN : direkap
  UNIT_KERJA { bigint id PK
    string kode UK
    string nama }
  JABATAN { bigint id PK
    string nama UK
    string kelas_jabatan }
  PEGAWAI { bigint id PK
    string nip UK
    string nama
    string golongan
    enum status_asn
    bigint unit_id FK
    bigint jabatan_id FK
    bigint atasan_id FK }
  USERS { bigint id PK
    bigint pegawai_id FK
    string username UK
    string email UK
    string password
    enum peran
    string remember_token }
  URAIAN_TUGAS { bigint id PK
    bigint jabatan_id FK
    text uraian
    string dasar_peraturan }
  TUGAS { bigint id PK
    bigint pegawai_id FK
    bigint uraian_tugas_id FK
    bigint dibuat_oleh FK
    text judul
    text keterangan
    enum jenis
    enum frekuensi
    enum prioritas
    date tanggal_target
    date tenggat
    tinyint progres
    timestamp selesai_pada }
  TUGAS_UNIT { bigint tugas_id PK_FK
    bigint unit_id PK_FK }
  RIWAYAT_PROGRES { bigint id PK
    bigint tugas_id FK
    bigint user_id FK
    tinyint progres
    string catatan }
  REKAP_BULANAN { bigint id PK
    bigint pegawai_id FK
    tinyint bulan
    smallint tahun
    smallint total
    smallint selesai
    smallint terlambat
    tinyint persen
    smallint skor_beban }
```

## Relasi dan kardinalitas

| Relasi | Kardinalitas | Keterangan |
|---|---|---|
| unit_kerja – pegawai | 1 : N | Satu unit punya banyak pegawai |
| jabatan – pegawai | 1 : N | Satu jabatan dapat dijabat beberapa pegawai |
| jabatan – uraian_tugas | 1 : N | Uraian tugas berdasarkan peraturan per jabatan |
| pegawai – users | 1 : 0..1 | Satu pegawai maksimal satu akun (`pegawai_id` unik) |
| pegawai – pegawai (atasan) | 1 : N | Relasi atasan ke bawahan (self reference) |
| pegawai – tugas | 1 : N | Penanggung jawab pekerjaan |
| tugas – unit_kerja | M : N | Lewat `tugas_unit` untuk kolaborasi antar unit |
| tugas – riwayat_progres | 1 : N | Setiap perubahan progres dicatat |
| pegawai – rekap_bulanan | 1 : N | Unik per `pegawai_id + tahun + bulan` |

## Aturan penting
- Peran akun (`sekretaris`, `kasubag`, `staf`) disimpan sebagai enum di `users.peran`, jadi tidak perlu tabel role terpisah.
- `rekap_bulanan` adalah hasil hitung yang disimpan (snapshot), dibuat ulang setiap halaman rekap dibuka sehingga selalu sesuai data tugas.
- Data awal `pegawai`, `users`, dan `tugas` (tugas tambahan serta target kerja harian) diambil dari file Excel data pegawai per 1 November 2026. Tabel `uraian_tugas` masih kosong dan perlu diisi dari peraturan.
