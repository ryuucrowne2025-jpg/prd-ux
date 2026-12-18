# PERBANDINGAN: PRD Only dengan PRD + UX Skill

## 1. Cara kedua repo dibuat
- **PRD Only** (`prd-only`): dibangun hanya dari `README.md` (PRD), mengimplementasikan kebutuhan fungsional FR-01 sampai FR-10 secara harfiah.
- **PRD + UX Skill** (`prd-ux-skill`): dibangun dari PRD yang sama ditambah `UX-SPEC.md`, `DESIGN-SYSTEM.md`, `INTERACTION-SPEC.md`, `ACCEPTANCE-CRITERIA.md`, dan `AGENTS.md`.
- Basis data, data contoh (20 mata kuliah, 56 SKS), dan struktur PHP sama di kedua repo agar perbedaan hanya berasal dari ada atau tidaknya UX Skill.
- Kedua aplikasi ditulis dalam satu sesi kerja dengan bantuan AI (Claude); hasil pengujian di bawah dijalankan otomatis terhadap keluaran HTML dan CSS tiap halaman.

## 2. Hasil pengujian kriteria penerimaan

| ID | PRD Only | PRD + UX Skill | Catatan |
|---|---|---|---|
| AC-01 | Tidak | Lulus | A menampilkan 7 kolom (kode, mata kuliah, SKS, nilai, bobot, semester, tahun) sesuai FR-01; B menampilkan 3 kolom. |
| AC-02 | Lulus | Lulus | Keduanya memenuhi karena FR-02 di PRD sudah menyebutnya. |
| AC-03 | Tidak | Lulus | A hanya sorot saat kursor (hover); B juga saat fokus keyboard. |
| AC-04 | Lulus | Lulus | Keduanya memenuhi (FR-03). |
| AC-05 | Tidak | Lulus | A hanya memuat ulang halaman; B memfilter langsung. |
| AC-06 | Tidak | Lulus | A memakai dropdown semester, bukan tab. |
| AC-07 | Tidak | Lulus | A tidak menampilkan info jumlah dan total SKS. |
| AC-08 | Tidak | Lulus | A hanya menulis "Tidak ada data." tanpa saran. |
| AC-09 | Tidak | Lulus | A tidak punya ikon bantuan di header kolom. |
| AC-10 | Tidak | Lulus | A tidak punya jejak halaman. |
| AC-11 | Tidak | Lulus | A punya menu atas biasa tanpa penanda halaman aktif. |
| AC-12 | Lulus | Lulus | Keduanya memenuhi (FR-09). |
| AC-13 | Tidak | Lulus | A menampilkan rincian tetapi tanpa tautan ke Panduan. |
| AC-14 | Tidak | Lulus | A menampilkan pesan dengan status 200; B memberi status 404. |
| AC-15 | Tidak | Lulus | A tanpa skip link. |
| **Total** | **3 / 15** | **15 / 15** | |

## 3. Perbedaan utama
| Aspek | PRD Only | PRD + UX Skill |
|---|---|---|
| Isi tabel utama | 7 kolom sekaligus | 3 kolom; sisanya di Detail |
| Pencarian | Kirim formulir lalu halaman dimuat ulang | Langsung saat mengetik, tetap berfungsi tanpa JavaScript |
| Pengelompokan semester | Dropdown | Tab semester dengan penanda aktif |
| Umpan balik hasil | Tidak ada info jumlah; hasil kosong hanya "Tidak ada data." | Info jumlah dan total SKS; hasil kosong memberi saran |
| Navigasi | Menu atas sederhana | Jejak halaman, tab lokal, skip link |
| Bantuan membaca | Halaman Panduan tanpa tautan dari tabel | Ikon "?" di header Nilai dan tautan "Apa arti bobot?" |
| Aksesibilitas | Fokus keyboard bawaan browser | Fokus terlihat, `aria-live`, `aria-current`, wadah tabel dapat difokuskan |
| Ketahanan | Detail tidak ditemukan memberi status 200 | Status 404 dan tombol kembali |

## 4. Analisis
- PRD sudah memuat kebutuhan fungsional, sehingga fungsi dasar (tabel, pencarian, header tetap, detail, panduan, pintasan Beranda) sama-sama ada di kedua repo.
- Perbedaan muncul pada hal-hal yang tidak tertulis di PRD tetapi memengaruhi pengalaman: keadaan khusus (hasil kosong, 404), umpan balik (info jumlah), penanda navigasi, perilaku fokus keyboard, dan keputusan memindahkan kolom ke halaman Detail agar tabel tidak padat. UX Skill menutup celah itu dengan aturan yang eksplisit dan dapat diuji.
- Pada kebutuhan UX, PRD Only masih menampilkan 7 kolom sehingga masalah M1 dan M3 (kolom nilai jauh dan tabel padat) belum teratasi; PRD + UX Skill menyelesaikannya dengan tabel 3 kolom.

## 5. Batasan yang perlu dipahami
- Kriteria penerimaan disusun dari UX Skill, sehingga repo PRD + UX Skill pasti unggul pada kriteria tersebut. Skor ini mengukur **seberapa jauh implementasi mengikuti spesifikasi UX**, bukan bukti bahwa pengguna lebih puas.
- Bukti pengalaman pengguna yang sebenarnya diambil dari pengujian UX dengan kuesioner (lihat folder Pengujian UX).
- Pengujian otomatis hanya memeriksa keluaran HTML dan CSS; tampilan visual dan perilaku JavaScript di browser perlu diperiksa manual.
