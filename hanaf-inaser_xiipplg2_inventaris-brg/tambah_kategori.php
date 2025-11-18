<?php
include 'koneksi.php';

$message = "";

if (isset($_POST['submit'])) {
    $nama = $_POST['nama_kategori'];
    $deskripsi = $_POST['deskripsi'];

    $stmt = $conn->prepare("INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)");
    $stmt->bind_param("ss", $nama, $deskripsi); // Dua string

    if ($stmt->execute()) {
        header("Location: kelola_kategori.php?status=success_add");
        exit();
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori Baru</title>
    <style>
        .container { width: 50%; margin: 20px auto; }
        input, textarea, button { padding: 10px; margin-bottom: 10px; width: 100%; box-sizing: border-box; }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Kategori Baru</h2>
    <?php if ($message): ?>
        <p style="color: red;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        Nama Kategori: <input type="text" name="nama_kategori" required><br>
        Deskripsi: <textarea name="deskripsi"></textarea><br>
        <button type="submit" name="submit">Simpan Kategori</button>
        <a href="kelola_kategori.php">Kembali ke Kelola Kategori</a>
    </form>
</div>

<?php
$conn->close();
?>
</body>
</html>
