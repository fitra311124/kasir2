<?php
// api/products.php
header('Content-Type: application/json');

// Include file koneksi database
require_once '../config/database.php';

// Query untuk mengambil semua produk
 $sql = "SELECT ProdukID as id, NamaProduk as name, Harga as price, Stok as stock FROM kasir_produk";
 $result = $conn->query($sql);

 $products = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Mengembalikan data dalam format JSON
echo json_encode($products);

// Tutup koneksi
 $conn->close();
?>