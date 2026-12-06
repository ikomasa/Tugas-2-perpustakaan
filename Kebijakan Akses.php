<?php
class Autentikasi {
    public function wajibLogin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['login'])) {
            header("Location: login.php");
            exit();
        }
    }

    public function wajibRole(array $roleDiizinkan) {
        $this->wajibLogin();
        $roleUser = $_SESSION['role'] ?? '';
        if (!in_array($roleUser, $roleDiizinkan, true)) {
            http_response_code(403);
            exit("403 - Akses ditolak");
        }
    }
}