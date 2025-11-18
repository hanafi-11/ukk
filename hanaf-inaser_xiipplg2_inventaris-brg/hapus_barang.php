<?php
include 'koneksi.php';

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("ID Barang tidak valid.");
}

$id = $_GET['id'];

// Menggunakan prepared statement untuk DELETE
$stmt = $conn->prepare("DELETE FROM barang WHERE id_barang = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php?status=success_delete");
    exit();
} else {
    // Jika gagal, tampilkan pesan error
    echo "Error menghapus barang: " . $stmt->error;
    echo "<br><a href='index.php'>Kembali</a>";
}

$stmt->close();
$conn->close();
?>
