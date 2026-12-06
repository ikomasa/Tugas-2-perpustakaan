<?php
require_once 'class/Autentikasi.php';
require_once 'class/Pengguna.php';
$auth = new Auth();
$auth->mulai();

if (!empty($_SESSION['login'])) {
    header("Location: beranda.php");
    exit;
}

$error = '';
if (isset($_GET['expired'])) $error = "Sesi berakhir, silakan login lagi.";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $pass     = $_POST['password'] ?? '';
    $user     = (new Pengguna())->login($username, $pass);
    if ($user) {
        $auth->login($user);
        $n = isset($_COOKIE['login_count']) ? (int)$_COOKIE['login_count'] + 1 : 1;
        setcookie('login_count', $n, [
            'expires'  => time() + 30 * 24 * 3600,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $_SESSION['login_ke'] = $n;
        header("Location: beranda.php");
        exit;
    }
    $error = "Username atau password salah";
}
include 'includes/header.php';
?>
<h2>Login</h2>
<?php if ($error): ?><div class="err"><?= e($error) ?></div><?php endif; ?>
<form method="post">
  <label>Username</label><input type="text" name="username" required>
  <label>Password</label><input type="password" name="password" required>
  <button type="submit">Masuk</button>
  <a href="register.php">Daftar (role viewer)</a>
</form>
</body></html>
