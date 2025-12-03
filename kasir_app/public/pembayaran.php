<?php
// public/pembayaran.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['cart_data']) || !isset($_POST['customer_id'])) {
    header('Location: index.php');
    exit();
}

 $cart = json_decode($_POST['cart_data'], true);
 $customerId = $_POST['customer_id'];
 $customerName = 'Pelanggan Tidak Diketahui';

require_once '../config/database.php';
 $stmt = $conn->prepare("SELECT NamaPelanggan FROM kasir_pelanggan WHERE PelangganID = ?");
 $stmt->bind_param("i", $customerId);
 $stmt->execute();
 $result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $customerName = $row['NamaPelanggan'];
}
 $stmt->close();
 $conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembayaran - KasirApp</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Courier+Prime&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <nav>
            <a href="index.php">Kasir</a>
            <a href="manajemen-stok.php">Manajemen Stok</a>
            <a href="pelanggan.php">Pelanggan</a>
        </nav>
    </header>

    <main class="container payment-page">
        <h1>Detail Pembayaran</h1>
        
        <div class="payment-layout">
            <section class="payment-details">
                <h3>Detail Pesanan</h3>
                <p><strong>Pelanggan:</strong> <?= htmlspecialchars($customerName) ?></p>
                <hr>
                <div id="payment-items">
                    <?php 
                    $subtotal = 0;
                    foreach ($cart as $item): 
                        $itemTotal = $item['price'] * $item['quantity'];
                        $subtotal += $itemTotal;
                    ?>
                        <div class="payment-item-row">
                            <span><?= htmlspecialchars($item['name']) ?> x <?= $item['quantity'] ?></span>
                            <span>Rp <?= number_format($itemTotal, 0, ',', '.') ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <hr>
                <div class="payment-summary-row">
                    <span>Subtotal:</span>
                    <span id="payment-subtotal">Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                </div>
                <div class="payment-summary-row">
                    <label for="discount">Diskon (%):</label>
                    <input type="number" id="discount" value="0" min="0" max="100">
                </div>
            </section>

            <section class="payment-summary">
                <h3>Ringkasan Pembayaran</h3>
                <div class="payment-summary-row total-row">
                    <span>Total:</span>
                    <span id="payment-total">Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                </div>
                <div class="payment-summary-row">
                    <label for="cash">Tunai:</label>
                    <input type="number" id="cash" placeholder="0" min="0">
                </div>
                <div class="payment-summary-row change-row">
                    <span>Kembalian:</span>
                    <span id="change">Rp 0</span>
                </div>
                <div class="payment-actions">
                    <button id="process-payment-btn" class="btn btn-success">Bayar</button>
                    <button id="print-receipt-btn" class="btn btn-secondary" style="display:none;">Cetak Nota</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </section>
        </div>
    </main>

    <!-- Struktur Nota untuk Pencetakan -->
    <div id="print-receipt">
        <div class="receipt-header">
            <h2>KASIRAPP</h2>
            <p>Jl. Contoh No. 123, Jakarta</p>
            <p>Telp: 021-12345678</p>
            <hr>
        </div>
        <div class="receipt-body">
            <p><strong>No. Transaksi:</strong> <span id="receipt-id"></span></p>
            <p><strong>Tanggal:</strong> <span id="receipt-date"></span></p>
            <p><strong>Kasir:</strong> Admin</p>
            <p><strong>Pelanggan:</strong> <span id="receipt-customer"></span></p>
            <hr>
            <div id="receipt-items"></div>
            <hr>
            <table class="receipt-summary">
                <tr><td>Subtotal:</td><td id="receipt-subtotal"></td></tr>
                <tr><td>Diskon:</td><td id="receipt-discount"></td></tr>
                <tr><td>Total:</td><td id="receipt-total"></td></tr>
                <tr><td>Tunai:</td><td id="receipt-cash"></td></tr>
                <tr><td>Kembalian:</td><td id="receipt-change"></td></tr>
            </table>
        </div>
        <div class="receipt-footer">
            <hr>
            <p>Terima kasih atas kunjungan Anda!</p>
        </div>
    </div>
    <!-- Modal untuk Notifikasi -->
<div id="notification-modal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <p id="notification-message"></p>
    </div>
</div>

    <script>
        const cartData = <?= json_encode($cart); ?>;
        const customerId = <?= $customerId; ?>;
    </script>
    <script src="script-pembayaran.js"></script>
</body>
</html>