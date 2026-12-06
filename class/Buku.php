<?php
require_once __DIR__ . '/../database/Database.php';

class Buku extends Database {
    public function all($cari = '') {
        $like = "%" . $cari . "%";
        $st = $this->conn->prepare("SELECT * FROM buku WHERE judul LIKE ? ORDER BY id DESC");
        $st->bind_param("s", $like);
        $st->execute();
        return $st->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id) {
        $st = $this->conn->prepare("SELECT * FROM buku WHERE id=?");
        $st->bind_param("i", $id);
        $st->execute();
        return $st->get_result()->fetch_assoc();
    }

    public function create($judul, $penulis, $tahun, $stok) {
        $st = $this->conn->prepare("INSERT INTO buku (judul,penulis,tahun,stok) VALUES (?,?,?,?)");
        $st->bind_param("ssii", $judul, $penulis, $tahun, $stok);
        $ok = $st->execute();
        $st->close();
        return $ok;
    }

    public function update($id, $judul, $penulis, $tahun, $stok) {
        $st = $this->conn->prepare("UPDATE buku SET judul=?, penulis=?, tahun=?, stok=? WHERE id=?");
        $st->bind_param("ssiii", $judul, $penulis, $tahun, $stok, $id);
        $st->execute();
        return $st->affected_rows;
    }

    public function delete($id) {
        $st = $this->conn->prepare("DELETE FROM buku WHERE id=?");
        $st->bind_param("i", $id);
        $st->execute();
        return $st->affected_rows;
    }

    
    public static function validasi($judul, $penulis, $tahun, $stok) {
        $e = [];
        if ($judul === '')   $e[] = "Judul wajib diisi";
        if ($penulis === '') $e[] = "Penulis wajib diisi";
        if (!ctype_digit((string)$tahun) || $tahun < 1900 || $tahun > (int)date('Y')) {
            $e[] = "Tahun tidak valid";
        }
        if (!is_numeric($stok) || (int)$stok < 0) $e[] = "Stok tidak boleh negatif";
        return $e;
    }
}
