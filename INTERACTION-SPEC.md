# INTERACTION-SPEC

Perilaku interaksi tiap komponen. ID kebutuhan merujuk ke UX-SPEC.md.

## Pencarian (KU-03)
- Formulir `GET` dengan parameter `q`; berfungsi penuh tanpa JavaScript.
- Dengan JavaScript: ketikan memfilter baris di layar setelah jeda **150 ms** (tanpa memuat ulang). Pencarian mencocokkan nama atau kode, tidak peka huruf besar-kecil.
- Tombol Cari atau Enter menerapkan filter seketika dan tidak memuat ulang halaman.
- Setiap perubahan hasil memperbarui info jumlah dan total SKS.

## Tab semester (KU-04)
- Tab: Semua, Sem 1 sampai Sem 5. Tab aktif memakai `aria-current="true"`.
- Berpindah tab memuat halaman dengan parameter `semester` dan mempertahankan kata kunci `q`.

## Info jumlah (KU-04)
- Format `Menampilkan {n} mata kuliah - Total {sks} SKS`.
- Elemen berperan `status` dan `aria-live="polite"` agar pembaca layar mengumumkan perubahan.

## Keadaan hasil kosong
- Bila tidak ada baris yang cocok, tampil satu baris pesan: `Mata kuliah tidak ditemukan. Periksa ejaan atau pilih semester lain.`
- Pesan hilang segera ketika ada hasil.

## Tabel dan baris (KU-01, KU-02)
- Header tabel menempel di atas saat tabel digulir.
- Sorot baris muncul saat kursor di atas baris atau fokus keyboard di dalam baris.
- Klik di mana saja pada baris, atau Enter pada tautan nama mata kuliah, membuka Detail.
- Wadah tabel dapat difokuskan dengan keyboard agar dapat digulir tanpa mouse.

## Ikon "?" (KU-02)
- Berada di header kolom Nilai, menuju Panduan Membaca Nilai.
- Memiliki label teks untuk pembaca layar.

## Navigasi (KU-05)
- Jejak halaman tampil pada semua halaman kecuali Beranda; item terakhir tidak berupa tautan dan bertanda `aria-current="page"`.
- Tab Ringkasan, Daftar Nilai, Panduan tampil pada tiga halaman tersebut; tab aktif bertanda `aria-current="page"`.
- Tombol "Kembali ke Daftar Nilai" pada Detail mengembalikan ke semester mata kuliah tersebut.
- Skip link "Lewati ke konten" muncul saat difokuskan pertama kali.

## Kesalahan
- Detail dengan id yang tidak ada mengembalikan status HTTP 404 dan pesan "Mata kuliah tidak ditemukan" dengan tombol kembali.

## Gerak
Tidak ada animasi; bila ditambahkan, hormati `prefers-reduced-motion`.
