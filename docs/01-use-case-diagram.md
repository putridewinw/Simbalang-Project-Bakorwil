# Use Case Diagram SIMBALANG

Diagram ini mengikuti fitur yang benar-benar ada di kode (`routes/web.php`). Sumber UML murni ada di `use-case.puml` (PlantUML).

```mermaid
flowchart LR
  S(["👤 Sekretaris"]):::a
  K(["👤 Kepala Sub Bagian"]):::a
  T(["👤 Staf"]):::a
  subgraph SIM["Sistem SIMBALANG"]
    U1(["Login / Logout"])
    U2(["Lihat Dashboard sesuai peran"])
    U3(["Monitoring Pekerjaan"])
    U4(["Lihat Prioritas Pekerjaan"])
    U5(["Update Progres Pekerjaan"])
    U6(["Tambah Pekerjaan / Tugas Tambahan"])
    U7(["Tetapkan Kolaborasi Antar Unit"])
    U8(["Lihat Beban Kerja Pegawai"])
    U9(["Lihat Data Pegawai"])
    U10(["Lihat Rekap Bulanan"])
    U11(["Unduh CSV / Cetak Rekap"])
    U12(["Filter Rekap per Unit"])
  end
  S --> U1 & U2 & U3 & U4 & U5 & U6 & U8 & U9 & U10 & U12
  K --> U1 & U2 & U3 & U4 & U5 & U6 & U8 & U9 & U10
  T --> U1 & U2 & U3 & U4 & U5 & U10
  U7 -. "«extend»" .-> U6
  U11 -. "«extend»" .-> U10
  U12 -. "«extend»" .-> U10
  U2 -. "«include»" .-> U1
  classDef a fill:#0C3E72,color:#fff,stroke:#0C3E72
```

## Aktor dan hak akses

| Aktor | Cakupan data | Aktivitas |
|---|---|---|
| **Sekretaris** | Seluruh unit (25 pegawai) | Semua fitur. Mengubah progres semua tugas, menambah tugas ke pegawai mana pun, filter rekap per unit. |
| **Kepala Sub Bagian** | Unit sendiri + tugas kolaborasi yang melibatkan unitnya | Dashboard unit, monitoring, tambah tugas untuk pegawai unitnya, ubah progres tugas unitnya, beban kerja, data pegawai unit, rekap unit. |
| **Staf** | Hanya data milik sendiri | Dashboard staf, melihat tugas sendiri, mengubah progres tugas sendiri, prioritas, rekap bulanan milik sendiri, riwayat progres. |

## Catatan
- Pembatasan dilakukan di backend (scope `dapatDilihat` pada model `Pegawai` dan `Tugas`, serta middleware `PeranMiddleware`), bukan hanya menyembunyikan menu.
- `Tambah Pekerjaan`, `Beban Kerja`, dan `Data Pegawai` ditolak (HTTP 403) untuk Staf.
