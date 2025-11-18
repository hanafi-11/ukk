<?php
include 'koneksi.php';

// Query untuk mengambil data barang beserta nama kategori
$sql = "SELECT b.id_barang, b.nama_barang, b.harga, b.stok, k.nama_kategori 
        FROM barang b
        JOIN kategori k ON b.id_kategori = k.id_kategori
        ORDER BY b.nama_barang ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Inventaris Barang Modern</title>
    <style>
        /* General Body Styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 85%;
            margin: 40px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }

        /* Button Styling */
        .btn {
            padding: 10px 18px;
            text-decoration: none;
            color: white;
            border-radius: 5px;
            margin-right: 10px;
            display: inline-block;
            transition: background-color 0.3s;
            font-weight: bold;
        }

        .btn-primary {
            background-color: #007bff; /* Biru */
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-success {
            background-color: #28a745; /* Hijau */
        }

        .btn-success:hover {
            background-color: #218838;
        }

        /* Table Styling */
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden; /* Memastikan sudut border radius diterapkan pada header */
        }

        th, td {
            border: 1px solid #e0e0e0;
            padding: 12px 15px;
            text-align: left;
        }

        th {
            background-color: #007bff; /* Header Biru */
            color: white;
            font-weight: 600;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9; /* Warna zebra striping */
        }

        tbody tr:hover {
            background-color: #e9ecef; /* Efek hover pada baris */
        }

        /* Action Links Styling */
        td a {
            text-decoration: none;
            margin-right: 10px;
            font-weight: 500;
        }
        
        td a:nth-child(1) { color: #ffc107; /* Edit - Kuning */ }
        td a:nth-child(1):hover { color: #e0a800; }

        td a:nth-child(2) { color: #dc3545; /* Hapus - Merah */ }
        td a:nth-child(2):hover { color: #c82333; }

    </style>
</head>
<body>

<div class="container">
    <h2>Daftar Inventaris Barang</h2>
    
    <!-- Tombol Navigasi -->
    <a href="tambah.php" class="btn btn-primary">Tambah Barang Baru</a>
    <a href="kelola_kategori.php" class="btn btn-success">Kelola Kategori</a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id_barang"] . "</td>";
                    echo "<td>" . htmlspecialchars($row["nama_barang"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["nama_kategori"]) . "</td>";
                    echo "<td>Rp " . number_format($row["harga"], 2, ',', '.') . "</td>";
                    echo "<td>" . $row["stok"] . "</td>";
                    echo "<td>";
                    echo "<a href='edit.php?id=" . $row["id_barang"] . "'>Edit</a> | ";
                    echo "<a href='hapus_barang.php?id=" . $row["id_barang"] . "' onclick='return confirm(\"Yakin ingin menghapus item ini?\")'>Hapus</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Tidak ada data barang ditemukan.</td></tr>";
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
