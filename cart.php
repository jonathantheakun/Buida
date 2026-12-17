<?php include 'includes/header.php'; ?>

<section class="cart-page">
    <div class="container">
        <h1 class="cart-heading">Keranjang Anda</h1>

        <div class="cart-layout">
            <!-- KOLOM KIRI: Item Keranjang -->
            <div class="cart-left" id="cart-items-container">
                <!-- Akan diisi otomatis oleh JavaScript dari localStorage -->
            </div>

            <!-- KOLOM KANAN: Ringkasan Pembayaran -->
            <div class="cart-right">
                <div class="summary-card">
                    <div class="summary-row">
                        <span>Total Item</span>
                        <strong id="summary-items-total">Rp 0</strong>
                    </div>
                    <div class="summary-row discount">
                        <span>Diskon Toko</span>
                        <strong id="summary-discount">-Rp 0</strong>
                    </div>
                    <hr>
                    <div class="summary-row subtotal">
                        <span>Subtotal <small>(Termasuk PPN)</small></span>
                        <strong id="summary-subtotal">Rp 0</strong>
                    </div>

                    <button class="btn-checkout-etsy" onclick="proceedToCheckout()">
                        Lanjut ke Checkout
                    </button>

                    <button class="btn-pay-secondary" onclick="proceedToCheckout()">
                        Bayar dengan <strong>Transfer / QRIS</strong>
                    </button>

                    <div class="secure-options">
                        <i class="fa-solid fa-lock"></i> Opsi pembayaran aman:
                        <div class="pay-icons">
                            <span>VISA</span>
                            <span>Mastercard</span>
                            <span>BCA</span>
                            <span>QRIS</span>
                            <span>GoPay</span>
                        </div>
                    </div>

                    <button class="btn-coupon">
                        <i class="fa-solid fa-tag"></i> Gunakan kode kupon
                    </button>
                </div>
            </div>
        </div>

        <!-- RELATED ITEMS (Rekomendasi di bawah keranjang seperti Foto 2) -->
        <div class="related-section">
            <h3>Produk lain yang mungkin Anda suka</h3>
            <div class="related-grid">
                <?php
                $stmt = $pdo->query("SELECT * FROM products ORDER BY RAND() LIMIT 4");
                while($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                    $price = (float)$row['price'];
                    $orig = (float)$row['original_price'];
                ?>
                <div class="related-card">
                    <div class="related-img">
                        <button class="bookmark-btn" onclick="toggleBookmark(<?= $row['id'] ?>, event)">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <a href="product.php?id=<?= $row['id'] ?>">
                            <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                        </a>
                    </div>
                    <a href="product.php?id=<?= $row['id'] ?>" class="related-title"><?= htmlspecialchars($row['title']) ?></a>
                    <div class="related-price">Rp <?= number_format($price, 0, ',', '.') ?></div>
                    <?php if($orig > $price): ?>
                        <div class="orig-price">Rp <?= number_format($orig, 0, ',', '.') ?></div>
                    <?php endif; ?>
                    <button class="btn-add-related" onclick="buyNow(<?= $row['id'] ?>, '<?= addslashes($row['title']) ?>', <?= $price ?>, <?= $orig ?: 'null' ?>, '<?= $row['image'] ?>')">
                        + Tambah ke keranjang
                    </button>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>