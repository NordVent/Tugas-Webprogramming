<?php
// lib/db.php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'db_crud';
$mysqli = new mysqli($host, $user, $pass, $dbname);
if ($mysqli->connect_errno) {
die('Gagal koneksi MySQL: ('. $mysqli->connect_errno .') '. $mysqli->connect_error);
}
// Set charset
$mysqli->set_charset('utf8mb4');
