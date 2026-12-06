<?php
require_once 'class/Autentikasi.php';
require_once 'class/Buku.php';
$auth = new Auth(); 
$auth->wajibRole(['admin', 'editor', 'viewer']);

$cari = trim($_GET['q'] ?? '');
$data = (new Buku())->all($cari);
include 'includes/header.php';
?>
<h2>Beranda - Daftar Buku</h2>
<p>Anda sudah login sebanyak <?= (int)($_SESSION['login_ke'] ?? $_COOKIE['login_count'] ?? 1) ?> kali.</p>
<form method="get" style="display:flex;gap:8px">
  <input type="text" name="q" placeholder="Cari judul..." value="<?= e($cari) ?>">
  <button type="submit">Cari</button>
</form>
<table>
<tr><th>No</th><th>Judul</th><th>Penulis</th><th>Tahun</th><th>Stok</th></tr>
<?php if (!$data): ?><tr><td colspan="5">Tidak ada data</td></tr><?php endif; ?>
<?php foreach ($data as $i => $b): ?>
<tr>
  <td><?= $i + 1 ?></td><td><?= e($b['judul']) ?></td><td><?= e($b['penulis']) ?></td>
  <td><?= e($b['tahun']) ?></td><td><?= e($b['stok']) ?></td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
