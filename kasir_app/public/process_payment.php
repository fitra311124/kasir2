<?php
// public/process_payment.php
// Set header untuk memberi tahu browser bahwa respons adalah JSON
header('Content-Type: application/json');

// Include file koneksi database
require_once '../config/database.php';

// Pastikan request menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Metode request tidak valid.']);
    exit();
}

// Ambil data JSON dari body request
 $json_data = file_get_contents('php://input');
 $data = json_decode($json_data, true);

// Validasi data yang diterima
if (empty($data['customerId']) || empty($data['cartItems']) || !isset($data['finalTotal'])) {
    echo json_encode(['success' => false, 'message' => 'Data yang diperlukan tidak lengkap.']);
    exit();
}

 $customerId = (int)$data['customerId'];
 $cartItems = $data['cartItems'];
 $finalTotal = (float)$data['finalTotal'];

// Mulai transaksi database. Ini penting untuk memastikan semua data tersimpan dengan benar.
// Jika satu bagian gagal, semuanya akan dibatalkan.
 $conn->begin_transaction();

try {
    // 1. Simpan data utama ke tabel kasir_penjualan
    $stmt_penjualan = $conn->prepare("INSERT INTO kasir_penjualan (TanggalPenjualan, TotalHarga, PelangganID) VALUES (NOW(), ?, ?)");
    $stmt_penjualan->bind_param("di", $finalTotal, $customerId);
    $stmt_penjualan->execute();
    
    // Dapatkan ID dari penjualan yang baru saja dibuat
    $penjualanId = $conn->insert_id;
    $stmt_penjualan->close();

    // 2. Simpan setiap item ke tabel kasir_detailpenjualan dan kurangi stok produk
    $stmt_detail = $conn->prepare("INSERT INTO kasir_detailpenjualan (PenjualanID, ProdukID, JumlahProduk, Subtotal) VALUES (?, ?, ?, ?)");
    $stmt_update_stock = $conn->prepare("UPDATE kasir_produk SET Stok = Stok - ? WHERE ProdukID = ? AND Stok >= ?");

    foreach ($cartItems as $item) {
        $productId = (int)$item['id'];
        $quantity = (int)$item['quantity'];
        $subtotal = (float)$item['price'] * $quantity;

        // Simpan detail penjualan
        $stmt_detail->bind_param("iiid", $penjualanId, $productId, $quantity, $subtotal);
        $stmt_detail->execute();

        // Update stok produk
        // `Stok >= ?` mencegah stok menjadi negatif jika ada kesalahan
        $stmt_update_stock->bind_param("iii", $quantity, $productId, $quantity);
        $stmt_update_stock->execute();
        
        // Periksa apakah stok benar-benar terupdate (jika 0 baris terpengaruh, berarti stok tidak cukup)
        if ($stmt_update_stock->affected_rows === 0) {
            throw new Exception("Stok untuk produk ID {$productId} tidak mencukupi.");
        }
    }

    $stmt_detail->close();
    $stmt_update_stock->close();

    // Jika semua operasi berhasil, konfirmasi transaksi
    $conn->commit();

    // Kirim respons sukses beserta ID penjualan baru
    echo json_encode([
        'success' => true, 
        'message' => 'Pembayaran berhasil!', 
        'penjualanId' => $penjualanId
    ]);

} catch (Exception $e) {
    // Jika terjadi kesalahan, batalkan semua perubahan
    $conn->rollback();
    
    // Kirim respons error
    echo json_encode([
        'success' => false, 
        'message' => 'Pembayaran gagal: ' . $e->getMessage()
    ]);
}

// Tutup koneksi
 $conn->close();
?>