<?php
include 'koneksi.php';

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("ID Kategori tidak valid.");
}

$id = $_GET['id'];

if(isset($_POST['update'])){
    $nama = $_POST['nama_kategori'];
    $deskripsi = $_POST['deskripsi'];

    $update_stmt = $conn->prepare("UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id_kategori = ?");
    $update_stmt->bind_param("ssi", $nama, $deskripsi, $id);

    if($update_stmt->execute()){
        header("Location: kelola_kategori.php?status=success_edit");
        exit(); 
    } else {
        echo "Error: " . $update_stmt->error;
    }
    $update_stmt->close();
}

// Ambil data kategori yang akan diedit
$stmt = $conn->prepare("SELECT * FROM kategori WHERE id_kategori = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    die("Data kategori tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
    <style>
        .container { width: 50%; margin: 20px auto; }
        input, textarea, button { padding: 10px; margin-bottom: 10px; width: 100%; box-sizing: border-box; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Kategori</h2>
    <form method="POST">
        Nama Kategori: <input type="text" name="nama_kategori" value="<?= htmlspecialchars($row['nama_kategori']) ?>" required><br>
        Deskripsi: <textarea name="deskripsi"><?= htmlspecialchars($row['deskripsi']) ?></textarea><br>
        <button type="submit" name="update">Update Kategori</button>
        <a href="kelola_kategori.php">Batal dan Kembali</a>
    </form>
</div>

<?php
$conn->close();
?>
</body>
</html>
