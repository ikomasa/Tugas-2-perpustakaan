<?php
require_once 'class/Autentikasi.php';
require_once 'class/Pengguna.php';
$auth = new Auth();
$auth->wajibRole(['admin', 'editor']);

$model = new Pengguna();
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int)($_POST['user_id'] ?? 0);
    $role = $_POST['role'] ?? '';
    if ($id === $_SESSION['user_id']) {
        $pesan = "Tidak bisa mengubah role akunmu sendiri.";
    } elseif (!in_array($role, Pengguna::ROLES, true)) {
        $pesan = "Role tidak valid.";
    } else {
        $pesan = $model->updateRole($id, $role) ? "Role diperbarui." : "Tidak ada perubahan.";
    }
}
$users = $model->all();
include 'includes/header.php';
?>
<h2>Admin - Kelola User</h2>
<?php if ($pesan): ?><div class="ok"><?= e($pesan) ?></div><?php endif; ?>
<table>
<tr><th>ID</th><th>Username</th><th>Role</th><th>Ubah Role</th></tr>
<?php foreach ($users as $u): ?>
<tr>
  <td><?= (int)$u['id'] ?></td><td><?= e($u['username']) ?></td><td><?= e($u['role']) ?></td>
  <td>
    <?php if ((int)$u['id'] !== $_SESSION['user_id']): ?>
    <form method="post">
      <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
      <select name="role">
        <?php foreach (User::ROLES as $r): ?>
          <option value="<?= e($r) ?>" <?= $r === $u['role'] ? 'selected' : '' ?>><?= e($r) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit">Simpan</button>
    </form>
    <?php else: ?>(akun kamu)<?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
