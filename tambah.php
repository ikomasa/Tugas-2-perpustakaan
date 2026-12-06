<?php
require_once 'class/Autentikasi.php';
require_once 'class/Buku.php';
$auth = new Auth();
$auth->wajibRole(['admin', 'editor']);

$e = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $tahun   = trim($_POST['tahun'] ?? '');
    $stok    = trim($_POST['stok'] ?? '0');
    $e = Buku::validasi($judul, $penulis, $tahun, $stok);
    if (!$e) {
        (new Buku())->create($judul, $penulis, (int)$tahun, (int)$stok);
        header("Location: editor.php");
        exit;
    }
}
include 'includes/header.php';
?>
<h2>Tambah Buku</h2>
<?php foreach ($e as $p): ?><div class="err"><?= e($p) ?></div><?php endforeach; ?>
<form method="post">
  <label>Judul</label><input type="text" name="judul" value="<?= e($_POST['judul'] ?? '') ?>">
  <label>Penulis</label><input type="text" name="penulis" value="<?= e($_POST['penulis'] ?? '') ?>">
  <label>Tahun</label><input type="number" name="tahun" value="<?= e($_POST['tahun'] ?? '') ?>">
  <label>Stok</label><input type="number" name="stok" value="<?= e($_POST['stok'] ?? '0') ?>">
  <button type="submit">Simpan</button> <a href="editor.php">Batal</a>
</form>
</body></html>
