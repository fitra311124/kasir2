<?php
require_once "../config/database.php";

if (!isset($_GET['id'])) {
    die("ID Penjualan tidak ditemukan.");
}

$penjualanId = intval($_GET['id']);

// Ambil data penjualan
$q1 = $conn->query("
    SELECT p.*, c.NamaPelanggan 
    FROM kasir_penjualan p
    LEFT JOIN kasir_pelanggan c ON p.PelangganID = c.PelangganID
    WHERE p.PenjualanID = $penjualanId
");

$data_penjualan = $q1->fetch_assoc();
if (!$data_penjualan) {
    die("Data penjualan tidak ditemukan.");
}

// Ambil detail item
$q2 = $conn->query("
    SELECT d.*, pr.NamaProduk 
    FROM kasir_penjualan_detail d
    LEFT JOIN kasir_produk pr ON d.ProdukID = pr.ProdukID
    WHERE d.PenjualanID = $penjualanId
");

$items = [];
while ($row = $q2->fetch_assoc()) {
    $items[] = $row;
}

$conn->close();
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
}
h2 {
    text-align: center;
    margin-bottom: 10px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
td {
    padding: 4px 0;
}
.total {
    text-align: right;
    font-size: 18px;
    font-weight: bold;
    margin-top: 10px;
}
</style>

</head>
<body>

<div class="struk-container">

    <h2>Struk Pembayaran</h2>
    <p>No. Penjualan: <b><?= $penjualanId ?></b></p>
    <p>Pelanggan: <b><?= htmlspecialchars($data_penjualan['NamaPelanggan']) ?></b></p>
    <p>Tanggal: <?= $data_penjualan['TanggalPenjualan'] ?></p>

    <hr>

    <table>
        <?php 
        foreach ($items as $item): 
            $subtotal = $item['Jumlah'] * $item['Harga'];
        ?>
        <tr>
            <td><?= htmlspecialchars($item['NamaProduk']) ?></td>
            <td>x<?= $item['Jumlah'] ?></td>
            <td style="text-align:right">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <hr>

    <p class="total">
        Total: Rp <?= number_format($data_penjualan['TotalHarga'], 0, ',', '.') ?>
    </p>

</div>

<script>
// CETAK OTOMATIS SAAT HALAMAN DIBUKA
window.onload = function() {
    window.print();

    // opsional: kembali ke halaman kasir setelah print
    setTimeout(() => {
        window.location.href = "index.php";
    }, 1500);
};
</script>

</body>
</html>
