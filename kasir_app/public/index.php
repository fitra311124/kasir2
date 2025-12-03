<?php
// public/index.php

// Include file koneksi database
require_once '../config/database.php';

// Ambil data pelanggan
 $sql_customers = "SELECT PelangganID as id, NamaPelanggan as name FROM kasir_pelanggan";
 $result_customers = $conn->query($sql_customers);
 $customers = [];
if ($result_customers->num_rows > 0) {
    while($row = $result_customers->fetch_assoc()) {
        $customers[] = $row;
    }
}

// Ambil data produk
 $sql_products = "SELECT ProdukID as id, NamaProduk as name, Harga as price, Stok as stock FROM kasir_produk";
 $result_products = $conn->query($sql_products);
 $products = [];
if ($result_products->num_rows > 0) {
    while($row = $result_products->fetch_assoc()) {
        $products[] = $row;
    }
}

// Tutup koneksi
 $conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KasirApp</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="index.php">Kasir</a>
        <a href="manajemen_stok.php">Manajemen Stok</a>
        <a href="pelanggan.php">Pelanggan</a>
        <a href="riwayat.php">Riwayat</a>
        <!-- Tambahkan link logout -->
        <a href="logout.php" style="margin-left: auto; color: var(--danger-color);">Logout</a>
    </nav>
</header>

    <main class="container">
        <section class="customer-selection">
            <label for="customer-select">Pilih Pelanggan:</label>
            <select id="customer-select">
                <option value="">-- Pilih Pelanggan --</option>
                <?php foreach ($customers as $customer): ?>
                    <option value="<?= $customer['id'] ?>"><?= htmlspecialchars($customer['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </section>

        <div class="content">
            <!-- Daftar Produk -->
            <section class="product-list">
                <h2>Daftar Produk</h2>
                <div id="product-container" class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <?php $isOutOfStock = $product['stock'] == 0; ?>
                        <div class="product-card <?= $isOutOfStock ? 'out-of-stock' : '' ?>">
                            <h4><?= htmlspecialchars($product['name']) ?></h4>
                            <p class="price">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
                            <p class="stock <?= $isOutOfStock ? 'out-of-stock-text' : '' ?>">Stok: <?= $product['stock'] ?></p>
                            <button data-id="<?= $product['id'] ?>" data-name="<?= htmlspecialchars($product['name']) ?>" data-price="<?= $product['price'] ?>" data-stock="<?= $product['stock'] ?>" <?= $isOutOfStock ? 'disabled' : '' ?>>
                                <?= $isOutOfStock ? 'Habis' : 'Tambah' ?>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Keranjang Belanja -->
            <aside class="cart">
                <h2>Keranjang</h2>
                <div id="cart-items">
                    <p class="empty-cart-message">Keranjang kosong.</p>
                </div>
                <div class="cart-summary">
                    <h3>Total: <span id="cart-total">Rp 0</span></h3>

                    <form action="checkout.php" method="POST">
                        <!-- Cart akan dikirim ke checkout -->
                        <input type="hidden" name="cart_data" id="cart-data-input">
                        <input type="hidden" name="customer_id" id="customer-id-input">

                        <button type="submit" id="checkout-btn" disabled>Bayar</button>
                    </form>
                </div>
            </aside>
        </div>
    </main>

    <!-- Modal untuk Notifikasi -->
    <div id="notification-modal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <p id="notification-message"></p>
        </div>
    </div>

    <!-- Ganti script.js dengan versi yang lebih sederhana -->
    <script src="script-embedded.php.js"></script>
</body>
</html>