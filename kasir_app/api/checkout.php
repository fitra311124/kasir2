<?php
// api/checkout.php
header('Content-Type: application/json');

require_once '../config/database.php';

// Hanya menerima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['message' => 'Metode request tidak diizinkan.']);
    exit();
}

// Ambil data JSON dari request body
 $json_data = file_get_contents('php://input');
 $data = json_decode($json_data);

// Validasi data
if (!isset($data->cart) || !isset($data->customerId) || empty($data->cart)) {
    http_response_code(400); // Bad Request
    echo json_encode(['message' => 'Data keranjang atau pelanggan tidak lengkap.']);
    exit();
}

 $cart = $data->cart;
 $customerId = $data->customerId;

// Mulai transaksi database
 $conn->begin_transaction();

try {
    // 1. Hitung total harga dan validasi stok
    $total_harga = 0;
    foreach ($cart as $item) {
        $sql_check_stock = "SELECT Stok, Harga FROM kasir_produk WHERE ProdukID = ? FOR UPDATE"; // FOR UPDATE untuk lock baris
        $stmt_check = $conn->prepare($sql_check_stock);
        $stmt_check->bind_param("i", $item->id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        $product = $result_check->fetch_assoc();

        if (!$product || $product['Stok'] < $item->quantity) {
            throw new Exception("Stok untuk produk ID {$item->id} tidak cukup.");
        }
        $total_harga += $product['Harga'] * $item->quantity;
    }

    // 2. Insert ke tabel kasir_penjualan
    $sql_insert_penjualan = "INSERT INTO kasir_penjualan (TanggalPenjualan, TotalHarga, PelangganID) VALUES (NOW(), ?, ?)";
    $stmt_penjualan = $conn->prepare($sql_insert_penjualan);
    $stmt_penjualan->bind_param("di", $total_harga, $customerId);
    $stmt_penjualan->execute();
    $penjualan_id = $conn->insert_id; // Ambil ID penjualan yang baru dibuat

    // 3. Insert detail dan kurangi stok
    foreach ($cart as $item) {
        // Insert ke tabel kasir_detailpenjualan
        $subtotal = $item->price * $item->quantity;
        $sql_insert_detail = "INSERT INTO kasir_detailpenjualan (PenjualanID, ProdukID, JumlahProduk, Subtotal) VALUES (?, ?, ?, ?)";
        $stmt_detail = $conn->prepare($sql_insert_detail);
        $stmt_detail->bind_param("iiid", $penjualan_id, $item->id, $item->quantity, $subtotal);
        $stmt_detail->execute();

        // Update stok di tabel kasir_produk
        $sql_update_stok = "UPDATE kasir_produk SET Stok = Stok - ? WHERE ProdukID = ?";
        $stmt_update = $conn->prepare($sql_update_stok);
        $stmt_update->bind_param("ii", $item->quantity, $item->id);
        $stmt_update->execute();
    }

    // Jika semua berhasil, commit transaksi
    $conn->commit();
    http_response_code(201); // Created
    echo json_encode(['message' => 'Pembayaran berhasil!', 'transactionId' => $penjualan_id]);

} catch (Exception $e) {
    // Jika ada error, rollback transaksi
    $conn->rollback();
    http_response_code(400); // Bad Request
    echo json_encode(['message' => $e->getMessage()]);
}

 $conn->close();
?>