<?php
include 'koneksi.php';

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("ID Kategori tidak valid.");
}

$id = $_GET['id'];

// CEK apakah kategori masih digunakan oleh tabel barang
$cek = $conn->prepare("SELECT COUNT(*) FROM barang WHERE id_kategori = ?");
$cek->bind_param("i", $id);
$cek->execute();
$cek->bind_result($jumlah);
$cek->fetch();
$cek->close();

if ($jumlah > 0) {
    echo "<script>
        alert('Kategori tidak dapat dihapus karena masih digunakan oleh $jumlah barang. Hapus atau ubah kategori barang tersebut terlebih dahulu.');
        window.location.href='kelola_kategori.php';
    </script>";
    exit();
}

// Jika aman, lakukan DELETE kategori
$stmt = $conn->prepare("DELETE FROM kategori WHERE id_kategori = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: kelola_kategori.php?status=success_delete");
    exit();
} else {
    echo "Error menghapus kategori: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
