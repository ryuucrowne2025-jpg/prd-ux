# ACCEPTANCE-CRITERIA

Kriteria penerimaan yang dapat diuji untuk modul Hasil Studi. Dapat diuji dengan `php -S` lalu memeriksa keluaran HTML dan CSS tiap halaman.

| ID | Kebutuhan | Given | When | Then |
|---|---|---|---|---|
| AC-01 | KU-04, M1 | Daftar Nilai dimuat | Tabel utama dilihat | Kolom yang tampil hanya Mata Kuliah, SKS, dan Nilai (kode, bobot, semester, tahun ada di Detail) |
| AC-02 | KU-02, FR-02 | Tabel panjang digulir | Pengguna menggulir | Header tabel tetap menempel di atas (`position: sticky`) |
| AC-03 | KU-01, FR-05 | Pengguna menyorot baris | Kursor di atas baris atau fokus keyboard di baris | Baris disorot (aturan `:hover` dan `:focus-visible`/`:focus-within`) |
| AC-04 | KU-03, FR-03 | Pengguna mengetik kata kunci | Formulir dikirim (`q=basis`) | Hanya mata kuliah yang cocok yang tampil (berfungsi tanpa JavaScript) |
| AC-05 | KU-03 | Pengguna mengetik di kolom pencarian | Ketikan berhenti 150 ms | Hasil terfilter tanpa memuat ulang (JavaScript `app.js` dimuat) |
| AC-06 | KU-04, FR-04 | Daftar Nilai dimuat | Pengguna melihat pilihan semester | Tersedia tab Semua dan Sem 1-5 dengan tab aktif bertanda `aria-current` |
| AC-07 | KU-04 | Daftar Nilai atau tab semester dimuat | Info jumlah dilihat | Tampil `Menampilkan {n} mata kuliah - Total {sks} SKS` dengan angka yang benar (semua: 20 dan 56; Sem 1: 4 dan 10) |
| AC-08 | KU-03 | Tidak ada mata kuliah yang cocok (`q=zzzz`) | Hasil ditampilkan | Pesan `Periksa ejaan atau pilih semester lain` muncul |
| AC-09 | KU-02, FR-07 | Daftar Nilai dimuat | Header kolom Nilai dilihat | Terdapat ikon `?` yang menuju Panduan Membaca Nilai |
| AC-10 | KU-05 | Pengguna di Daftar Nilai | Halaman dimuat | Jejak halaman (`aria-label="Jejak halaman"`) tampil |
| AC-11 | KU-05 | Pengguna di Ringkasan, Daftar Nilai, atau Panduan | Halaman dimuat | Tab navigasi lokal tampil dan tab aktif bertanda `aria-current="page"` |
| AC-12 | KU-05, FR-09 | Pengguna di Beranda | Halaman dimuat | Tombol `Lihat Hasil Studi` menuju Ringkasan Studi |
| AC-13 | KU-01, KU-02 | Pengguna membuka Detail | Halaman dimuat | Kode, SKS, bobot, semester, dan tahun tampil, disertai tautan `Apa arti bobot?` |
| AC-14 | Ketahanan | Detail dengan id yang tidak ada | Halaman dibuka | Status HTTP 404 dan pesan `tidak ditemukan` dengan tombol kembali |
| AC-15 | Aksesibilitas | Halaman apa pun dimuat | Halaman dibuka | Atribut `lang="id"` terpasang dan tersedia skip link `Lewati ke konten` |

## Definisi selesai
Sebuah fitur dianggap selesai bila seluruh kriteria terkait lulus, tidak ada galat PHP pada log, dan data contoh tetap diberi keterangan "Data contoh, bukan data nilai asli".
