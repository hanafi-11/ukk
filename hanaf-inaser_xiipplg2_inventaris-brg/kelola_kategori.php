<?php
include 'koneksi.php';

// Query untuk mengambil data kategori
$sql = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .container { width: 80%; margin: 20px auto; }
        .btn { padding: 8px 12px; text-decoration: none; background-color: #007bff; color: white; border-radius: 4px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Daftar Kategori Inventaris</h2>
    <a href="tambah_kategori.php" class="btn" style="margin-bottom: 15px; display: inline-block;">Tambah Kategori Baru</a>
    <a href="index.php" class="btn" style="margin-bottom: 15px; display: inline-block; background-color: #28a745;">Kembali ke Barang</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id_kategori"] . "</td>";
                    echo "<td>" . htmlspecialchars($row["nama_kategori"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["deskripsi"]) . "</td>";
                    echo "<td>";
                    echo "<a href='edit_kategori.php?id=" . $row["id_kategori"] . "'>Edit</a> | ";
                    echo "<a href='hapus_kategori.php?id=" . $row["id_kategori"] . "' onclick='return confirm(\"Apakah Anda yakin ingin menghapus kategori ini? Semua barang di dalamnya mungkin terpengaruh.\")'>Hapus</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Tidak ada data kategori ditemukan.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
?>
</body>
</html>
