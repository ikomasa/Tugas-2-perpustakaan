<?php
require_once 'class/Autentikasi.php';
require_once 'class/Buku.php';
$auth = new Auth();
$auth->wajibRole(['editor', 'admin']);

$model = new Buku();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$b = $model->find($id);
if (!$b) exit("Buku tidak ditemukan.");

$e = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $tahun   = trim($_POST['tahun'] ?? '');
    $stok    = trim($_POST['stok'] ?? '0');
    $e = Buku::validasi($judul, $penulis, $tahun, $stok);
    if (!$e) {
        $model->update($id, $judul, $penulis, (int)$tahun, (int)$stok);
        header("Location: editor.php");
        exit;
    }
    $b = ['judul'=>$judul,'penulis'=>$penulis,'tahun'=>$tahun,'stok'=>$stok];
}
include 'includes/header.php';
?>
<h2>Edit Buku</h2>
<?php foreach ($e as $p): ?><div class="err"><?= e($p) ?></div><?php endforeach; ?>
<form method="post">
  <input type="hidden" name="id" value="<?= $id ?>">
  <label>Judul</label><input type="text" name="judul" value="<?= e($b['judul']) ?>">
  <label>Penulis</label><input type="text" name="penulis" value="<?= e($b['penulis']) ?>">
  <label>Tahun</label><input type="number" name="tahun" value="<?= e($b['tahun']) ?>">
  <label>Stok</label><input type="number" name="stok" value="<?= e($b['stok']) ?>">
  <button type="submit">Update</button> <a href="editor.php">Batal</a>
</form>
</body></html>
