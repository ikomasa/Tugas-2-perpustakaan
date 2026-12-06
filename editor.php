<?php
require_once 'class/Autentikasi.php';
require_once 'class/Buku.php';
$auth = new Auth();  

$buku  = new Buku();
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $pesan = $buku->delete((int)$_POST['hapus_id']) ? "Buku dihapus." : "Buku tidak ditemukan.";
}
$data = $buku->all(trim($_GET['q'] ?? ''));
include 'includes/header.php';
?>
<h2>Editor - Kelola Buku</h2>
<?php if ($pesan): ?><div class="ok"><?= e($pesan) ?></div><?php endif; ?>
<p><a class="btn" href="tambah.php">+ Tambah Buku</a></p>
<table>
<tr><th>No</th><th>Judul</th><th>Penulis</th><th>Tahun</th><th>Stok</th><th>Aksi</th></tr>
<?php if (!$data): ?><tr><td colspan="6">Tidak ada data</td></tr><?php endif; ?>
<?php foreach ($data as $i => $b): ?>
<tr>
  <td><?= $i + 1 ?></td><td><?= e($b['judul']) ?></td><td><?= e($b['penulis']) ?></td>
  <td><?= e($b['tahun']) ?></td><td><?= e($b['stok']) ?></td>
  <td>
    <a class="btn" href="edit.php?id=<?= (int)$b['id'] ?>">Edit</a>
    <form method="post" onsubmit="return confirm('Hapus buku ini?')">
      <input type="hidden" name="hapus_id" value="<?= (int)$b['id'] ?>">
      <button class="danger" type="submit">Hapus</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
