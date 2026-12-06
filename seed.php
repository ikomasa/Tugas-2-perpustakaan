<?php
require_once 'class/Pengguna.php';
$u = new Pengguna();
$akun = [
    ['admin',  'admin123',  'admin'],
    ['editor', 'editor123', 'editor'],
    ['viewer', 'viewer123', 'viewer'],
];
foreach ($akun as [$un, $pw, $role]) {
    try {
        $u->create($un, $pw, $role);
        echo "Dibuat: $un / $pw ($role)<br>";
    } catch (mysqli_sql_exception $e) {
        echo $e->getCode() == 1062 ? "$un sudah ada<br>" : "Gagal membuat $un<br>";
        error_log($e->getMessage());
    }
}
echo "<br>Hapus file seed.php setelah ini.";
