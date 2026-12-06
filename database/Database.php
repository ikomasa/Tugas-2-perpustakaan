<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

class Database {
    protected $conn;

    public function __construct() {
        $this->connect();
    }

    protected function connect() {
        $this->conn = new mysqli("localhost", "root", "", "perpustakaan");
        $this->conn->set_charset("utf8mb4");
    }
}
