<?php
include 'koneksi.php';

// Pastikan ID barang tersedia dan valid
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("ID Barang tidak valid.");
}

$id = $_GET['id'];

// --- Handle form submission (update) ---
if(isset($_POST['update'])){
    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $kategori_id = $_POST['kategori_id'];

    // Prepared statement untuk UPDATE
    $update_stmt = $conn->prepare("UPDATE barang SET nama_barang = ?, harga = ?, stok = ?, id_kategori = ? WHERE id_barang = ?");
    $update_stmt->bind_param("sddii", $nama, $harga, $stok, $kategori_id, $id);

    if($update_stmt->execute()){
        header("Location: index.php?status=success_edit");
        exit(); 
    } else {
        echo "Error: " . $update_stmt->error;
    }
    $update_stmt->close();
}

// --- Fetch data barang yang akan diedit ---
$stmt = $conn->prepare("SELECT * FROM barang WHERE id_barang = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    die("Data barang tidak ditemukan.");
}

// Ambil data kategori untuk dropdown
$kategori_sql = "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC";
$kategori_result = $conn->query($kategori_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <style>
        .container { width: 50%; margin: 20px auto; }
        input, select, button { padding: 10px; margin-bottom: 10px; width: 100%; box-sizing: border-box; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Barang</h2>
    <form method="POST">
        Nama Barang: <input type="text" name="nama_barang" value="<?= htmlspecialchars($row['nama_barang']) ?>" required><br>
        Harga (Rp): <input type="number" step="0.01" name="harga" value="<?= $row['harga'] ?>" required><br>
        Stok: <input type="number" name="stok" value="<?= $row['stok'] ?>" required><br>
        Kategori: 
        <select name="kategori_id" required>
            <option value="">-- Pilih Kategori --</option>
            <?php
            if ($kategori_result->num_rows > 0) {
                while($cat_row = $kategori_result->fetch_assoc()) {
                    $selected = ($cat_row['id_kategori'] == $row['id_kategori']) ? 'selected' : '';
                    echo "<option value='" . $cat_row["id_kategori"] . "' $selected>" . htmlspecialchars($cat_row["nama_kategori"]) . "</option>";
                }
            }
            ?>
        </select><br>
        <button type="submit" name="update">Update Barang</button>
        <a href="index.php">Batal dan Kembali</a>
    </form>
</div>

<?php
$conn->close();
?>
</body>
</html>
