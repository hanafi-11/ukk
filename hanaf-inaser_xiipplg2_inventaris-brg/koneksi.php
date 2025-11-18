<?php
// Tampilkan semua error PHP
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username = "root"; // Sesuaikan jika berbeda
$password = ""; // Sesuaikan jika berbeda
$dbname = "hanaf_inaser_xiipplg2_inventaris_brg";

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    // Jika gagal koneksi, script akan berhenti dan menampilkan error
    die("Koneksi gagal total: " . $conn->connect_error);
}
?>
