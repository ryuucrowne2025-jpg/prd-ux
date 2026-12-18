# DESIGN-SYSTEM

Gaya wireframe hitam putih yang sederhana, mengutamakan keterbacaan dan kontras. Token diterapkan di `assets/style.css`.

## Prinsip
1. Keterbacaan lebih penting daripada dekorasi.
2. Satu pola untuk satu fungsi (semua tombol aksi tampil sama).
3. Informasi inti (nama mata kuliah dan nilai) selalu terlihat berdekatan.

## Warna
| Token | Nilai | Pemakaian | Kontras terhadap latar |
|---|---|---|---|
| `--ink` | `#111111` | Teks, garis, header tabel | 18.9:1 di atas `#ffffff` |
| `--paper` | `#ffffff` | Latar halaman, teks di atas header | - |
| `--soft` | `#f2f2f2` | Baris selang-seling, bar atas | 16.9:1 dengan `--ink` |
| `--mid` | `#d0d0d0` | Tombol, tab aktif, garis tipis | 12.2:1 dengan `--ink` |
| `--muted` | `#555555` | Teks pendukung | 7.5:1 di atas `#ffffff` |

Syarat: teks biasa minimal 4.5:1; teks besar minimal 3:1.

## Tipografi
- Keluarga: `system-ui, Arial, sans-serif`.
- Dasar 16 px, tinggi baris 1.5. Judul halaman 22 px tebal. Angka ringkasan 28 px tebal. Teks bantu 13-14 px.

## Jarak (skala 4 px)
`--s1` 4, `--s2` 8, `--s3` 12, `--s4` 16, `--s5` 24. Lebar konten maksimal 860 px.

## Komponen
| Komponen | Aturan |
|---|---|
| Tombol | Tinggi minimal 44 px, border 2 px, latar `--mid`, teks tebal |
| Input pencarian | Tinggi minimal 44 px, border 2 px, label tersembunyi untuk pembaca layar |
| Tab | Tinggi minimal 44 px; aktif berlatar `--mid` dan tebal, `aria-current` terpasang |
| Tabel | Header `--ink` dengan teks putih, menempel di atas saat scroll; sel berpadding `--s3`; baris selang-seling `--soft` |
| Sorot baris | Outline 3 px `--ink` saat kursor di atas baris atau fokus berada di dalam baris |
| Kartu | Border 1.5 px `--ink`, padding `--s4` |
| Jejak halaman | Teks 14 px `--muted`, pemisah `>`; halaman terakhir bukan tautan |
| Ikon bantuan "?" | Lingkaran 24 px, berlabel `aria-label`, menuju Panduan |
| Nilai besar | Lingkaran 96 px, huruf 36 px tebal |

## Fokus keyboard
Semua elemen interaktif memakai `:focus-visible` dengan outline 3 px `--ink` dan offset 2 px. Dilarang menghapus outline tanpa pengganti.

## Responsif
Titik ubah 480 px: padding halaman dikurangi, kolom SKS dan Nilai menyempit. Tabel utama hanya tiga kolom agar muat di layar ponsel.
