<?php 
include 'includes/header.php'; 

// Filter pencarian & kategori
$where = [];
$params = [];

if (!empty($_GET['q'])) {
    $where[] = "title LIKE ?";
    $params[] = "%" . $_GET['q'] . "%";
}
if (!empty($_GET['category'])) {
    $where[] = "category = ?";
    $params[] = $_GET['category'];
}

$sql = "SELECT * FROM products";
if ($where) $sql .= " WHERE " . implode(" AND ", $where);
$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- HERO SECTION (Nuansa gelap seperti Web Promosi) -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <span class="hero-badge">✨ Mithril Web Design Agency</span>
        <h1>Desain Web yang <span>Menjual</span> & Berkarakter.</h1>
        <p>Jelajahi koleksi template premium kami atau pesan desain web custom yang dibuat khusus untuk bisnis Anda.</p>
        <div class="hero-buttons">
            <a href="#katalog" class="btn-white">Lihat Katalog <i class="fa-solid fa-arrow-right"></i></a>
            <a href="#custom" class="btn-outline-white">Jasa Custom</a>
        </div>
    </div>
</section>

<!-- KATALOG PRODUK GAYA ETSY -->
<section id="katalog" class="catalog-section">
    <div class="container">
        <div class="catalog-header">
            <h2>
                <?php 
                if (!empty($_GET['q'])) echo 'Hasil pencarian: "' . htmlspecialchars($_GET['q']) . '"';
                elseif (!empty($_GET['category'])) echo 'Kategori: ' . htmlspecialchars(ucfirst($_GET['category']));
                else echo 'Rekomendasi Desain Web';
                ?>
            </h2>
            <span class="result-count"><?= count($products) ?> produk ditemukan</span>
        </div>

        <!-- Pesan jika filter bookmark kosong -->
        <div id="bookmark-empty-msg" class="empty-msg" style="display:none;">
            Belum ada produk yang Anda tandai (bookmark). Klik ikon hati <i class="fa-regular fa-heart"></i> pada produk untuk menyimpannya.
        </div>

        <div class="etsy-product-grid" id="product-grid">
            <?php foreach ($products as $row): 
                $price = (float)$row['price'];
                $orig = (float)$row['original_price'];
                $discountPct = ($orig > $price && $orig > 0) ? round((($orig - $price) / $orig) * 100) : 0;
            ?>
            <div class="etsy-card" 
                 data-id="<?= $row['id'] ?>"
                 data-category="<?= htmlspecialchars($row['category']) ?>"
                 data-title="<?= htmlspecialchars(strtolower($row['title'])) ?>">
                
                <div class="card-thumb">
                    <!-- Tombol Bookmark Hati -->
                    <button class="bookmark-btn" onclick="toggleBookmark(<?= $row['id'] ?>, event)" title="Tandai Produk">
                        <i class="fa-regular fa-heart"></i>
                    </button>

                    <a href="product.php?id=<?= $row['id'] ?>">
                        <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                    </a>
                </div>

                <div class="card-body">
                    <a href="product.php?id=<?= $row['id'] ?>" class="card-title">
                        <?= htmlspecialchars($row['title']) ?>
                    </a>
                    
                    <div class="card-shop">Mithril Official</div>

                    <!-- RATING BINTANG & ULASAN -->
                    <div class="card-rating">
                        <span class="stars">
                            ★★★★★
                        </span>
                        <span class="review-count">(<?= (int)$row['reviews_count'] ?>)</span>
                        <span class="rating-num"><?= number_format((float)$row['rating'], 1) ?></span>
                    </div>

                    <!-- HARGA & DISKON -->
                    <div class="card-price-row">
                        <span class="current-price">Rp <?= number_format($price, 0, ',', '.') ?></span>
                        <?php if($discountPct > 0): ?>
                            <span class="discount-tag">(<?= $discountPct ?>% off)</span>
                        <?php endif; ?>
                    </div>
                    <?php if($orig > $price): ?>
                        <div class="orig-price">Rp <?= number_format($orig, 0, ',', '.') ?></div>
                    <?php endif; ?>

                    <!-- BADGE DIGITAL DOWNLOAD -->
                    <div class="digital-badge">
                        <i class="fa-solid fa-cloud-arrow-down"></i> Digital Download
                    </div>

                    <!-- TOMBOL BELI SEKARANG -->
                    <button class="btn-buy-now" onclick="buyNow(<?= $row['id'] ?>, '<?= addslashes($row['title']) ?>', <?= $price ?>, <?= $orig ?: 'null' ?>, '<?= $row['image'] ?>')">
                        Beli Sekarang
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SEKSI CUSTOM -->
<section id="custom" class="custom-banner">
    <div class="container">
        <h2>Punya Ide Desain Web Sendiri?</h2>
        <p>Kami siap membuat website custom sesuai kebutuhan bisnis Anda dengan sistem PHP, Admin Panel, atau tampilan modern.</p>
        <a href="https://wa.me/6281234567890" class="btn-white">Konsultasi Jasa Custom</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>