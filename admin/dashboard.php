<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: index.php"); exit; }
require_once '../includes/db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Admin</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #FAF6F0; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #C85A2A; color: white; }
        .btn { padding: 8px 12px; background: #2C2C2C; color: white; text-decoration: none; border-radius: 4px; font-size: 14px; }
    </style>
</head>
<body>
    <h2>Daftar Produk Mithril</h2>
    <a href="add_product.php" class="btn">+ Tambah Produk Baru</a>
    <a href="logout.php" class="btn" style="background: red; float: right;">Logout</a>
    
    <table>
        <tr><th>ID</th><th>Gambar</th><th>Judul</th><th>Harga</th><th>Kategori</th><th>Aksi</th></tr>
        <?php
        $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td><img src='{$row['image']}' width='50'></td>
                <td>{$row['title']}</td>
                <td>Rp " . number_format($row['price'], 0, ',', '.') . "</td>
                <td>{$row['category']}</td>
                <td><a href='../product.php?id={$row['id']}' target='_blank'>Lihat</a></td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>