<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cartJson = $_POST['cart_data'] ?? '[]';
    $items = json_decode($cartJson, true);
    
    $subtotal = 0;
    $itemsTotal = 0;
    foreach ($items as $item) {
        $qty = $item['qty'] ?? 1;
        $price = (float)$item['price'];
        $orig = (float)($item['original_price'] ?? $price);
        $itemsTotal += ($orig > $price ? $orig : $price) * $qty;
        $subtotal += $price * $qty;
    }
    $discount = $itemsTotal - $subtotal;
    $orderCode = 'MIT-' . strtoupper(substr(md5(uniqid()), 0, 8));

    $stmt = $pdo->prepare("INSERT INTO orders (order_code, items_json, subtotal, discount, total, status) VALUES (?, ?, ?, ?, ?, 'Diproses')");
    $stmt->execute([$orderCode, $cartJson, $subtotal, $discount, $subtotal]);
    
    $orderId = $pdo->lastInsertId();
    header("Location: checkout.php?success=1&code=" . $orderCode);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Berhasil - Mithril</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="background:#FAF6F0; font-family:'Inter',sans-serif;">
    <div class="container" style="max-width:600px; margin:80px auto; background:#fff; padding:40px; border-radius:16px; text-align:center; box-shadow:0 10px 30px rgba(0,0,0,0.08);">
        <i class="fa-solid fa-circle-check" style="font-size:60px; color:#2e7d32; margin-bottom:20px;"></i>
        <h1>Pesanan Berhasil Dibuat!</h1>
        <p>Kode Pesanan Anda: <strong><?= htmlspecialchars($_GET['code'] ?? 'MIT-0000') ?></strong></p>
        <p style="color:#666; margin-bottom:30px;">Tim Mithril akan segera menghubungi Anda untuk proses pengerjaan / pengiriman file template.</p>
        <a href="index.php" style="padding:12px 24px; background:#C85A2A; color:white; border-radius:30px; text-decoration:none; font-weight:600;">Kembali ke Beranda</a>
    </div>
    <script>
        // Kosongkan keranjang setelah checkout berhasil
        localStorage.removeItem('mithril_cart');
        updateHeaderCounts();
    </script>
</body>
</html>