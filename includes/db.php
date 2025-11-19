<?php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = ''; // kosongkan jika pakai XAMPP default
$DB_NAME = 'smarthome_db';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}
?>
