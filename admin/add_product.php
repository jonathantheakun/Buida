<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: index.php"); exit; }
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    
    // Logika Upload Gambar
    $image = $_POST['image_url']; // Default pakai URL
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $target_dir = "../assets/img/";
        $filename = time() . "_" . basename($_FILES["image_file"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_file)) {
            $image = "assets/img/" . $filename; // Simpan path relatif
        }
    }

    $stmt = $pdo->prepare("INSERT INTO products (title, description, price, image, category) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $desc, $price, $image, $category]);
    
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Produk</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #FAF6F0; }
        form { background: white; padding: 20px; border-radius: 8px; max-width: 500px; }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; box-sizing: border-box; }
        button { padding: 12px 20px; background: #C85A2A; color: white; border: none; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Tambah Produk Baru</h2>
    <a href="dashboard.php">Kembali ke Dashboard</a>
    <br><br>
    <form method="POST" enctype="multipart/form-data">
        <label>Judul Produk</label>
        <input type="text" name="title" required>
        
        <label>Kategori</label>
        <select name="category">
            <option value="ecommerce">E-Commerce</option>
            <option value="company">Company Profile</option>
            <option value="landing">Landing Page</option>
        </select>
        
        <label>Harga (Angka saja)</label>
        <input type="number" name="price" required>
        
        <label>Deskripsi Singkat</label>
        <textarea name="description" rows="4" required></textarea>
        
        <label>Upload Gambar (dari Komputer)</label>
        <input type="file" name="image_file" accept="image/*">
        
        <label>Atau Masukkan Link Gambar (URL)</label>
        <input type="text" name="image_url" placeholder="https://...">
        
        <button type="submit">Simpan Produk</button>
    </form>
</body>
</html>