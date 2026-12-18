# AGENTS

Instruksi bagi agen pengkodean (misalnya Claude Code, Codex, atau Copilot Agent) yang mengerjakan proyek ini.

## Urutan membaca
1. `README.md` (PRD): apa yang dibangun dan batasannya.
2. `UX-SPEC.md`: pengguna, masalah, kebutuhan, struktur informasi, dan layar.
3. `DESIGN-SYSTEM.md`: token dan aturan komponen.
4. `INTERACTION-SPEC.md`: perilaku interaksi.
5. `ACCEPTANCE-CRITERIA.md`: kriteria yang harus lulus.

## Aturan
- Ikuti kebutuhan UX (KU-01 sampai KU-05); jangan menambah fitur di luar cakupan PRD.
- Tabel utama hanya Mata Kuliah, SKS, Nilai; kolom lain berada di halaman Detail.
- Pakai token di `assets/style.css`; jangan menulis warna atau jarak sembarang.
- Semua fungsi harus tetap bekerja tanpa JavaScript (peningkatan bertahap); JavaScript hanya menambah pencarian langsung dan klik baris.
- Jaga aksesibilitas: label, `aria-current`, `aria-live`, fokus keyboard yang terlihat, dan kontras sesuai DESIGN-SYSTEM.md.
- Gunakan istilah antarmuka yang konsisten: Hasil Studi, Daftar Nilai, Panduan.
- Gunakan PDO dengan prepared statement; keluarkan teks dengan `h()`.
- Data hanya data contoh; jangan menambahkan data nilai asli.

## Struktur kode
`index.php` (halaman), `includes/db.php` (koneksi), `includes/seed.php` (data contoh), `assets/style.css`, `assets/app.js`.

## Cara memeriksa
Jalankan `php -S localhost:8000`, buka tiap halaman, lalu pastikan seluruh kriteria di `ACCEPTANCE-CRITERIA.md` lulus. Catat perubahan di `CHANGELOG.md`.
