<?php
require_once 'class/Autentikasi.php';
require_once 'class/Pengguna.php';
$auth = new Auth();
$auth->mulai();

$e = []; $sukses = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $pass     = $_POST['password'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) $e[] = "Username 3-50 karakter (huruf, angka, underscore)";
    if (strlen($pass) < 6) $e[] = "Password minimal 6 karakter";
    if (!$e) {
        try {
            (new Pengguna())->create($username, $pass, 'viewer');
            $sukses = true;
        } catch (mysqli_sql_exception $ex) {
            $e[] = $ex->getCode() == 1062 ? "Username sudah dipakai!" : "Terjadi kesalahan pada database.";
            error_log($ex->getMessage());
        }
    }
}
include 'includes/header.php';
?>
<h2>Daftar</h2>
<?php foreach ($e as $p): ?><div class="err"><?= e($p) ?></div><?php endforeach; ?>
<?php if ($sukses): ?><div class="ok">Berhasil daftar. <a href="login.php">Login</a></div><?php endif; ?>
<form method="post">
  <label>Username</label><input type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>">
  <label>Password</label><input type="password" name="password">
  <button type="submit">Daftar</button> <a href="login.php">Kembali</a>
</form>
</body></html>
