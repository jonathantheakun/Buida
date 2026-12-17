<?php 
include 'includes/header.php'; 

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "<div class='container' style='padding: 100px 0; text-align:center;'><h2>Produk tidak ditemukan.</h2></div>";
    include 'includes/footer.php';
    exit;
}

$price_formatted = "Rp " . number_format($product['price'], 0, ',', '.');
?>

<section class="product-detail-section">
    <div class="container detail-grid">
        <!-- Kiri: Gambar Besar -->
        <div class="detail-image">
            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['title']) ?>">
        </div>
        
        <!-- Kanan: Info Produk (Sticky ala Etsy) -->
        <div class="detail-info">
            <h1 class="product-title"><?= htmlspecialchars($product['title']) ?></h1>
            <p class="product-price"><?= $price_formatted ?></p>
            
            <div class="seller-info">
                <i class="fa-solid fa-circle-check" style="color: #C85A2A;"></i>
                <span>Mithril Official Store</span>
            </div>

            <p class="product-desc"><?= nl2br(htmlspecialchars($product['description'])) ?></p>

            <div class="detail-actions">
                <button class="btn-primary" style="width: 100%; justify-content: center; margin-bottom: 15px;">Beli Sekarang</button>
                <button class="btn-secondary" style="width: 100%; justify-content: center;"><i class="fa-regular fa-heart"></i> Simpan</button>
            </div>
            
            <div class="trust-badges">
                <p><i class="fa-solid fa-check"></i> File HTML/CSS/JS Mentah (Source Code)</p>
                <p><i class="fa-solid fa-check"></i> Free Support 30 Hari</p>
                <p><i class="fa-solid fa-check"></i> Desain 100% Responsive</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>