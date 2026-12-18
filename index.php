<?php
require __DIR__ . '/includes/db.php';
$page = $_GET['page'] ?? 'beranda';

/** Kerangka halaman: skip link, jejak halaman, tab navigasi lokal (lihat UX-SPEC.md & INTERACTION-SPEC.md). */
function head(string $title, array $crumbs = [], ?string $tab = null, bool $script = false): void { ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?> - Hasil Studi</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<a class="skip" href="#isi">Lewati ke konten</a>
<header class="top"><strong>Portal Akademik</strong><span>Mahasiswa</span></header>
<main id="isi" class="wrap">
<?php if ($crumbs): ?>
  <nav aria-label="Jejak halaman" class="crumb"><ol>
  <?php foreach ($crumbs as $i => $c): ?>
    <li><?php if ($c[1] && $i < count($crumbs) - 1): ?><a href="<?= h($c[1]) ?>"><?= h($c[0]) ?></a><?php else: ?><span aria-current="page"><?= h($c[0]) ?></span><?php endif; ?></li>
  <?php endforeach; ?>
  </ol></nav>
<?php endif; ?>
<?php if ($tab): ?>
  <nav aria-label="Bagian Hasil Studi" class="tabs">
  <?php foreach (['ringkasan' => 'Ringkasan', 'nilai' => 'Daftar Nilai', 'panduan' => 'Panduan'] as $k => $v): ?>
    <a class="tab<?= $tab === $k ? ' on' : '' ?>" href="?page=<?= $k ?>"<?= $tab === $k ? ' aria-current="page"' : '' ?>><?= $v ?></a>
  <?php endforeach; ?>
  </nav>
<?php endif;
}

function foot(bool $script = false): void { ?>
</main>
<footer class="foot">Data contoh, bukan data nilai asli.</footer>
<?php if ($script): ?><script src="assets/app.js"></script><?php endif; ?>
</body>
</html>
<?php }

$hasil = ['Beranda', '?page=beranda'];
switch ($page) {
    case 'ringkasan':
        $s = db()->query('SELECT COUNT(*) AS n, SUM(sks) AS sks, COUNT(DISTINCT semester) AS smt FROM courses')->fetch();
        head('Ringkasan Studi', [$hasil, ['Hasil Studi', '?page=ringkasan'], ['Ringkasan', null]], 'ringkasan'); ?>
        <h1>Ringkasan Studi</h1>
        <div class="grid">
          <div class="card">Total SKS<div class="big"><?= (int)$s['sks'] ?></div></div>
          <div class="card">Mata kuliah<div class="big"><?= (int)$s['n'] ?></div></div>
          <div class="card">Semester<div class="big"><?= (int)$s['smt'] ?></div></div>
        </div>
        <p><a class="btn" href="?page=nilai">Lihat Daftar Nilai</a></p>
        <?php foot(); break;

    case 'nilai':
        $q = trim($_GET['q'] ?? '');
        $sem = (int)($_GET['semester'] ?? 0);
        $sql = 'SELECT * FROM courses WHERE 1=1';
        $p = [];
        if ($q !== '') { $sql .= ' AND (nama LIKE ? OR kode LIKE ?)'; $p[] = "%$q%"; $p[] = "%$q%"; }
        if ($sem > 0) { $sql .= ' AND semester = ?'; $p[] = $sem; }
        $sql .= ' ORDER BY semester, nama';
        $st = db()->prepare($sql); $st->execute($p); $rows = $st->fetchAll();
        $n = count($rows); $totalSks = array_sum(array_column($rows, 'sks'));
        head('Daftar Nilai', [$hasil, ['Hasil Studi', '?page=ringkasan'], ['Daftar Nilai', null]], 'nilai', true); ?>
        <h1>Daftar Nilai Mata Kuliah</h1>
        <form class="search" method="get" role="search">
          <input type="hidden" name="page" value="nilai">
          <?php if ($sem > 0): ?><input type="hidden" name="semester" value="<?= $sem ?>"><?php endif; ?>
          <label class="vh" for="q">Cari mata kuliah</label>
          <input id="q" name="q" type="search" placeholder="Cari mata kuliah (nama atau kode)" value="<?= h($q) ?>" autocomplete="off">
          <button class="btn" type="submit">Cari</button>
        </form>
        <nav aria-label="Pilih semester" class="tabs sem">
          <?php foreach ([0 => 'Semua', 1 => 'Sem 1', 2 => 'Sem 2', 3 => 'Sem 3', 4 => 'Sem 4', 5 => 'Sem 5'] as $k => $v):
              $href = '?page=nilai' . ($k ? '&amp;semester=' . $k : '') . ($q !== '' ? '&amp;q=' . urlencode($q) : ''); ?>
            <a class="tab<?= $sem === $k ? ' on' : '' ?>" href="<?= $href ?>"<?= $sem === $k ? ' aria-current="true"' : '' ?>><?= $v ?></a>
          <?php endforeach; ?>
        </nav>
        <p id="info" class="info" role="status" aria-live="polite">Menampilkan <?= $n ?> mata kuliah - Total <?= (int)$totalSks ?> SKS</p>
        <div class="table-wrap" role="region" aria-label="Tabel daftar nilai" tabindex="0">
          <table id="tbl">
            <thead><tr>
              <th scope="col">Mata Kuliah</th>
              <th scope="col" class="num">SKS</th>
              <th scope="col" class="num">Nilai <a class="help" href="?page=panduan" aria-label="Arti kolom nilai (Panduan Membaca Nilai)" title="Arti kolom">?</a></th>
              <th scope="col"><span class="vh">Detail</span></th>
            </tr></thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
              <tr data-nama="<?= h($r['nama']) ?>" data-kode="<?= h($r['kode']) ?>" data-sks="<?= (int)$r['sks'] ?>" data-href="?page=detail&amp;id=<?= (int)$r['id'] ?>">
                <td><a href="?page=detail&amp;id=<?= (int)$r['id'] ?>"><?= h($r['nama']) ?></a></td>
                <td class="num"><?= (int)$r['sks'] ?></td>
                <td class="num"><b><?= h($r['nilai']) ?></b></td>
                <td class="go" aria-hidden="true">&rsaquo;</td>
              </tr>
            <?php endforeach; ?>
              <tr id="empty" class="emptyrow"<?= $n > 0 ? ' hidden' : '' ?>><td colspan="4">Mata kuliah tidak ditemukan. Periksa ejaan atau pilih semester lain.</td></tr>
            </tbody>
          </table>
        </div>
        <p class="hint">Klik baris untuk melihat detail. Judul kolom tetap terlihat saat tabel digulir.</p>
        <?php foot(true); break;

    case 'detail':
        $st = db()->prepare('SELECT * FROM courses WHERE id = ?'); $st->execute([(int)($_GET['id'] ?? 0)]); $r = $st->fetch();
        if (!$r) {
            http_response_code(404);
            head('Tidak ditemukan', [$hasil, ['Hasil Studi', '?page=ringkasan'], ['Daftar Nilai', '?page=nilai'], ['Detail', null]]);
            echo '<h1>Mata kuliah tidak ditemukan</h1><p><a class="btn" href="?page=nilai">Kembali ke Daftar Nilai</a></p>'; foot(); break;
        }
        head($r['nama'], [$hasil, ['Hasil Studi', '?page=ringkasan'], ['Daftar Nilai', '?page=nilai'], ['Detail', null]]); ?>
        <h1><?= h($r['nama']) ?></h1>
        <div class="card detail">
          <div class="grade" aria-label="Nilai <?= h($r['nilai']) ?>"><?= h($r['nilai']) ?></div>
          <dl>
            <dt>Kode</dt><dd><?= h($r['kode']) ?></dd>
            <dt>SKS</dt><dd><?= (int)$r['sks'] ?></dd>
            <dt>Bobot</dt><dd><?= number_format((float)$r['bobot'], 1) ?> <a href="?page=panduan">Apa arti bobot?</a></dd>
            <dt>Semester</dt><dd><?= (int)$r['semester'] ?></dd>
            <dt>Tahun</dt><dd><?= (int)$r['tahun'] ?></dd>
          </dl>
        </div>
        <p><a class="btn" href="?page=nilai&amp;semester=<?= (int)$r['semester'] ?>">Kembali ke Daftar Nilai</a></p>
        <?php foot(); break;

    case 'panduan':
        head('Panduan Membaca Nilai', [$hasil, ['Hasil Studi', '?page=ringkasan'], ['Panduan', null]], 'panduan'); ?>
        <h1>Panduan Membaca Nilai</h1>
        <div class="card"><dl>
          <dt>Mata Kuliah</dt><dd>Nama mata kuliah yang pernah ditempuh.</dd>
          <dt>SKS</dt><dd>Satuan kredit semester.</dd>
          <dt>Nilai</dt><dd>Nilai huruf yang diperoleh.</dd>
          <dt>Bobot</dt><dd>Angka yang mewakili nilai huruf.</dd>
          <dt>Semester</dt><dd>Semester mata kuliah ditempuh.</dd>
          <dt>Tahun</dt><dd>Tahun mata kuliah ditempuh.</dd>
        </dl></div>
        <p><a class="btn" href="?page=nilai">Kembali ke Daftar Nilai</a></p>
        <?php foot(); break;

    default:
        head('Beranda'); ?>
        <h1>Beranda</h1>
        <div class="card">
          <h2>Hasil Studi</h2>
          <p>Lihat nilai mata kuliah yang sudah ditempuh.</p>
          <a class="btn" href="?page=ringkasan">Lihat Hasil Studi</a>
        </div>
        <div class="grid"><div class="card muted">Keuangan</div><div class="card muted">Perpustakaan</div><div class="card muted">Layanan lain</div></div>
        <?php foot();
}
