<?php
// public/manajemen_stok.php

session_start();
require_once '../config/database.php';

// Inisialisasi variabel pesan
 $message = '';
 $editing_product = null;

// --- PROSES TAMBAH / UPDATE PRODUK ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Validasi input
    if (!empty($nama) && is_numeric($harga) && is_numeric($stok)) {
        
        // Cek apakah ini update atau tambah baru
        if (!empty($_POST['produk_id'])) {
            // Proses Update
            $id = $_POST['produk_id'];
            $stmt = $conn->prepare("UPDATE kasir_produk SET NamaProduk=?, Harga=?, Stok=? WHERE ProdukID=?");
            $stmt->bind_param("sdii", $nama, $harga, $stok, $id);
            if ($stmt->execute()) {
                $_SESSION['message'] = "Data produk berhasil diperbarui!";
            } else {
                $_SESSION['message'] = "Gagal memperbarui data produk.";
            }
        } else {
            // Proses Tambah Baru
            $stmt = $conn->prepare("INSERT INTO kasir_produk (NamaProduk, Harga, Stok) VALUES (?, ?, ?)");
            $stmt->bind_param("sdi", $nama, $harga, $stok);
            if ($stmt->execute()) {
                $_SESSION['message'] = "Produk baru berhasil ditambahkan!";
            } else {
                $_SESSION['message'] = "Gagal menambahkan produk baru.";
            }
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = "Input tidak valid. Pastikan semua field terisi dengan benar.";
    }
    
    // Redirect untuk mencegah resubmission form
    header("Location: manajemen_stok.php");
    exit();
}

// --- PROSES HAPUS PRODUK ---
if (isset($_GET['action']) && $_GET['action'] === 'hapus' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM kasir_produk WHERE ProdukID=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Produk berhasil dihapus!";
    } else {
        $_SESSION['message'] = "Gagal menghapus produk.";
    }
    $stmt->close();
    header("Location: manajemen_stok.php");
    exit();
}

// --- PROSES AMBIL DATA UNTUK EDIT ---
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM kasir_produk WHERE ProdukID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $editing_product = $result->fetch_assoc();
    }
    $stmt->close();
}

// --- AMBIL SEMUA DATA PRODUK UNTUK DAFTAR ---
 $sql_products = "SELECT ProdukID, NamaProduk, Harga, Stok FROM kasir_produk ORDER BY NamaProduk ASC";
 $result_products = $conn->query($sql_products);
 $products = [];
if ($result_products->num_rows > 0) {
    while($row = $result_products->fetch_assoc()) {
        $products[] = $row;
    }
}

 $conn->close();

// Tampilkan pesan dari session, lalu hapus
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Stok - KasirApp</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="manajemen_stok.css">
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

    <main class="stok-container">
        <h1>Manajemen Stok Produk</h1>

        <?php if ($message): ?>
            <div class="notification <?= strpos($message, 'Gagal') !== false ? 'error' : 'success' ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <!-- Form Tambah / Edit Produk -->
        <section class="section-card">
            <h2><?= $editing_product ? 'Edit Produk' : 'Tambah Produk Baru' ?></h2>
            <form action="manajemen_stok.php" method="POST">
                <?php if ($editing_product): ?>
                    <input type="hidden" name="produk_id" value="<?= $editing_product['ProdukID'] ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="nama">Nama Produk</label>
                    <input type="text" id="nama" name="nama" value="<?= $editing_product ? htmlspecialchars($editing_product['NamaProduk']) : '' ?>" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="number" id="harga" name="harga" value="<?= $editing_product ? htmlspecialchars($editing_product['Harga']) : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" name="stok" value="<?= $editing_product ? htmlspecialchars($editing_product['Stok']) : '' ?>" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <?= $editing_product ? 'Update Produk' : 'Tambah Produk' ?>
                </button>
                <?php if ($editing_product): ?>
                    <a href="manajemen_stok.php" class="btn btn-warning" style="margin-left: 10px;">Batal</a>
                <?php endif; ?>
            </form>
        </section>

        <!-- Daftar Produk -->
        <section class="section-card">
            <h2>Daftar Produk</h2>
            <table class="stock-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= $product['ProdukID'] ?></td>
                                <td><?= htmlspecialchars($product['NamaProduk']) ?></td>
                                <td>Rp <?= number_format($product['Harga'], 0, ',', '.') ?></td>
                                <td><?= $product['Stok'] ?></td>
                                <td class="action-buttons">
                                    <a href="manajemen_stok.php?action=edit&id=<?= $product['ProdukID'] ?>" class="btn btn-warning">Edit</a>
                                    <a href="manajemen_stok.php?action=hapus&id=<?= $product['ProdukID'] ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">Belum ada data produk.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>