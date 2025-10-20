<?php

class Database {
    private $host = "localhost:3307";
    private $db = "kuliah_wf_2025";
    private $username = "root";
    private $password = "";
    private $connection;

    public function __construct() {
        try {
            $this->connection = new mysqli($this->host, $this->username, $this->password, $this->db);
        } catch (mysqli_sql_exception $e) {
            die("Koneksi gagal: " . $e->getMessage());
        }
    } 

    public function getConnection() {
        return $this->connection;
    }

    public function query($sql) {
        return mysqli_query($this->connection, $sql);
    }

    public function fetch($result) {
        return mysqli_fetch_assoc($result);
    }

    public function escape($string) {
        return mysqli_real_escape_string($this->connection, $string);
    }
}