<?php
require_once __DIR__ . '/../database/Database.php';

class Pengguna extends Database {
    const ROLES = ['admin', 'editor', 'viewer'];

    public function create($username, $password, $role = 'viewer') {
        if (!in_array($role, self::ROLES, true)) {
            $role = 'viewer';
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $st = $this->conn->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
        $st->bind_param("sss", $username, $hash, $role);
        $ok = $st->execute();
        $st->close();
        return $ok;
    }

    public function login($username, $password) {
        $st = $this->conn->prepare("SELECT id,username,password,role FROM users WHERE username=?");
        $st->bind_param("s", $username);
        $st->execute();
        $row = $st->get_result()->fetch_assoc();
        if ($row && password_verify($password, $row['password'])) {
            return $row;
        }
        return false;
    }

    public function all() {
        $res = $this->conn->query("SELECT id,username,role,created_at FROM users ORDER BY id");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function updateRole($id, $role) {
        if (!in_array($role, self::ROLES, true)) return 0;
        $st = $this->conn->prepare("UPDATE users SET role=? WHERE id=?");
        $st->bind_param("si", $role, $id);
        $st->execute();
        return $st->affected_rows;
    }
}
