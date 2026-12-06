<?php
class Auth {
    const IDLE    = 1800;   
    const ABSOLUT = 28800;  

    public static function mulai() {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    public static function login(array $user) {
        self::mulai();
        session_regenerate_id(true);          
        $_SESSION['login']       = true;
        $_SESSION['user']        = $user['username'];
        $_SESSION['user_id']     = (int)$user['id'];
        $_SESSION['role']        = $user['role'];
        $_SESSION['waktu_login'] = time();
        $_SESSION['last']        = time();
    }

    public static function wajibLogin() {
        self::mulai();
        if (empty($_SESSION['login'])) {
            header("Location: login.php");
            exit;
        }
        $sekarang = time();
        if ($sekarang - $_SESSION['last'] > self::IDLE ||
            $sekarang - $_SESSION['waktu_login'] > self::ABSOLUT) {
            self::logout();
            header("Location: login.php?expired=1");
            exit;
        }
        $_SESSION['last'] = $sekarang;        
    }

    public static function wajibRole(array $boleh) {
        self::wajibLogin();
        if (!in_array($_SESSION['role'], $boleh, true)) {
            http_response_code(403);
            exit("403 - Akses ditolak");
        }
    }

    public static function role() {
        return $_SESSION['role'] ?? null;
    }

    public static function punyaRole(array $boleh) {
        return in_array(self::role(), $boleh, true);
    }

    public static function logout() {
        self::mulai();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}
