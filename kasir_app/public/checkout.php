<?php
// Cek apakah data cart masuk
if (!isset($_POST['cart_data']) || empty($_POST['cart_data'])) {
    die("Cart kosong atau tidak ada data dikirim.");
}

$cart = json_decode($_POST['cart_data'], true);
$customer_id = $_POST['customer_id'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Pembayaran</title>

<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 14px;
    }
    .struk-container {
        width: 300px;
        margin: auto;
        padding: 10px;
        border: 1px solid #ddd;
    }
    h2 {
        text-align: center;
        margin-bottom: 10px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 5px;
    }
    table td, table th {
        border-bottom: 1px dashed #aaa;
        padding: 4px;
    }
    .total {
        font-size: 18px;
        font-weight: bold;
        text-align: right;
        margin-top: 10px;
    }
</style>

</head>
<body>

<div class="struk-container">
    <h2>Struk Pembayaran</h2>

    <p>Pelanggan: <b><?= htmlspecialchars($customer_id) ?></b></p>

    <table>
        <tr>
            <th>Produk</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>

        <?php 
        $total = 0;
        foreach ($cart as $item):
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        ?>
        <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p class="total">Total: Rp <?= number_format($total, 0, ',', '.') ?></p>
</div>

<script>
// Cetak otomatis
window.onload = function() {
    window.print();
};
</script>

</body>
</html>
