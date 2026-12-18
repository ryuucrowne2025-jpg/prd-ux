# Changelog

Semua perubahan penting pada proyek ini dicatat di sini. Format mengikuti Keep a Changelog.

## [1.0.0] - 2026-12-18
### Ditambahkan
- Tabel utama tiga kolom (Mata Kuliah, SKS, Nilai); kode, bobot, semester, dan tahun dipindah ke halaman Detail (KU-04).
- Pencarian langsung dengan jeda 150 ms; formulir tetap bekerja tanpa JavaScript (KU-03).
- Tab semester (Semua, Sem 1-5), info jumlah mata kuliah dan total SKS yang diperbarui otomatis (KU-04).
- Pesan hasil kosong dengan saran tindakan (INTERACTION-SPEC).
- Ikon "?" pada kolom Nilai dan tautan "Apa arti bobot?" menuju Panduan (KU-02).
- Jejak halaman, tab navigasi lokal, skip link, fokus keyboard yang jelas, dan klik atau Enter pada baris (KU-05, aksesibilitas).
- Halaman Detail memberi status 404 bila data tidak ditemukan.

## [0.3.0] - 2026-12-18
### Ditambahkan
- Dokumen UX Skill: UX-SPEC.md, DESIGN-SYSTEM.md, INTERACTION-SPEC.md, ACCEPTANCE-CRITERIA.md, dan AGENTS.md.
- PERBANDINGAN.md (PRD only dengan PRD + UX Skill).

## [0.2.0] - 2026-12-18
### Ditambahkan
- Database (MySQL atau SQLite) dengan 20 data contoh mata kuliah, `schema.sql`, dan `config.sample.php`.

## [0.1.0] - 2026-12-18
### Ditambahkan
- Kerangka proyek PHP dan PRD dalam bentuk README.
