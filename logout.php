<?php
require_once 'class/Autentikasi.php';
$auth = new Auth();
$auth->mulai();
$auth->logout();
header("Location: login.php");
exit;