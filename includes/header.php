<?php require_once __DIR__ . '/helper.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Perpustakaan</title>
<style>
 body{font-family:Arial,sans-serif;max-width:900px;margin:20px auto;padding:0 12px}
 nav{display:flex;justify-content:space-between;border-bottom:2px solid #1a4f8b;padding-bottom:8px;margin-bottom:16px}
 nav a{margin-right:10px}
 table{border-collapse:collapse;width:100%} th,td{border:1px solid #ccc;padding:8px;text-align:left}
 th{background:#1a4f8b;color:#fff} .err{background:#fde8e8;color:#b00;padding:8px;margin:8px 0}
 .ok{background:#e6f6ea;color:#176b2c;padding:8px;margin:8px 0}
 input,select{padding:6px;margin:4px 0;width:100%;box-sizing:border-box}
 button,.btn{padding:6px 12px;background:#1a4f8b;color:#fff;border:0;text-decoration:none;cursor:pointer}
 .danger{background:#b00020} td form{display:inline} td select{width:auto}
</style>
</head>
<body>
<nav>
  <span>
    <strong>📚 Perpustakaan</strong> &nbsp;
    <?php if (!empty($_SESSION['login'])): ?>
      <a href="beranda.php">Beranda</a>
      <?php if (Auth::punyaRole(['editor','admin'])): ?><a href="editor.php">Editor</a><?php endif; ?>
      <?php if (Auth::punyaRole(['admin'])): ?><a href="admin.php">Admin</a><?php endif; ?>
    <?php endif; ?>
  </span>
  <span>
  <?php if (!empty($_SESSION['login'])): ?>
    <?= e($_SESSION['user']) ?> (<?= e($_SESSION['role']) ?>) | <a href="logout.php">Logout</a>
  <?php endif; ?>
  </span>
</nav>
