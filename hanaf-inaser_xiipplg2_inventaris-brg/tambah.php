<?php
include 'koneksi.php';

$message = "";

if (isset($_POST['submit'])) {
    // ... (Logika penyimpanan data sama seperti sebelumnya, sudah aman) ...
    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $kategori_id = $_POST['kategori_id'];

    $stmt = $conn->prepare("INSERT INTO barang (nama_barang, harga, stok, id_kategori) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sddi", $nama, $harga, $stok, $kategori_id);

    if ($stmt->execute()) {
        header("Location: index.php?status=success_add");
        exit();
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Ambil data kategori untuk dropdown
$kategori_sql = "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC";
$kategori_result = $conn->query($kategori_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang Baru</title>
    <style>
        .container { width: 50%; margin: 20px auto; }
        input, select, button { padding: 10px; margin-bottom: 10px; width: 100%; box-sizing: border-box; }
        .alert-error { color: red; padding: 10px; border: 1px solid red; }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Barang Baru</h2>
    <?php if ($message): ?>
        <p class="alert-error"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">
        Nama Barang: <input type="text" name="nama_barang" required><br>
        Harga (Rp): <input type="number" step="0.01" name="harga" required><br>
        Stok: <input type="number" name="stok" min="1" required><br>
        Kategori: 
        <select name="kategori_id" required>
            <option value="">-- Pilih Kategori --</option>
            <?php
            // Memastikan ada kategori yang tersedia untuk dipilih
            if ($kategori_result && $kategori_result->num_rows > 0) {
                while($cat_row = $kategori_result->fetch_assoc()) {
                    echo "<option value='" . $cat_row["id_kategori"] . "'>" . htmlspecialchars($cat_row["nama_kategori"]) . "</option>";
                }
            } else {
                // Tampilkan opsi ini jika tidak ada kategori sama sekali
                echo "<option value='' disabled>Tidak ada kategori, harap tambahkan dulu.</option>";
            }
            ?>
        </select><br>
        <button type="submit" name="submit">Simpan Barang</button>
        <a href="index.php">Kembali ke Daftar Barang</a>
    </form>
</div>

<?php
// Tutup koneksi di akhir script
$conn->close();
?>
</body>
</html>
