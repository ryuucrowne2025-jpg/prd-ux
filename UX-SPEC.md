# UX-SPEC

Spesifikasi UX modul Hasil Studi (Transkrip/KHS). Disusun dari riset dan perancangan pada Worksheet 1-12 mata kuliah Rekayasa Interaksi. Tanda **[W1]** = temuan dari pengamatan nyata; **[H]** = hipotesis yang masih perlu dikonfirmasi pengguna.

## 1. Pengguna dan tujuan
- **Persona Raka** (nama samaran): mahasiswa Teknik Informatika, 20-24 tahun, rutin mengecek nilai tiap semester lewat browser di laptop, nyaman memakai teknologi.
- **Tujuan utama**: menemukan dan membaca nilai satu mata kuliah dengan cepat dan yakin nilai itu berasal dari baris yang benar.
- **Aktivitas utama**: mencari lalu membaca nilai satu mata kuliah.

## 2. Masalah pengguna
| Kode | Masalah | Sumber |
|---|---|---|
| M1 | Kolom nilai jauh dari nama mata kuliah, sehingga pengguna mengikuti baris panjang dan berisiko salah baca | [W1] |
| M2 | Judul kolom dan baris awal hilang saat tabel di-scroll | [W1] |
| M3 | Tabel padat karena banyak kolom dan baris | [W1] |
| M4 | Tidak ada cara cepat mencari mata kuliah tertentu | [H] |
| M5 | Menu Transkrip tersembunyi di dalam submenu | [H] |

## 3. Kebutuhan UX
| Kode | Kebutuhan | Indikator keberhasilan |
|---|---|---|
| KU-01 | Menghubungkan nama mata kuliah dengan nilainya tanpa ragu | Minimal 90% pengguna membaca nilai yang benar pada percobaan pertama |
| KU-02 | Konteks dan arti kolom tetap dikenali | Tidak perlu menggulir naik untuk memeriksa arti kolom |
| KU-03 | Menemukan mata kuliah dengan cepat | Minimal 80% pengguna menemukan nilai dalam 15 detik |
| KU-04 | Informasi ringkas dan terstruktur | Skor kenyamanan membaca minimal 4 dari 5 |
| KU-05 | Jalur jelas menuju Transkrip | Minimal 80% pengguna menemukan halaman dalam 10 detik |

## 4. Struktur informasi (maksimal 3 tingkat)
```
Portal Akademik
├── Beranda
│   └── Pintasan ke Hasil Studi
├── Hasil Studi
│   ├── Ringkasan Studi
│   ├── Daftar Nilai Mata Kuliah
│   │   ├── Pencarian
│   │   ├── Tab Semester
│   │   └── Detail Mata Kuliah
│   └── Panduan Membaca Nilai
└── Menu layanan lain (di luar cakupan)
```
Penamaan menu konsisten: **Hasil Studi**, **Daftar Nilai**, **Panduan**. Jangan memakai istilah "Transkrip" dan "KHS" bergantian pada antarmuka.

## 5. Alur utama
```mermaid
flowchart TD
  A([Mulai: ingin mengecek nilai]) --> B[Beranda]
  B --> C[Klik Lihat Hasil Studi]
  C --> D[Ringkasan Studi]
  D --> E[Daftar Nilai]
  E --> F{Mata kuliah terlihat?}
  F -- Tidak --> G[Cari atau pilih semester]
  G --> H{Ditemukan?}
  H -- Tidak --> G
  H -- Ya --> I[Baca baris]
  F -- Ya --> I
  I --> J{Yakin nilai benar?}
  J -- Tidak --> K[Buka Detail atau Panduan]
  K --> I
  J -- Ya --> L([Selesai])
```

## 6. Spesifikasi layar
| Layar | Tujuan | Komponen wajib |
|---|---|---|
| Beranda | Titik awal | Tombol "Lihat Hasil Studi"; kartu menu lain (tidak aktif) |
| Ringkasan Studi | Gambaran capaian | Jejak halaman, tab, 3 kartu (total SKS, mata kuliah, semester), tombol "Lihat Daftar Nilai" |
| Daftar Nilai | Mencari dan membaca nilai | Jejak halaman, tab, kolom pencarian dan tombol Cari, tab semester, info jumlah, tabel 3 kolom (Mata Kuliah, SKS, Nilai) dengan ikon "?" |
| Detail Mata Kuliah | Rincian satu mata kuliah | Jejak halaman, nilai besar, kode, SKS, bobot dengan tautan "Apa arti bobot?", semester, tahun, tombol kembali |
| Panduan Membaca Nilai | Arti kolom | Jejak halaman, tab, daftar istilah, tombol kembali |

## 7. Aturan konten (microcopy)
- Info jumlah: `Menampilkan {n} mata kuliah - Total {sks} SKS`.
- Hasil kosong: `Mata kuliah tidak ditemukan. Periksa ejaan atau pilih semester lain.`
- Tombol: "Lihat Hasil Studi", "Lihat Daftar Nilai", "Cari", "Kembali ke Daftar Nilai".
- Data contoh harus diberi keterangan "Data contoh, bukan data nilai asli".

## 8. Di luar cakupan
Login, integrasi sistem akademik nyata, unduh atau cetak transkrip, dan menu portal lain.
