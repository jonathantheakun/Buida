<?php 
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mithril | Web Design Marketplace</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="etsy-header">
    <!-- Baris Atas: Logo, Kategori, Search Bar, Wishlist, Cart -->
    <div class="container etsy-top">
        <a href="index.php" class="etsy-logo">Mithril.</a>
        
        <button class="btn-categories" id="btn-categories">
            <i class="fa-solid fa-bars"></i> Kategori
        </button>

        <form action="index.php" method="GET" class="etsy-search">
            <input type="text" name="q" placeholder="Cari template website, e-commerce, landing page..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
            <?php if(isset($_GET['q']) && $_GET['q'] !== ''): ?>
                <a href="index.php" class="clear-search"><i class="fa-solid fa-xmark"></i></a>
            <?php endif; ?>
            <button type="submit" class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>

        <div class="etsy-actions">
            <!-- Tombol Bookmark / Hati (Menampilkan hanya produk yang ditandai) -->
            <button class="action-icon-btn" id="wishlist-toggle" title="Tampilkan Produk yang Ditandai">
                <i class="fa-solid fa-heart" id="wishlist-icon"></i>
                <span class="badge-count" id="wishlist-badge">0</span>
            </button>

            <!-- Tombol Keranjang -->
            <a href="cart.php" class="action-icon-btn cart-link" title="Keranjang Belanja">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="badge-count orange" id="cart-count">0</span>
            </a>
        </div>
    </div>

    <!-- Baris Bawah: Sub-Navigasi Kategori Khas Etsy -->
    <div class="etsy-subnav">
        <div class="container subnav-links">
            <a href="index.php">Semua Produk</a>
            <a href="index.php?category=ecommerce">E-Commerce</a>
            <a href="index.php?category=company">Company Profile</a>
            <a href="index.php?category=landing">Landing Page</a>
            <a href="index.php?category=blog">Blog & Portofolio</a>
            <a href="index.php?category=custom">Custom Web</a>
        </div>
    </div>
</header>